<?php

namespace Database\Factories;

use App\Enums\WalletType;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wallet>
 */
class WalletFactory extends Factory
{
    protected $model = Wallet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement(['Tunai', 'BCA', 'GoPay', 'OVO', 'Mandiri']),
            'type' => fake()->randomElement(WalletType::cases()),
            'balance' => fake()->randomFloat(2, 0, 5000000),
            'icon' => 'wallet',
            'color' => '#10B981',
        ];
    }
}
