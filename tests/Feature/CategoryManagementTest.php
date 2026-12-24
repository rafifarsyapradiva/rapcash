<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DefaultCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_category_routes(): void
    {
        $category = Category::factory()->create();

        $this->get(route('categories.index'))->assertRedirect(route('login'));
        $this->post(route('categories.store'), [])->assertRedirect(route('login'));
        $this->patch(route('categories.update', $category), [])->assertRedirect(route('login'));
        $this->delete(route('categories.destroy', $category))->assertRedirect(route('login'));
    }

    public function test_user_sees_system_defaults_and_own_categories_but_not_other_users_categories(): void
    {
        $this->seed(DefaultCategorySeeder::class);

        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Category::factory()->for($user)->expense()->create([
            'name' => 'Langganan Kopi',
            'icon' => 'coffee',
            'color' => '#F97316',
        ]);

        Category::factory()->for($otherUser)->expense()->create([
            'name' => 'Kategori Rahasia Lain',
            'icon' => 'tag',
            'color' => '#8B5CF6',
        ]);

        $response = $this->actingAs($user)->get(route('categories.index'));

        $response->assertOk();
        $response->assertSee('Makan &amp; Minum', false);
        $response->assertSee('Gaji');
        $response->assertSee('Langganan Kopi');
        $response->assertDontSee('Kategori Rahasia Lain');
    }

    public function test_user_can_create_custom_income_and_expense_categories(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Freelance Desain',
            'type' => CategoryType::Income->value,
            'icon' => 'sparkles',
            'color' => '#10B981',
        ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Freelance Desain',
            'type' => CategoryType::Income->value,
            'icon' => 'sparkles',
            'color' => '#10B981',
            'is_default' => false,
        ]);
    }

    public function test_category_creation_validates_duplicate_names_within_same_type_and_allowed_visuals(): void
    {
        $this->seed(DefaultCategorySeeder::class);
        $user = User::factory()->create();

        Category::factory()->for($user)->expense()->create([
            'name' => 'Skincare',
            'icon' => 'sparkles',
            'color' => '#EC4899',
        ]);

        // Duplicate against user's own category in same type
        $duplicateOwn = $this->actingAs($user)
            ->from(route('categories.index'))
            ->post(route('categories.store'), [
                'name' => 'Skincare',
                'type' => CategoryType::Expense->value,
                'icon' => 'sparkles',
                'color' => '#EC4899',
            ]);

        $duplicateOwn->assertRedirect(route('categories.index'));
        $duplicateOwn->assertSessionHasErrorsIn('categoryStore', ['name']);

        // Duplicate against system default in same type
        $duplicateDefault = $this->actingAs($user)
            ->from(route('categories.index'))
            ->post(route('categories.store'), [
                'name' => 'Gaji',
                'type' => CategoryType::Income->value,
                'icon' => 'banknotes',
                'color' => '#10B981',
            ]);

        $duplicateDefault->assertRedirect(route('categories.index'));
        $duplicateDefault->assertSessionHasErrorsIn('categoryStore', ['name']);

        // Same name in different type IS allowed
        $differentType = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Skincare',
            'type' => CategoryType::Income->value,
            'icon' => 'sparkles',
            'color' => '#10B981',
        ]);
        $differentType->assertRedirect(route('categories.index'));

        // Invalid icon & color rejected
        $invalidVisual = $this->actingAs($user)
            ->from(route('categories.index'))
            ->post(route('categories.store'), [
                'name' => 'Kategori Baru',
                'type' => CategoryType::Expense->value,
                'icon' => 'non-existent',
                'color' => '#000000',
            ]);

        $invalidVisual->assertSessionHasErrorsIn('categoryStore', ['icon', 'color']);
    }

    public function test_user_can_update_and_delete_their_own_custom_category(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->expense()->create([
            'name' => 'Hobi',
            'icon' => 'gamepad',
            'color' => '#8B5CF6',
        ]);

        $updateResponse = $this->actingAs($user)->patch(route('categories.update', $category), [
            'name' => 'Game & Hobi',
            'type' => CategoryType::Expense->value,
            'icon' => 'film',
            'color' => '#3B82F6',
        ]);

        $updateResponse->assertRedirect(route('categories.index'));
        $updateResponse->assertSessionHas('success');

        $category->refresh();
        $this->assertSame('Game & Hobi', $category->name);
        $this->assertSame('film', $category->icon);
        $this->assertSame('#3B82F6', $category->color);

        $deleteResponse = $this->actingAs($user)->delete(route('categories.destroy', $category));
        $deleteResponse->assertRedirect(route('categories.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_user_cannot_update_or_delete_system_default_or_other_users_categories(): void
    {
        $this->seed(DefaultCategorySeeder::class);

        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $defaultCategory = Category::query()->whereNull('user_id')->where('is_default', true)->firstOrFail();
        $otherCategory = Category::factory()->for($otherUser)->expense()->create(['name' => 'Punya Orang']);

        $this->actingAs($user)->patch(route('categories.update', $defaultCategory), [
            'name' => 'Ubah Bawaan',
            'type' => $defaultCategory->type->value,
            'icon' => 'tag',
            'color' => '#10B981',
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('categories.destroy', $defaultCategory))
            ->assertForbidden();

        $this->actingAs($user)->patch(route('categories.update', $otherCategory), [
            'name' => 'Ubah Punya Orang',
            'type' => CategoryType::Expense->value,
            'icon' => 'tag',
            'color' => '#10B981',
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('categories.destroy', $otherCategory))
            ->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $defaultCategory->id]);
        $this->assertDatabaseHas('categories', ['id' => $otherCategory->id, 'name' => 'Punya Orang']);
    }
}
