<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Statuses;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use PHPUnit\Logging\OpenTestReporting\Status;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProjectsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? 1,
            'status_id' => Statuses::inRandomOrder()->value('id') ?? 1,
            'category_id' => Category::inRandomOrder()->value('id') ?? 1,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(4),
            'git_link' => $this->faker->boolean(70)
             ? $this->faker->url()
            :null,
            'image' => $this->faker->imageUrl(640,480,'projects', true),
            'tags' => [
                $this->faker->randomElement(['laravel', 'php', 'vue', 'api', 'docker']),
                $this->faker->randomElement(['frontend', 'backend', 'fullstack']),
            ],
            'stack' => [
                $this->faker->randomElement(['Laravel', 'Vue.js', 'React', 'MySQL', 'PostgreSQL']),
                $this->faker->randomElement(['Redis', 'Docker', 'Nginx', 'TailwindCSS']),
            ],
            'demo_url' => $this->faker->boolean(50)
            ? $this->faker->url()
                :null,
        ];
    }
}
