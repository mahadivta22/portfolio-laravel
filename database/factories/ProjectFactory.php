<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 999),
            'short_description' => fake()->paragraph(),
            'description' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(['Web Application', 'Mobile Application / Machine Learning', 'UI/UX Design', 'Full-Stack']),
            'technologies' => ['Laravel', 'Tailwind CSS', 'Vue.js', 'MySQL'],
            'thumbnail' => null,
            'github_url' => 'https://github.com/mahadivta/' . Str::slug($title),
            'demo_url' => 'https://demo.example.com/' . Str::slug($title),
            'project_date' => fake()->date('Y-m'),
            'role' => 'Full-Stack Developer',
            'featured' => false,
            'status' => 'published',
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the project is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }

    /**
     * Indicate that the project is in draft status.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * Indicate that the project is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }
}
