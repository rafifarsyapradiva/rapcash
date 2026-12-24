<?php

namespace App\Http\Requests\Wallets;

use App\Enums\WalletType;
use App\Support\RapCashCatalog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWalletRequest extends FormRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'walletStore';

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
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::enum(WalletType::class)],
            'balance' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'icon' => ['required', 'string', Rule::in(array_keys(RapCashCatalog::WALLET_ICONS))],
            'color' => ['required', 'string', Rule::in(array_keys(RapCashCatalog::COLOR_PALETTE))],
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
            'name.required' => 'Nama dompet wajib diisi.',
            'name.max' => 'Nama dompet maksimal 100 karakter.',
            'type.required' => 'Tipe dompet wajib dipilih.',
            'balance.required' => 'Saldo awal wajib diisi.',
            'balance.numeric' => 'Saldo harus berupa angka yang valid.',
            'balance.min' => 'Saldo tidak boleh bernilai negatif.',
            'icon.required' => 'Silakan pilih ikon dompet.',
            'icon.in' => 'Ikon dompet yang dipilih tidak valid.',
            'color.required' => 'Silakan pilih warna dompet.',
            'color.in' => 'Warna dompet yang dipilih tidak valid.',
        ];
    }
}
