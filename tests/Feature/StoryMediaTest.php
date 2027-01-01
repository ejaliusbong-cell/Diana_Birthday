<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoryMediaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_media_is_locked_until_its_page_is_unlocked(): void
    {
        $media = MediaAsset::factory()->create();
        $this->get(route('story.media', $media->slug))->assertForbidden();
    }

    public function test_unpublished_and_missing_media_are_not_served(): void
    {
        Storage::fake('story');
        $draft = MediaAsset::factory()->unpublished()->create();
        $missing = MediaAsset::factory()->create();
        $this->withSession(['story.visited' => ['opening', 'gift']]);
        $this->get(route('story.media', $draft->slug))->assertNotFound();
        $this->get(route('story.media', $missing->slug))->assertNotFound();
        Storage::disk('story')->assertMissing('sample.jpg');
    }

    public function test_published_media_is_served_with_private_cache_headers(): void
    {
        Storage::fake('story');
        Storage::disk('story')->put('sample.jpg', 'image-test-data');
        $media = MediaAsset::factory()->create();
        $this->withSession(['story.visited' => ['opening', 'gift']])
            ->get(route('story.media', $media->slug))->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        Storage::disk('story')->assertExists('sample.jpg');
    }

    public function test_video_supports_range_requests_for_playback_seeking(): void
    {
        Storage::fake('story');
        Storage::disk('story')->put('sample.mp4', '0123456789');
        $video = MediaAsset::factory()->video()->create();
        $this->withSession(['story.visited' => ['opening', 'memories']])
            ->withHeader('Range', 'bytes=0-3')
            ->get(route('story.media', $video->slug))->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 0-3/10');
        Storage::disk('story')->assertExists('sample.mp4');
    }

    public function test_gallery_orders_published_videos_and_loads_only_the_first_source_initially(): void
    {
        config(['story.media' => [['slug' => 'second', 'silent' => true]]]);
        MediaAsset::factory()->video()->create(['slug' => 'second', 'sort_order' => 2, 'title' => 'Klip kedua']);
        MediaAsset::factory()->video()->create(['slug' => 'first', 'sort_order' => 1, 'title' => 'Klip pertama']);
        MediaAsset::factory()->video()->unpublished()->create(['title' => 'Klip privat']);

        $this->withSession(['story.visited' => ['opening', 'appreciation', 'memories']])
            ->get('/story/memories')->assertOk()
            ->assertSeeInOrder([
                '<source src="'.route('story.media', 'first').'"', 'KENANGAN / 01', 'Klip pertama',
                'data-silent', '<source data-src="'.route('story.media', 'second').'"', 'KENANGAN / 02', 'Klip kedua',
            ], false)
            ->assertDontSee('Klip privat');
    }

    public function test_web_video_keeps_access_restrictions_and_falls_back_when_outdated(): void
    {
        $disk = Storage::fake('story');
        $disk->put('sample.mp4', 'original');
        $disk->put('web/sample.mp4', 'short');
        $video = MediaAsset::factory()->video()->create();
        $url = route('story.media', $video->slug);
        $this->get($url)->assertForbidden();

        $this->withSession(['story.visited' => ['opening', 'memories']])
            ->withHeader('Range', 'bytes=0-2')->get($url)->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 0-2/5')
            ->assertHeaderContains('Cache-Control', 'private');

        touch($disk->path('web/sample.mp4'), time() - 60);
        clearstatcache();
        $this->get($url)->assertStatus(206)->assertHeader('Content-Range', 'bytes 0-2/8');
    }

    public function test_media_path_cannot_escape_storage_root(): void
    {
        Storage::fake('story');
        $media = MediaAsset::factory()->create(['path' => '../../../../.env']);
        $this->withSession(['story.visited' => ['opening', 'gift']])
            ->get(route('story.media', $media->slug))->assertNotFound();
        Storage::disk('story')->assertMissing('sample.jpg');
    }
}
