<?php

namespace Database\Factories;

use App\Models\JobPosting;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobPosting>
 */
class JobPostingFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Senior Laravel Developer', 'Product Designer', 'Data Analyst', 'DevOps Engineer',
            'Marketing Manager', 'QA Engineer', 'Mobile Developer', 'Cloud Architect',
            'Business Analyst', 'UI/UX Designer',
        ]). ' ('.fake()->randomElement(['Junior', 'Mid', 'Senior']).')';

        return [
            'organization_id' => Organization::factory(),
            'posted_by' => null,
            'title' => $title,
            'slug' => JobPosting::generateSlug($title.'-'.fake()->unique()->numberBetween(1, 99999)),
            'description' => fake()->paragraphs(3, true),
            'requirements' => fake()->sentence(8)."\n".fake()->sentence(8)."\n".fake()->sentence(8),
            'location' => fake()->city().', '.fake()->country(),
            'workplace' => fake()->randomElement(JobPosting::WORKPLACES),
            'employment_type' => fake()->randomElement(JobPosting::EMPLOYMENT_TYPES),
            'experience_level' => fake()->randomElement(JobPosting::EXPERIENCE_LEVELS),
            'salary_min' => fake()->randomElement([null, 1200, 2500, 4000, 6000]),
            'salary_max' => fn (array $attrs) => $attrs['salary_min'] !== null ? $attrs['salary_min'] + fake()->numberBetween(500, 4000) : null,
            'currency' => 'USD',
            'vacancies' => fake()->numberBetween(1, 3),
            'status' => JobPosting::STATUS_OPEN,
            'posted_at' => now(),
            'expires_at' => now()->addDays(45),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => JobPosting::STATUS_PENDING, 'posted_at' => null]);
    }

    public function closed(): static
    {
        return $this->state(fn () => ['status' => JobPosting::STATUS_CLOSED]);
    }
}