<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reportable_type' => Post::class,
            'reportable_id' => Post::factory(),
            'reason' => Report::REASON_SPAM,
            'status' => Report::STATUS_PENDING,
            'details' => null,
        ];
    }

    public function dismissed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Report::STATUS_DISMISSED,
        ]);
    }

    public function actioned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Report::STATUS_ACTIONED,
        ]);
    }
}
