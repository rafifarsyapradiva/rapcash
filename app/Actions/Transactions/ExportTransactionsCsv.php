<?php

namespace App\Actions\Transactions;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportTransactionsCsv
{
    /**
     * Structured CSV column headers.
     *
     * @var list<string>
     */
    public const HEADERS = [
        'Tanggal',
        'Tipe',
        'Kategori',
        'Dompet Asal',
        'Dompet Tujuan',
        'Nominal',
        'Mata Uang',
        'Catatan',
    ];

    /**
     * Stream filtered transactions for the authenticated user as a safe UTF-8 BOM CSV download.
     *
     * @param  array<string, mixed>  $filters
     */
    public function handle(User $user, array $filters): StreamedResponse
    {
        $filename = 'rapcash-transaksi-'.now()->format('Y-m-d').'.csv';
        $currency = $user->currency ?: 'IDR';

        return response()->streamDownload(function () use ($user, $filters, $currency): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            // Write UTF-8 BOM so Microsoft Excel detects UTF-8 encoding automatically.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, self::HEADERS);

            Transaction::query()
                ->where('user_id', $user->id)
                ->filter($filters)
                ->with(['wallet:id,name', 'targetWallet:id,name', 'category:id,name'])
                ->orderedForLedger()
                ->chunk(500, function (Collection $transactions) use ($handle, $currency): void {
                    foreach ($transactions as $transaction) {
                        fputcsv($handle, $this->formatRow($transaction, $currency));
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Neutralize spreadsheet formula injection payloads in CSV cells (CWE-1236).
     */
    public function sanitizeCell(?string $value): string
    {
        $text = (string) ($value ?? '');

        if ($text === '') {
            return '';
        }

        $trimmedLeadingSpaces = ltrim($text, ' ');

        if ($trimmedLeadingSpaces !== '' && preg_match('/^[=+\-@\t\r]/', $trimmedLeadingSpaces) === 1) {
            return "'".$text;
        }

        return $text;
    }

    /**
     * Format a single transaction record into a sanitized CSV row.
     *
     * @return list<string>
     */
    private function formatRow(Transaction $transaction, string $currency): array
    {
        $isTransfer = $transaction->type === TransactionType::Transfer;

        return [
            $transaction->transaction_date->format('Y-m-d'),
            $transaction->type->label(),
            $this->sanitizeCell($isTransfer ? 'Transfer' : ($transaction->category?->name ?? 'Tanpa Kategori')),
            $this->sanitizeCell($transaction->wallet?->name ?? 'Dompet Dihapus'),
            $this->sanitizeCell($isTransfer ? ($transaction->targetWallet?->name ?? 'Dompet Dihapus') : ''),
            number_format((float) $transaction->amount, 2, '.', ''),
            $this->sanitizeCell($currency),
            $this->sanitizeCell($transaction->note),
        ];
    }
}
