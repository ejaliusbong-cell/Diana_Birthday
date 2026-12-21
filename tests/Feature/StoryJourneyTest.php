<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoryJourneyTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_opening_has_no_navigation_or_footer(): void
    {
        $this->get('/')->assertOk()->assertDontSee('<nav', false)->assertDontSee('<footer', false)
            ->assertSee('Selamat ulang tahun ya, ra.');
    }

    public function test_future_pages_cannot_be_opened_or_unlocked_out_of_order(): void
    {
        $this->get('/story/gift')->assertForbidden()->assertSee('Kembali ke pembukaan');
        $this->post('/story/memories/advance')->assertForbidden()->assertSessionMissing('story.visited');
        $this->get('/story/unknown')->assertNotFound()->assertSee('Kembali ke pembukaan');
    }

    public function test_journey_unlocks_in_order_and_revisiting_does_not_reset_progress(): void
    {
        $this->post('/story/opening/advance')->assertRedirect('/story/appreciation');
        $this->get('/story/appreciation')->assertOk()->assertSee('Kenangan — terkunci');
        $this->post('/story/appreciation/advance')->assertRedirect('/story/memories');
        $this->get('/story/memories')->assertOk();
        $this->post('/story/memories/advance')->assertRedirect('/story/gift');
        $this->get('/story/gift')->assertOk();
        $this->post('/story/gift/advance')->assertRedirect('/story/thank-you');
        $this->get('/story/thank-you')->assertOk()->assertDontSee('data-story-advance', false);
        $this->get('/')->assertOk();
        $this->get('/story/gift')->assertOk();
        $this->post('/story/opening/advance')->assertSessionHas('story.visited', [
            'opening', 'appreciation', 'memories', 'gift', 'thank-you',
        ]);
    }

    public function test_json_progress_response_only_unlocks_the_immediate_next_page(): void
    {
        $this->postJson('/story/opening/advance', ['next' => 'thank-you'])
            ->assertOk()->assertJsonPath('next', 'appreciation')
            ->assertJsonPath('visited', ['opening', 'appreciation']);
    }

    public function test_closing_cannot_advance(): void
    {
        $this->withSession(['story.visited' => ['opening', 'thank-you']])
            ->postJson('/story/thank-you/advance')->assertUnprocessable();
    }
}
