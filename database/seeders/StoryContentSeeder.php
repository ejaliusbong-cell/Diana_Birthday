<?php

namespace Database\Seeders;

use App\Models\MediaAsset;
use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;

class StoryContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('story.media') as $index => $item) {
            MediaAsset::firstOrCreate(['slug' => $item['slug']], [
                'kind' => $item['kind'], 'title' => $item['title'],
                'alt_text' => $item['alt_text'], 'sort_order' => $index,
                'is_published' => false, 'license' => 'Personal collection — supplied by owner',
            ]);
        }
        MediaAsset::firstOrCreate(['slug' => 'gift-ring'], [
            'kind' => 'ring', 'title' => 'Cincin untukmu', 'alt_text' => 'Foto cincin',
            'is_published' => false,
        ]);
        TimelineEvent::firstOrCreate(['slug' => 'first-memory-draft'], [
            'title' => '[Judul kenangan]', 'description' => '[Cerita dan tanggal menunggu konfirmasi.]',
            'is_published' => false,
        ]);
    }
}
