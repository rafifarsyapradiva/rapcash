<?php

namespace App\Http\Requests\Wallets;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TransferWalletRequest extends FormRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'walletTransfer';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'source_wallet_id' => ['required', 'integer', 'exists:wallets,id'],
            'target_wallet_id' => ['required', 'integer', 'exists:wallets,id', 'different:source_wallet_id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'transaction_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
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
            'source_wallet_id.required' => 'Pilih dompet asal terlebih dahulu.',
            'source_wallet_id.exists' => 'Dompet asal tidak ditemukan.',
            'target_wallet_id.required' => 'Pilih dompet tujuan terlebih dahulu.',
            'target_wallet_id.exists' => 'Dompet tujuan tidak ditemukan.',
            'target_wallet_id.different' => 'Dompet tujuan harus berbeda dari dompet asal.',
            'amount.required' => 'Nominal transfer wajib diisi.',
            'amount.numeric' => 'Nominal transfer harus berupa angka.',
            'amount.gt' => 'Nominal transfer harus lebih dari 0.',
            'transaction_date.date' => 'Format tanggal transfer tidak valid.',
            'note.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
