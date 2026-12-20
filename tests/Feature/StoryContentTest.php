<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\TimelineEvent;
use Database\Seeders\StoryContentSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoryContentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_timeline_is_chronological_and_hides_drafts_and_undated_entries(): void
    {
        TimelineEvent::factory()->create(['title' => 'Later memory', 'occurred_on' => '2026-05-01']);
        TimelineEvent::factory()->create(['title' => 'Earlier memory', 'occurred_on' => '2025-01-01']);
        TimelineEvent::factory()->unpublished()->create(['title' => 'Hidden draft']);
        TimelineEvent::factory()->create(['title' => 'Unconfirmed date', 'occurred_on' => null]);

        $this->withSession(['story.visited' => ['opening', 'appreciation']])
            ->get('/story/appreciation')->assertOk()
            ->assertSeeInOrder(['Earlier memory', 'Later memory'])
            ->assertDontSee('Hidden draft')->assertDontSee('Unconfirmed date');
    }

    public function test_personal_content_is_html_escaped(): void
    {
        TimelineEvent::factory()->create(['title' => '<script>alert(1)</script>']);
        $this->withSession(['story.visited' => ['opening', 'appreciation']])
            ->get('/story/appreciation')->assertOk()
            ->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_reseeding_does_not_overwrite_edited_content_or_duplicate_records(): void
    {
        $this->seed(StoryContentSeeder::class);
        TimelineEvent::where('slug', 'first-memory-draft')->update(['title' => 'Edited by owner']);
        $count = MediaAsset::count();

        $this->seed(StoryContentSeeder::class);

        $this->assertDatabaseHas('timeline_events', ['slug' => 'first-memory-draft', 'title' => 'Edited by owner']);
        $this->assertDatabaseCount('timeline_events', 1);
        $this->assertDatabaseCount('media_assets', $count);
        $this->assertDatabaseHas('media_assets', ['slug' => 'gift-ring', 'is_published' => false, 'path' => null]);
    }

    public function test_import_copies_only_selected_media_and_keeps_existing_files(): void
    {
        Storage::fake('story');
        Storage::fake('source');
        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imagejpeg($image);
        $bytes = ob_get_clean();
        imagedestroy($image);
        Storage::disk('source')->put('photo.jpg', $bytes);
        config(['story.media_source_root' => Storage::disk('source')->path(''),
            'story.media' => [['slug' => 'selected-photo', 'kind' => 'photo', 'title' => 'Selected', 'source' => 'photo.jpg']]]);

        $this->artisan('story:import-media')->assertSuccessful();
        Storage::disk('story')->assertExists('selected-photo.jpg');
        Storage::disk('source')->assertExists('photo.jpg');
        $this->assertDatabaseHas('media_assets', ['slug' => 'selected-photo', 'is_published' => true, 'mime_type' => 'image/jpeg']);

        MediaAsset::where('slug', 'selected-photo')->update(['is_published' => false]);
        $this->artisan('story:import-media')->assertSuccessful();
        $this->assertDatabaseCount('media_assets', 1);
        $this->assertDatabaseHas('media_assets', ['slug' => 'selected-photo', 'is_published' => false]);
    }

    public function test_import_rejects_unsupported_content_and_does_not_publish_it(): void
    {
        Storage::fake('story');
        Storage::fake('source');
        Storage::disk('source')->put('fake.jpg', '<?php echo "not an image";');
        config(['story.media_source_root' => Storage::disk('source')->path(''),
            'story.media' => [['slug' => 'invalid', 'kind' => 'photo', 'title' => 'Invalid', 'source' => 'fake.jpg']]]);

        $this->artisan('story:import-media')->assertFailed();
        $this->assertDatabaseCount('media_assets', 0);
        Storage::disk('story')->assertMissing('invalid.jpg');
        Storage::disk('source')->assertExists('fake.jpg');
    }
}
