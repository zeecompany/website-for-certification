<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_STUDENT,
            'phone' => fake()->e164PhoneNumber(),
            'bio' => fake()->optional(0.5)->paragraph(),
            'headline' => fake()->optional(0.5)->sentence(),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => User::ROLE_ADMIN, 'username' => 'admin-'.fake()->unique()->numberBetween(1, 99999)]);
    }

    public function instructor(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_INSTRUCTOR,
            'username' => 'instructor-'.fake()->unique()->numberBetween(1, 99999),
        ]);
    }

    public function employer(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_EMPLOYER,
            'username' => 'employer-'.fake()->unique()->numberBetween(1, 99999),
        ]);
    }

    public function deactivated(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}