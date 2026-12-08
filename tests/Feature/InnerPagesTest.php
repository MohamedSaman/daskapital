<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Batch 10: inner pages redesigned to match the home page.
 */
class InnerPagesTest extends TestCase
{
    use RefreshDatabase;

    private const HEADER_PAGES = [
        '/about',
        '/services',
        '/services/cloud-bookkeeping-png',
        '/services/ai-financial-analytics',
        '/industries',
        '/industries/agriculture-businesses-png',
        '/how-we-work',
        '/insights',
        '/insights/xero-cloud-bookkeeping-png-gst-compliance',
        '/contact',
        '/book-assessment',
        '/privacy-policy',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function html(string $url): string
    {
        return $this->get($url)->assertOk()->getContent();
    }

    private function section(string $html, string $class): string
    {
        preg_match('/<section class="'.preg_quote($class, '/').'[^"]*".*?<\/section>/s', $html, $match);
        $this->assertNotEmpty($match, "no <section class=\"{$class}\">");

        return $match[0];
    }

    /**
     * Each <section> in order as "name:bg-colour", where name is its id or its first class.
     *
     * @return array<int, string>
     */
    private function sectionOrder(string $html): array
    {
        preg_match_all('/<section([^>]*)>/', $html, $m);

        return array_map(function (string $attrs) {
            preg_match('/id="([^"]+)"/', $attrs, $id);
            preg_match('/class="([^"]*)"/', $attrs, $class);
            preg_match('/\bbg-[a-z-]+/', $class[1] ?? '', $bg);

            return ($id[1] ?? strtok($class[1] ?? '', ' ')).':'.($bg[0] ?? '');
        }, $m[1]);
    }

    // 1. Shared page header

    public function test_every_inner_page_opens_with_the_tinted_page_header(): void
    {
        foreach (self::HEADER_PAGES as $url) {
            $html = $this->html($url);
            $header = $this->section($html, 'page-header');

            $this->assertStringContainsString('page-header bg-hero py-12 sm:py-16', $header, $url);
            $this->assertStringContainsString('<nav aria-label="Breadcrumb" class="text-sm text-slate-600">', $header, $url);
            $this->assertMatchesRegularExpression('/<h1 class="type-page-h1[^"]*">/', $header, $url);
            $this->assertSame(1, substr_count($html, '<h1'), "{$url} has one H1");
            $this->assertStringContainsString('mx-auto max-w-7xl px-6 lg:px-8', $header, "{$url} 24px side padding");
            // The header is the first section in <main>.
            $this->assertMatchesRegularExpression('/<main[^>]*>\s*(<article>\s*)?<section class="page-header/', $html, $url);
        }
    }

    public function test_inner_pages_use_24px_side_padding_on_mobile(): void
    {
        foreach (self::HEADER_PAGES as $url) {
            preg_match('/<main.*<\/main>/s', $this->html($url), $main);
            $this->assertDoesNotMatchRegularExpression('/class="[^"]*\bmx-auto\b[^"]*\bpx-4\b/', $main[0], "{$url} has a 16px container");
        }
    }

    public function test_page_h1_is_40px_then_52px_from_lg(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        preg_match('/@utility type-page-h1 \{.*?\n\}/s', $css, $rule);

        $this->assertNotEmpty($rule);
        $this->assertStringContainsString('font-size: 2.5rem;', $rule[0]);
        $this->assertMatchesRegularExpression('/@media \(width >= 64rem\) \{\s*font-size: 3\.25rem;/', $rule[0]);
    }

    public function test_header_photo_is_rounded_400px_on_desktop_and_240px_stacked_on_mobile(): void
    {
        $header = $this->section($this->html('/services/ai-financial-analytics'), 'page-header');

        $this->assertStringContainsString('grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12 lg:items-center', $header);
        $this->assertMatchesRegularExpression('/<img\s[^>]*class="page-header-photo h-\[240px\] w-full rounded-2xl object-cover lg:h-\[400px\]"/s', $header);
        $this->assertStringContainsString('fetchpriority="high"', $header);

        // Without a photo the header is one text column.
        $this->assertStringNotContainsString('page-header-photo', $this->section($this->html('/services'), 'page-header'));
    }

    // 2. About

    public function test_about_header_has_no_photo_until_the_office_photo_is_added(): void
    {
        config(['daskapital.about_photo_path' => sys_get_temp_dir().'/no-such-office-'.bin2hex(random_bytes(4)).'.webp']);
        $this->assertStringNotContainsString('page-header-photo', $this->section($this->html('/about'), 'page-header'));

        $file = sys_get_temp_dir().'/office-'.bin2hex(random_bytes(4)).'.webp';
        File::copy(public_path('images/sectors/agriculture.webp'), $file);
        config(['daskapital.about_photo_path' => $file]);

        try {
            $header = $this->section($this->html('/about'), 'page-header');
        } finally {
            File::delete($file);
        }

        [$width, $height] = getimagesize(public_path('images/sectors/agriculture.webp'));
        $this->assertMatchesRegularExpression('/<img src="[^"]+images\/about\/office\.webp" alt="The Das Kapital Limited office" width="'.$width.'" height="'.$height.'"[^>]*class="page-header-photo /', $header);
    }

    public function test_about_sections_alternate_with_one_navy_band(): void
    {
        $html = $this->html('/about');

        $this->assertSame([
            'page-header:bg-hero',
            'why-we-started:bg-white',
            'mission:bg-brand-navy',
            'values:bg-white',
            'steps-strip:bg-page',
            'closing-cta:bg-white',
        ], $this->sectionOrder($html));
        $this->assertSame(1, substr_count($html, 'bg-brand-navy py-14'), 'one navy band');
    }

    public function test_about_why_we_started_uses_the_editorial_grid(): void
    {
        preg_match('/<section id="why-we-started".*?<\/section>/s', $this->html('/about'), $match);
        $section = $match[0];

        $this->assertStringContainsString('lg:grid-cols-12', $section);
        $this->assertMatchesRegularExpression('/<div class="lg:col-span-4">\s*<h2 class="type-h2 lg:sticky lg:top-28">Why we started<\/h2>/', $section);
        $this->assertStringContainsString('<div class="lg:col-span-8">', $section);
    }

    public function test_about_mission_and_vision_are_two_statements_on_navy(): void
    {
        preg_match('/<section id="mission".*?<\/section>/s', $this->html('/about'), $band);

        $this->assertSame(2, substr_count($band[0], '<h2 class="text-sm font-semibold text-brand-teal">'));
        $this->assertStringContainsString('>Our mission</h2>', $band[0]);
        $this->assertStringContainsString('>Our vision</h2>', $band[0]);
        $this->assertSame(2, substr_count($band[0], '<p class="mt-4 font-heading text-2xl leading-snug font-semibold tracking-tight text-white">'));
        $this->assertStringContainsString(e(CorporateProfile::MISSION), $band[0]);
        $this->assertStringContainsString(e(CorporateProfile::VISION), $band[0]);
    }

    public function test_about_values_are_three_columns_with_icon_squares(): void
    {
        preg_match('/<section id="values".*?<\/section>/s', $this->html('/about'), $values);

        $this->assertStringContainsString('grid grid-cols-1 gap-10 md:grid-cols-3', $values[0]);
        $this->assertSame(3, substr_count($values[0], 'flex h-12 w-12 items-center justify-center rounded-lg bg-brand-teal/12'));
        foreach (['Accuracy.', 'Confidentiality.', 'Client-focused advice.'] as $value) {
            $this->assertStringContainsString('<h3 class="mt-5 type-h3">'.$value.'</h3>', $values[0]);
        }
    }

    public function test_about_shows_the_five_step_strip_linking_to_how_we_work(): void
    {
        $strip = $this->section($this->html('/about'), 'steps-strip');

        $this->assertStringContainsString('>How we work with you</h2>', $strip);
        $this->assertStringContainsString('href="'.route('process').'"', $strip);
        $this->assertStringContainsString('>See how we work</a>', $strip);
        $this->assertSame(5, substr_count($strip, 'font-heading text-4xl leading-none font-semibold text-brand-teal-deep'));
        foreach (CorporateProfile::howWeWork() as $step) {
            $this->assertStringContainsString($step['title'], $strip);
        }
    }

    // 3. Services index

    public function test_services_index_is_header_grid_step_strip_and_closing_cta(): void
    {
        $html = $this->html('/services');

        $this->assertSame(['page-header:bg-hero', 'services:bg-white', 'steps-strip:bg-page', 'closing-cta:bg-white'], $this->sectionOrder($html));
        $this->assertStringNotContainsString('page-header-photo', $html);

        preg_match('/<section id="services".*?<\/section>/s', $html, $grid);
        $this->assertStringContainsString('service-grid grid grid-cols-1 lg:grid-cols-2', $grid[0]);
        $this->assertSame(4, substr_count($grid[0], 'flex h-12 w-12 items-center justify-center rounded-lg bg-brand-teal/12'));
        // On white the hover is page-white, not white.
        $this->assertSame(4, substr_count($grid[0], 'hover:bg-page'));
        $this->assertStringNotContainsString('hover:bg-white', $grid[0]);

        $strip = $this->section($html, 'steps-strip');
        $this->assertStringContainsString('href="'.route('process').'"', $strip);
        $this->assertSame(5, substr_count($strip, '<li class="flex items-baseline gap-4'));
    }
}
