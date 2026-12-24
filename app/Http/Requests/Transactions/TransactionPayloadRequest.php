<?php

namespace App\Http\Requests\Transactions;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class TransactionPayloadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize amount formatting, notes, and type-dependent fields prior to validation.
     */
    protected function prepareForValidation(): void
    {
        $type = $this->input('type');
        $rawNote = $this->input('note');
        $rawAmount = $this->input('amount');

        $payload = [
            'note' => is_string($rawNote) ? trim($rawNote) : $rawNote,
            'amount' => $this->normalizeAmount($rawAmount),
        ];

        if ($type === TransactionType::Transfer->value) {
            $payload['category_id'] = null;
        } else {
            $payload['target_wallet_id'] = null;
        }

        $this->merge($payload);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(TransactionType::class)],
            'wallet_id' => ['required', 'integer', 'exists:wallets,id'],
            'target_wallet_id' => [
                'nullable',
                'required_if:type,'.TransactionType::Transfer->value,
                'integer',
                'exists:wallets,id',
                'different:wallet_id',
            ],
            'category_id' => [
                'nullable',
                'required_unless:type,'.TransactionType::Transfer->value,
                'integer',
                'exists:categories,id',
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
            'redirect_to' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Configure cross-field validation rules after base rules pass.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['type', 'category_id'])) {
                    return;
                }

                $type = (string) $this->input('type');
                if ($type === TransactionType::Transfer->value) {
                    return;
                }

                $categoryId = $this->integer('category_id');
                $category = Category::query()->find($categoryId);

                if ($category && ($this->user()?->can('view', $category) ?? false) && $category->type->value !== $type) {
                    $validator->errors()->add(
                        'category_id',
                        'Kategori yang dipilih tidak sesuai dengan tipe transaksi.'
                    );
                }
            },
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Tipe transaksi wajib dipilih.',
            'wallet_id.required' => 'Pilih dompet terlebih dahulu.',
            'wallet_id.exists' => 'Dompet yang dipilih tidak ditemukan.',
            'target_wallet_id.required_if' => 'Pilih dompet tujuan untuk transaksi transfer.',
            'target_wallet_id.exists' => 'Dompet tujuan tidak ditemukan.',
            'target_wallet_id.different' => 'Dompet tujuan harus berbeda dari dompet asal.',
            'category_id.required_unless' => 'Pilih kategori transaksi terlebih dahulu.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'amount.required' => 'Nominal transaksi wajib diisi.',
            'amount.numeric' => 'Nominal transaksi harus berupa angka yang valid.',
            'amount.gt' => 'Nominal transaksi harus lebih dari 0.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Format tanggal transaksi tidak valid.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    /**
     * Normalize Indonesian or standard numeric strings while preserving decimals.
     */
    private function normalizeAmount(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $cleaned = preg_replace('/[^\d.,-]/', '', trim($value)) ?? '';

        if ($cleaned === '') {
            return '';
        }

        if (preg_match('/^-?\d+(?:\.\d{1,2})?$/', $cleaned) === 1) {
            return $cleaned;
        }

        if (str_contains($cleaned, '.') && str_contains($cleaned, ',')) {
            return str_replace(',', '.', str_replace('.', '', $cleaned));
        }

        if (preg_match('/^-?\d{1,3}(?:\.\d{3})+$/', $cleaned) === 1) {
            return str_replace('.', '', $cleaned);
        }

        if (preg_match('/^-?\d+,\d{1,2}$/', $cleaned) === 1) {
            return str_replace(',', '.', $cleaned);
        }

        return $cleaned;
    }
}
