<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'type' => fake()->randomElement(PostType::cases()),
            'description' => fake()->paragraph(),
            'status' => PostStatus::Open,
        ];
    }

    /**
     * Publicação já encerrada pelo autor.
     * Usado nos testes das regras de bloqueio de voto.
     */
    public function closed(): static
    {
        return $this->state(fn () => ['status' => PostStatus::Closed]);
    }

}
