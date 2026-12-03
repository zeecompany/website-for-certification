<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4, true);

        return [
            'instructor_id' => User::factory()->instructor(),
            'title' => $title,
            'slug' => Course::generateSlug($title.'-'.fake()->unique()->numberBetween(1, 99999)),
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(Course::CATEGORIES),
            'level' => fake()->randomElement(Course::LEVELS),
            'language' => 'en',
            'price' => fake()->randomElement([0, 19, 29, 49, 79, 99]),
            'duration_minutes' => fake()->numberBetween(60, 900),
            'requirements' => fake()->sentence(6)."\n".fake()->sentence(6),
            'outcomes' => fake()->sentence(6)."\n".fake()->sentence(6),
            'status' => Course::STATUS_PUBLISHED,
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => Course::STATUS_DRAFT, 'published_at' => null]);
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => Course::STATUS_PENDING, 'submitted_at' => now(), 'published_at' => null]);
    }
}