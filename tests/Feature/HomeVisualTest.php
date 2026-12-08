<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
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

        foreach (['services' => 'What we do', 'industries' => 'Who we work with', 'why' => 'Why businesses choose Das Kapital Limited'] as $id => $heading) {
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

    public function test_home_renders_seven_industry_tiles_linking_to_the_industry_pages(): void
    {
        $html = $this->home();

        preg_match_all('/<a\s+href="([^"]+)"\s+class="industry-tile /', $html, $links);
        $expected = array_map(fn ($sector) => route('sectors.show', $sector['slug']), CorporateProfile::defaultSectors());

        $this->assertCount(7, $links[1]);
        $this->assertSame($expected, $links[1]);

        foreach ($expected as $url) {
            $this->get(parse_url($url, PHP_URL_PATH))->assertOk();
        }
    }

    public function test_industry_tiles_fall_back_to_current_photos_or_solid_navy(): void
    {
        $html = $this->home();

        preg_match('/<section id="industries".*?<\/section>/s', $html, $section);

        // Retail and professional keep their current photo; the other five are navy tiles.
        $this->assertSame(2, substr_count($section[0], '<img'));
        $this->assertStringContainsString('images/sectors/retail.webp', $section[0]);
        $this->assertStringContainsString('images/sectors/professional.webp', $section[0]);
        $this->assertSame(2, substr_count($section[0], 'bg-linear-to-t'), 'one gradient per photo tile only');
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+retail\.webp"\s+alt="[^"]+"\s+width="900"\s+height="600"\s+loading="lazy"/', $section[0]);
        $this->assertStringNotContainsString('<ul class="grid grid-cols-1 border-t', $section[0]);
    }

    public function test_an_industry_image_in_public_images_industries_takes_precedence(): void
    {
        $file = public_path('images/industries/agriculture-businesses-png.webp');
        $created = ! is_file($file);

        if ($created) {
            File::ensureDirectoryExists(dirname($file));
            File::copy(public_path('images/sectors/agriculture.webp'), $file);
        }

        try {
            $html = $this->home();
            $this->assertMatchesRegularExpression('/<img\\s+src="[^"]+images\\/industries\\/agriculture-businesses-png\\.webp"\\s+alt="Coffee cooperative manager with a tablet among coffee plants"/', $html);
        } finally {
            if ($created) {
                File::delete($file);
                if (File::isEmptyDirectory(dirname($file))) {
                    File::deleteDirectory(dirname($file));
                }
            }
        }
    }

    public function test_photo_band_shows_the_placeholder_until_the_team_photo_exists(): void
    {
        if (is_file(public_path('images/home/team.webp'))) {
            $this->markTestSkipped('Team photo supplied.');
        }

        $this->assertStringContainsString('<mark class="to-confirm">[To confirm: photo of your team or office]</mark>', $this->home());
    }

    public function test_reports_section_has_a_summary_card_and_a_six_bar_sample_chart(): void
    {
        $html = $this->home();

        preg_match('/<section id="reports".*?<\/section>/s', $html, $section);
        $this->assertStringContainsString('Sample summary', $section[0]);
        $this->assertStringContainsString('Cash is up K&nbsp;12,400', $section[0]);
        $this->assertSame(5, substr_count($section[0], 'fill="#22B7A7"'));
        $this->assertSame(1, substr_count($section[0], 'fill="#123B5C"'));
        $this->assertStringContainsString('Dec K 58,700', $section[0]);
        $this->assertStringContainsString('<p class="text-sm text-slate-600">Sample</p>', $section[0]);
    }

    public function test_service_rows_trust_row_and_buttons_carry_the_detail_styles(): void
    {
        $html = $this->home();

        preg_match('/<section id="services".*?<\/section>/s', $html, $section);
        $this->assertSame(4, substr_count($section[0], 'mt-1 h-6 w-6 shrink-0 text-brand-teal'));
        $this->assertStringContainsString('hover:bg-page', $section[0]);
        $this->assertStringContainsString('group-hover:translate-x-1', $section[0]);

        $this->assertSame(3, substr_count($html, 'class="trust-item flex items-center gap-2">'));
        $this->assertMatchesRegularExpression('/trust-item[^>]*>\s*<svg class="h-4 w-4 shrink-0 text-brand-teal"/', $html);

        preg_match_all('/<a[^>]+href="[^"]*book-assessment"[^>]*class="([^"]*rounded-lg[^"]*)"|<a\s+href="[^"]*book-assessment"\s+class="([^"]*rounded-lg[^"]*)"/', $html, $buttons);
        $classes = array_filter(array_merge($buttons[1], $buttons[2]));
        $this->assertNotEmpty($classes);
        foreach ($classes as $class) {
            $this->assertStringContainsString('h-12', $class);
            $this->assertStringContainsString('text-base', $class);
        }
    }
}
