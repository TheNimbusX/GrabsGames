<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Post;
use App\Models\StudioProfile;
use App\Models\User;
use Database\Seeders\SiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_every_admin_screen_renders(): void
    {
        $this->seed(SiteSeeder::class);
        $this->actingAs(User::factory()->create());

        $urls = [
            '/admin',
            '/admin/games',
            '/admin/games/create',
            '/admin/games/'.Game::first()->id.'/edit',
            '/admin/posts',
            '/admin/posts/create',
            '/admin/posts/'.Post::first()->id.'/edit',
            '/admin/studio-profiles/'.StudioProfile::current()->id.'/edit',
            '/admin/social-links',
            '/admin/contact-messages',
            '/admin/subscribers',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }
}
