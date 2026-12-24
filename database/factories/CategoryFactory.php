<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement(CategoryType::cases()),
            'icon' => 'tag',
            'color' => '#10B981',
            'is_default' => false,
        ];
    }

    /**
     * Indicate that the category is an income category.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CategoryType::Income,
            'color' => '#10B981',
        ]);
    }

    /**
     * Indicate that the category is an expense category.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CategoryType::Expense,
            'color' => '#F43F5E',
        ]);
    }

    /**
     * Indicate that the category is a system default category.
     */
    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'is_default' => true,
        ]);
    }
}
