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

    public function test_editorial_sections_put_a_sticky_heading_in_four_columns_and_content_in_eight(): void
    {
        $html = $this->home();

        foreach (['services' => 'What we do', 'industries' => 'Who we work with', 'why' => 'Why businesses choose Kapital PNG'] as $id => $heading) {
            preg_match('/<section id="'.$id.'".*?<\/section>/s', $html, $section);
            $this->assertNotEmpty($section, $id);
            $this->assertStringContainsString('lg:grid-cols-12', $section[0], $id);
            $this->assertMatchesRegularExpression('/<div class="lg:col-span-4">\s*(<div class="lg:sticky lg:top-28">\s*)?<h2 class="type-h2[^"]*">'.preg_quote($heading, '/').'<\/h2>/', $section[0], $id);
            $this->assertStringContainsString('lg:sticky', $section[0], $id);
            $this->assertStringContainsString('lg:col-span-8', $section[0], $id);
        }
    }

    public function test_how_we_work_is_a_timeline_with_teal_numerals(): void
    {
        $html = $this->home();

        preg_match('/<section id="process".*?<\/section>/s', $html, $section);
        $this->assertStringContainsString('lg:grid-cols-5', $section[0]);
        $this->assertStringContainsString('lg:before:h-px lg:before:bg-brand-teal', $section[0]);
        $this->assertSame(5, preg_match_all('/font-serif text-5xl leading-none font-medium text-brand-teal[^"]*">\d<\/span>/', $section[0]));
    }
}
