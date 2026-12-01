<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_home_page_redirects_to_the_panel(): void
    {
        $this->get('/')->assertRedirect('/admin');
    }

    public function test_the_ai_assistant_page_renders_for_the_demo_admin(): void
    {
        $this->actingAs(User::query()->where('email', 'admin@example.com')->firstOrFail());

        $this->get('/admin/ai-assistant')
            ->assertOk()
            ->assertSee('Ask anything or type @ to add context')
            ->assertSee('Orders summary');
    }

    public function test_the_seeder_creates_the_demo_data(): void
    {
        $this->assertDatabaseCount('customers', 8);
        $this->assertDatabaseCount('products', 7);
        $this->assertDatabaseCount('orders', 60);
    }
}
