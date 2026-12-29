<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class StoryJourneyTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['story.opening_passcode_hashes' => [
            bcrypt('123456'),
            bcrypt('654321'),
        ]]);
    }

    public function test_opening_has_no_navigation_or_story_footer(): void
    {
        $this->get('/')->assertOk()->assertDontSee('<nav', false)->assertDontSee('class="story-footer"', false)
            ->assertSee('Selamat ulang tahun ya, ra.')->assertSee('Rahasia')->assertDontSee('123456')->assertDontSee('654321');
    }

    #[TestWith([[]])]
    #[TestWith([['passcode' => '12345']])]
    #[TestWith([['passcode' => '1234567']])]
    #[TestWith([['passcode' => '000000']])]
    #[TestWith([['passcode' => ['123456']]])]
    public function test_invalid_opening_code_returns_422_and_keeps_page_two_locked(array $payload): void
    {
        $this->postJson('/story/opening/advance', $payload)
            ->assertUnprocessable()->assertJsonPath('message', 'Kodenya belum tepat. Coba lagi, Ra.')
            ->assertSessionMissing('story.visited');
        $this->get('/story/appreciation')->assertForbidden();
    }

    public function test_future_pages_cannot_be_opened_or_unlocked_out_of_order(): void
    {
        $this->get('/story/gift')->assertForbidden()->assertSee('Kembali ke pembukaan');
        $this->post('/story/memories/advance')->assertForbidden()->assertSessionMissing('story.visited');
        $this->get('/story/unknown')->assertNotFound()->assertSee('Kembali ke pembukaan');
    }

    public function test_journey_unlocks_in_order_and_revisiting_does_not_reset_progress(): void
    {
        $this->post('/story/opening/advance', ['passcode' => '123456'])->assertRedirect('/story/appreciation');
        $this->get('/story/appreciation')->assertOk()->assertSee('Kenangan — terkunci');
        $this->post('/story/appreciation/advance')->assertRedirect('/story/memories');
        $this->get('/story/memories')->assertOk();
        $this->post('/story/memories/advance')->assertRedirect('/story/gift');
        $this->get('/story/gift')->assertOk();
        $this->post('/story/gift/advance')->assertRedirect('/story/thank-you');
        $this->get('/story/thank-you')->assertOk()->assertDontSee('data-story-advance', false);
        $this->get('/')->assertOk();
        $this->get('/story/gift')->assertOk();
        $this->post('/story/opening/advance', ['passcode' => '123456'])->assertSessionHas('story.visited', [
            'opening', 'appreciation', 'memories', 'gift', 'thank-you',
        ]);
    }

    public function test_json_progress_response_only_unlocks_the_immediate_next_page(): void
    {
        $this->postJson('/story/opening/advance', ['passcode' => '654321', 'next' => 'thank-you'])
            ->assertOk()->assertJsonPath('next', 'appreciation')
            ->assertJsonPath('visited', ['opening', 'appreciation']);
    }

    public function test_closing_cannot_advance(): void
    {
        $this->withSession(['story.visited' => ['opening', 'thank-you']])
            ->postJson('/story/thank-you/advance')->assertUnprocessable();
    }
}
