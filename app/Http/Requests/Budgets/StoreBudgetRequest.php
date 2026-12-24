<?php

namespace App\Http\Requests\Budgets;

use App\Enums\CategoryType;
use App\Models\Budget;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBudgetRequest extends FormRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'budgetStore';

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
            'category_id' => ['required', 'integer'],
            'amount_limit' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ];
    }

    /**
     * Configure additional cross-field validation rules.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $user = $this->user();
                if (! $user || $validator->errors()->hasAny(['category_id', 'month', 'year'])) {
                    return;
                }

                $categoryId = (int) $this->input('category_id');
                $month = (int) $this->input('month');
                $year = (int) $this->input('year');

                $validCategory = Category::availableFor($user)
                    ->where('id', $categoryId)
                    ->where('type', CategoryType::Expense->value)
                    ->exists();

                if (! $validCategory) {
                    $validator->errors()->add('category_id', 'Pilih kategori pengeluaran yang valid.');

                    return;
                }

                $duplicateExists = Budget::query()
                    ->where('user_id', $user->id)
                    ->where('category_id', $categoryId)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->exists();

                if ($duplicateExists) {
                    $validator->errors()->add('category_id', 'Anggaran untuk kategori ini pada bulan tersebut sudah ada.');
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
            'category_id.required' => 'Kategori pengeluaran wajib dipilih.',
            'amount_limit.required' => 'Batas anggaran wajib diisi.',
            'amount_limit.numeric' => 'Batas anggaran harus berupa angka yang valid.',
            'amount_limit.min' => 'Batas anggaran minimal bernilai 1.',
            'amount_limit.max' => 'Batas anggaran melebihi batas maksimum.',
            'month.required' => 'Bulan anggaran wajib dipilih.',
            'month.between' => 'Bulan anggaran tidak valid.',
            'year.required' => 'Tahun anggaran wajib dipilih.',
            'year.between' => 'Tahun anggaran tidak valid.',
        ];
    }
}
