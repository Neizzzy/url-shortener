<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\LinkStatistic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function testLinkIndexScreenCanBeRendered(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('links.index'));

        $response->assertStatus(200);
    }

    public function testGuestCantOpenLinkIndex(): void
    {
        $response = $this->actingAsGuest()
            ->get(route('links.index'));

        $response->assertStatus(403);
    }

    public function testUserCanCreateLink(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('links.create'));

        $response->assertStatus(200);
    }

    public function testGuestCannotCreateLink(): void
    {
        $response = $this->actingAsGuest()
            ->get(route('links.create'));

        $response->assertStatus(403);
    }

    public function testUserCanStoreLink(): void
    {
        $data = Link::factory()->make()->only('url');

        $response = $this->actingAs($this->user)
            ->post(route('links.store'), $data);

        $response->assertRedirect(route('links.index'));

        $this->assertDatabaseHas('links', $data);
    }

    public function testGuestCannotStoreLink(): void
    {
        $data = Link::factory()->make()->only('url');

        $response = $this->actingAsGuest()
            ->post(route('links.store'), $data);

        $response->assertStatus(403);

        $this->assertDatabaseEmpty('links');
    }

    public function testAuthorCanOpenLinkStatistic(): void
    {
        $link = Link::factory()->create(['user_id' => $this->user->id]);
        LinkStatistic::factory()->create(['link_id' => $link->id]);

        $response = $this->actingAs($this->user)
            ->get(route('links.show', $link));

        $response->assertStatus(200);
    }

    public function testOtherUserCantOpenLinkStatistic(): void
    {
        $link = Link::factory()->create();
        LinkStatistic::factory()->create(['link_id' => $link->id]);

        $response = $this->actingAs($this->user)
            ->get(route('links.show', $link));

        $response->assertStatus(403);
    }

    public function testGuestCantOpenLinkStatistic(): void
    {
        $link = Link::factory()->create();
        LinkStatistic::factory()->create(['link_id' => $link->id]);

        $response = $this->actingAsGuest()
            ->get(route('links.show', $link));

        $response->assertStatus(403);
    }

    public function testAuthorCanDeleteLink(): void
    {
        $link = Link::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)
            ->delete(route('links.destroy', $link));

        $response->assertRedirect(route('links.index'));

        $this->assertDatabaseMissing('links', ['id' => $link->id]);
    }

    public function testUserCantDeleteOtherUserLink(): void
    {
        $link = Link::factory()->create();

        $response = $this->actingAs($this->user)
            ->delete(route('links.destroy', $link));

        $response->assertStatus(403);

        $this->assertDatabaseHas('links', ['id' => $link->id]);
    }

    public function testGuestCantDeleteLink(): void
    {
        $link = Link::factory()->create();

        $response = $this->actingAsGuest()
            ->delete(route('links.destroy', $link));

        $response->assertStatus(403);

        $this->assertDatabaseHas('links', ['id' => $link->id]);
    }
}
