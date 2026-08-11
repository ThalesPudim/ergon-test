<?php

namespace Database\Factories;

use App\Enums\InteractionType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Interaction>
 */
class InteractionFactory extends Factory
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
            'post_id' => Post::factory(),
            'type' => InteractionType::Follow,
        ];
    }

    public function recommend(): static
    {
        return $this->state(fn () => ['type' => InteractionType::Recommend]);
    }

    public function notRecommend(): static
    {
        return $this->state(fn () => ['type' => InteractionType::NotRecommend]);
    }
}
