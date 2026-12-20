<?php

namespace App\Console\Commands;

use App\Models\MediaAsset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ImportStoryMedia extends Command
{
    protected $signature = 'story:import-media {--replace : Replace previously imported files and republish them}';

    protected $description = 'Import only the configured local story media without changing the originals';

    public function handle(): int
    {
        $root = realpath(config('story.media_source_root'));
        if (! $root || ! is_dir($root)) {
            $this->error('Media source directory is unavailable. Configure story.media_source_root.');

            return self::FAILURE;
        }

        $failures = 0;
        foreach (config('story.media') as $index => $item) {
            $validator = Validator::make($item, [
                'slug' => ['required', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'kind' => ['required', Rule::in(['photo', 'video', 'ring'])],
                'title' => ['required', 'string', 'max:255'],
                'alt_text' => ['nullable', 'string'],
                'source' => ['required', 'string'],
            ]);
            if ($validator->fails()) {
                $this->error('Invalid media manifest entry: '.$index);
                $failures++;

                continue;
            }

            $source = realpath($root.DIRECTORY_SEPARATOR.$item['source']);
            if (! $source || ! is_file($source) || ! str_starts_with($source, $root.DIRECTORY_SEPARATOR)) {
                $this->error('Missing or invalid source for '.$item['slug']);
                $failures++;

                continue;
            }

            $mime = mime_content_type($source);
            $extensions = $item['kind'] === 'video'
                ? ['video/mp4' => 'mp4']
                : ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (! isset($extensions[$mime])) {
                $this->error('Unsupported media type for '.$item['slug']);
                $failures++;

                continue;
            }

            $media = MediaAsset::firstOrCreate(['slug' => $item['slug']], [
                'kind' => $item['kind'], 'title' => $item['title'],
                'alt_text' => $item['alt_text'] ?? null, 'sort_order' => $index,
                'license' => 'Personal collection — supplied by owner',
            ]);
            $disk = Storage::disk('story');
            if ($media->path && $disk->exists($media->path) && ! $this->option('replace')) {
                $this->line('Kept: '.$item['slug']);

                continue;
            }

            $path = $item['slug'].'.'.$extensions[$mime];
            $stream = fopen($source, 'rb');
            if ($stream === false) {
                $this->error('Cannot read '.$item['slug']);
                $failures++;

                continue;
            }
            try {
                $disk->put($path, $stream);
            } finally {
                fclose($stream);
            }
            $media->update(['path' => $path, 'mime_type' => $mime, 'is_published' => true]);
            $this->info('Imported: '.$item['slug']);
        }

        return $failures === 0 ? self::SUCCESS : self::FAILURE;
    }
}
