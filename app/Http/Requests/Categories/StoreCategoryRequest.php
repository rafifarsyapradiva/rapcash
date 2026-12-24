<?php

namespace App\Http\Requests\Categories;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Support\RapCashCatalog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCategoryRequest extends FormRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'categoryStore';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('name') && is_string($this->input('name'))) {
            $this->merge([
                'name' => trim($this->input('name')),
            ]);
        }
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
            'type' => ['required', Rule::enum(CategoryType::class)],
            'icon' => ['required', 'string', Rule::in(array_keys(RapCashCatalog::CATEGORY_ICONS))],
            'color' => ['required', 'string', Rule::in(array_keys(RapCashCatalog::COLOR_PALETTE))],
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
                if ($validator->errors()->hasAny(['name', 'type'])) {
                    return;
                }

                $user = $this->user();
                if (! $user) {
                    return;
                }

                $normalizedName = Str::lower((string) $this->input('name'));
                $type = (string) $this->input('type');
                $ignoreId = $this->ignoredCategoryId();

                $duplicateExists = Category::availableFor($user)
                    ->where('type', $type)
                    ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                    ->get(['id', 'name'])
                    ->contains(fn (Category $category): bool => Str::lower($category->name) === $normalizedName);

                if ($duplicateExists) {
                    $validator->errors()->add('name', 'Kategori dengan nama dan tipe tersebut sudah tersedia.');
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
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'type.required' => 'Tipe kategori wajib dipilih.',
            'icon.required' => 'Silakan pilih ikon kategori.',
            'icon.in' => 'Ikon kategori yang dipilih tidak valid.',
            'color.required' => 'Silakan pilih warna kategori.',
            'color.in' => 'Warna kategori yang dipilih tidak valid.',
        ];
    }

    /**
     * Resolve the category ID to ignore during uniqueness checks.
     */
    protected function ignoredCategoryId(): ?int
    {
        return null;
    }
}
