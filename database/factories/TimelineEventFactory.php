<?php

namespace Database\Factories;

use App\Models\TimelineEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TimelineEvent> */
class TimelineEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => 'Kenangan pengujian',
            'description' => 'Hanya data pengujian.',
            'occurred_on' => '2026-01-01',
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
