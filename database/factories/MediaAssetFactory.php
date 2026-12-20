<?php

namespace Database\Factories;

use App\Models\MediaAsset;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MediaAsset> */
class MediaAssetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'kind' => 'photo',
            'title' => 'Foto pengujian',
            'alt_text' => 'Deskripsi foto pengujian',
            'path' => 'sample.jpg',
            'mime_type' => 'image/jpeg',
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function video(): static
    {
        return $this->state(fn () => ['kind' => 'video', 'path' => 'sample.mp4', 'mime_type' => 'video/mp4']);
    }
}
