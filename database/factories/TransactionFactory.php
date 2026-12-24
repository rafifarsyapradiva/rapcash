<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'wallet_id' => Wallet::factory(),
            'target_wallet_id' => null,
            'category_id' => Category::factory(),
            'type' => TransactionType::Expense,
            'amount' => fake()->randomFloat(2, 5000, 500000),
            'transaction_date' => fake()->date(),
            'note' => fake()->sentence(3),
        ];
    }

    /**
     * Indicate that the transaction is an income record.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::Income,
            'target_wallet_id' => null,
        ]);
    }

    /**
     * Indicate that the transaction is an expense record.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::Expense,
            'target_wallet_id' => null,
        ]);
    }

    /**
     * Indicate that the transaction is a wallet-to-wallet transfer.
     */
    public function transfer(?Wallet $targetWallet = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::Transfer,
            'target_wallet_id' => $targetWallet?->id ?? Wallet::factory(),
            'category_id' => null,
        ]);
    }
}
