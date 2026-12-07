<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeVisualTest extends TestCase
{
    use RefreshDatabase;

    private function home(): string
    {
        $this->seed(DatabaseSeeder::class);

        return $this->get('/')->assertOk()->getContent();
    }

    public function test_home_sections_alternate_white_and_page_white_with_two_navy_bands(): void
    {
        $html = $this->home();

        preg_match_all('/<section id="([a-z-]+)" class="(bg-[a-z-]+)/', $html, $matches, PREG_SET_ORDER);
        $backgrounds = array_column($matches, 2, 1);

        $this->assertSame([
            'top' => 'bg-white',
            'problem' => 'bg-page',
            'services' => 'bg-white',
            'process' => 'bg-brand-navy',
            'industries' => 'bg-white',
            'reports' => 'bg-page',
            'why' => 'bg-white',
            'insights' => 'bg-page',
            'contact' => 'bg-brand-navy',
        ], array_intersect_key($backgrounds, array_flip(['top', 'problem', 'services', 'process', 'industries', 'reports', 'why', 'insights', 'contact'])));
    }
}
