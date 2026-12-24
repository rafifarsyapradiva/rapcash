<?php

namespace App\Http\Requests\Budgets;

use App\Models\Budget;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBudgetRequest extends FormRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'budgetUpdate';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $budget = $this->route('budget');

        return $budget instanceof Budget
            && ($this->user()?->can('update', $budget) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount_limit' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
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
            'amount_limit.required' => 'Batas anggaran wajib diisi.',
            'amount_limit.numeric' => 'Batas anggaran harus berupa angka yang valid.',
            'amount_limit.min' => 'Batas anggaran minimal bernilai 1.',
            'amount_limit.max' => 'Batas anggaran melebihi batas maksimum.',
        ];
    }
}
