<?php

namespace LvlupDev\UserIsAdmin\Tests\Fixtures\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use LvlupDev\UserIsAdmin\Tests\Fixtures\Models\User;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => bcrypt('password'),
        ];
    }

    public function admin(): static
    {
        return $this->afterCreating(function (User $user): void {
            $user->forceFill(['is_admin' => true])->saveQuietly();
        });
    }
}
