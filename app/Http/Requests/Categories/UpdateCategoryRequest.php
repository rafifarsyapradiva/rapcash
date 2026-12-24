<?php

namespace App\Http\Requests\Categories;

use App\Models\Category;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'categoryUpdate';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category instanceof Category
            && ($this->user()?->can('update', $category) ?? false);
    }

    /**
     * Ignore the current category during uniqueness checks.
     */
    protected function ignoredCategoryId(): ?int
    {
        $category = $this->route('category');

        return $category instanceof Category ? $category->id : null;
    }
}
