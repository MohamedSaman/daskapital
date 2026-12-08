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

    public function test_home_sections_alternate_white_and_page_white_with_navy_hero_and_bands(): void
    {
        $html = $this->home();

        preg_match_all('/<section id="([a-z-]+)" class="(bg-[a-z-]+)/', $html, $matches, PREG_SET_ORDER);
        $backgrounds = array_column($matches, 2, 1);

        $this->assertSame([
            'top' => 'bg-brand-navy',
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

        foreach (['industries' => 'Who we work with', 'why' => 'Why businesses choose Das Kapital Limited'] as $id => $heading) {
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

        // Exactly 7 industry links in the section: the 8th tile is the booking call, not an industry.
        preg_match('/<section id="industries".*?<\/section>/s', $html, $section);
        preg_match_all('/href="[^"]*\/industries\/[a-z0-9-]+"/', $section[0], $industryLinks);
        $this->assertCount(7, $industryLinks[0]);
        $this->assertSame(8, substr_count($section[0], '<li'));

        // The 8th tile: navy, white question, teal button to /book-assessment, hidden below lg.
        preg_match('/<li class="industry-cta hidden lg:block">.*?<\/li>/s', $section[0], $cta);
        $this->assertNotEmpty($cta);
        $this->assertStringContainsString('bg-brand-navy', $cta[0]);
        $this->assertStringContainsString('<p class="font-serif text-xl leading-snug text-white">Not sure where you fit?</p>', $cta[0]);
        $this->assertMatchesRegularExpression('/href="[^"]*\/book-assessment"\s+class="[^"]*bg-brand-teal[^"]*text-brand-navy[^"]*"\s*>\s*Book a free assessment\s*</', $cta[0]);

        // Below 640px: two per row, 180px tiles.
        $this->assertStringContainsString('<ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">', $section[0]);
        $this->assertSame(7, substr_count($section[0], 'industry-tile group relative flex h-[180px]'));
        $this->assertSame(7, substr_count($section[0], 'sm:h-auto sm:aspect-[4/5]'));
    }

    public function test_industry_tiles_use_a_new_photo_then_the_current_photo_then_navy(): void
    {
        // Point the tile lookup at a temporary folder, so the result does not depend
        // on which photos are in public/images/industries/.
        $dir = sys_get_temp_dir().'/industry-tiles-'.bin2hex(random_bytes(4));
        File::ensureDirectoryExists($dir);
        File::copy(public_path('images/sectors/agriculture.webp'), $dir.'/agriculture-businesses-png.webp');
        config(['daskapital.industry_images_path' => $dir]);

        try {
            $html = $this->home();
        } finally {
            File::deleteDirectory($dir);
        }

        preg_match('/<section id="industries".*?<\/section>/s', $html, $section);
        preg_match_all('/<li>\s*<a\s+href="[^"]*\/industries\/([a-z0-9-]+)".*?<\/li>/s', $section[0], $matches);
        $tiles = array_combine($matches[1], $matches[0]);
        $this->assertCount(7, $tiles);

        // 1. A new photo in the folder takes precedence.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/industries\/agriculture-businesses-png\.webp"\s+alt="Coffee cooperative manager with a tablet among coffee plants"\s+width="\d+"\s+height="\d+"\s+loading="lazy"/', $tiles['agriculture-businesses-png']);

        // 2. Retail and professional without a new photo keep their current photo.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/sectors\/retail\.webp"\s+alt="A shop assistant taking a card payment at a point-of-sale terminal"\s+width="900"\s+height="600"\s+loading="lazy"/', $tiles['retail-trade-services-png']);
        $this->assertStringContainsString('images/sectors/professional.webp', $tiles['professional-practices-consultancies-png']);

        // 3. Import and export without a new photo is a solid navy tile.
        $this->assertStringNotContainsString('<img', $tiles['import-export-businesses-png']);
        $this->assertStringNotContainsString('bg-linear-to-t', $tiles['import-export-businesses-png']);
        $this->assertStringContainsString('bg-brand-navy', $tiles['import-export-businesses-png']);

        // Only those three tiles have a photo, each with one gradient; the rest are navy.
        $this->assertSame(3, substr_count($section[0], '<img'));
        $this->assertSame(3, substr_count($section[0], 'bg-linear-to-t'), 'one gradient per photo tile only');
        $this->assertStringNotContainsString('images/industries/', str_replace('images/industries/agriculture-businesses-png.webp', '', $section[0]));
        $this->assertStringNotContainsString('<ul class="grid grid-cols-1 border-t', $section[0]);
    }

    public function test_hero_is_navy_with_teal_button_trust_row_and_team_photo(): void
    {
        $html = $this->home();

        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $hero = $hero[0];

        $this->assertStringContainsString('<h1 class="type-h1 text-white">', $hero);
        $this->assertStringContainsString('type-lead text-white/85', $hero);
        $this->assertStringContainsString('bg-brand-teal px-6 text-base font-semibold text-brand-navy', $hero);
        $this->assertMatchesRegularExpression('/text-white underline underline-offset-4[^"]*">See how we work</', $hero);

        // The trust row lives in the hero now; the separate strip is gone.
        $this->assertStringContainsString('hero-trust', $hero);
        $this->assertStringContainsString('text-white/80', $hero);
        $this->assertSame(3, substr_count($hero, 'class="trust-item flex items-center gap-2">'));
        $this->assertSame(3, substr_count($html, 'class="trust-item flex items-center gap-2">'));
        $this->assertStringNotContainsString('<div class="border-y border-rule bg-white">', $html);

        // Photo right, sheet over it, white caption.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/home\/team\.webp"[^>]*class="hero-photo h-\[260px\] w-full object-cover object-\[center_25%\] lg:ml-12 lg:h-\[440px\]/', $hero);

        // Below lg: full-width button, trust items wrapping inline, sheet over the photo's bottom edge, unrotated.
        $this->assertStringContainsString('h-12 w-full items-center justify-center', $hero);
        $this->assertStringContainsString('lg:w-auto', $hero);
        $this->assertStringContainsString('hero-trust mt-10 flex flex-wrap', $hero);
        $this->assertStringNotContainsString('flex-col', $hero);
        $this->assertMatchesRegularExpression('/report-sheet relative mx-4 -mt-16 [^"]*lg:-rotate-\[1\.5deg\]/', $hero);
        $this->assertDoesNotMatchRegularExpression('/report-sheet[^"]* -rotate-/', $hero);
        $this->assertStringContainsString('lg:-rotate-[1.5deg]', $hero);
        $this->assertStringContainsString('<figcaption class="mt-4 text-xs text-white/70">Sample figures for illustration only.</figcaption>', $hero);
    }

    public function test_photo_band_is_gone_and_the_team_photo_is_only_in_the_hero(): void
    {
        $html = $this->home();

        $this->assertStringNotContainsString('photo-band', $html);
        $this->assertStringNotContainsString('[To confirm: photo of your team or office]', $html);
        $this->assertSame(1, substr_count($html, 'images/home/team.webp'));

        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $this->assertStringContainsString('images/home/team.webp', $hero[0]);
    }

    public function test_header_is_solid_white_with_a_rule_and_hides_the_tagline_below_sm(): void
    {
        $html = $this->home();

        preg_match('/<header.*?<\/header>/s', $html, $header);
        $this->assertStringContainsString('class="sticky top-0 z-40 border-b border-rule bg-white"', $header[0]);
        $this->assertStringNotContainsString('backdrop-blur', $header[0]);
        $this->assertStringContainsString('<span class="mt-1 text-xs text-slate-600 hidden sm:block">Cloud bookkeeping and AI-aided analytics</span>', $header[0]);

        // The footer keeps its tagline at every width.
        preg_match('/<footer.*?<\/footer>/s', $html, $footer);
        $this->assertStringContainsString('<span class="mt-1 text-xs text-slate-600">Cloud bookkeeping and AI-aided analytics</span>', $footer[0]);
    }

    public function test_problem_section_uses_the_editorial_grid_with_dashed_ruled_rows(): void
    {
        $html = $this->home();

        preg_match('/<section id="problem".*?<\/section>/s', $html, $section);
        $section = $section[0];

        $this->assertStringContainsString('lg:grid-cols-12', $section);
        $this->assertMatchesRegularExpression('/<div class="lg:col-span-4">\s*<h2 class="type-h2 lg:sticky lg:top-28">Does this sound like your business\?<\/h2>/', $section);
        $this->assertStringContainsString('<div class="lg:col-span-8">', $section);
        $this->assertStringContainsString('divide-y divide-rule border-y border-rule', $section);
        $this->assertSame(4, substr_count($section, 'class="problem-row'));
        $this->assertSame(4, substr_count($section, 'bg-brand-teal" aria-hidden="true"></span>'));
        $this->assertStringContainsString('<p class="mt-8 type-lead text-brand-navy">', $section);
    }

    public function test_home_header_and_footer_use_24px_side_padding_on_mobile(): void
    {
        $html = $this->home();

        $this->assertStringNotContainsString('px-4 sm:px-6', $html);
        preg_match_all('/<(?:section|header|footer)[^>]*>\s*<div class="mx-auto [^"]*"/', $html, $containers);
        $this->assertGreaterThanOrEqual(10, count($containers[0]));
        foreach ($containers[0] as $container) {
            $this->assertMatchesRegularExpression('/ px-6 [^"]*lg:px-8/', $container);
        }
    }

    public function test_how_we_work_titles_wrap_only_between_words(): void
    {
        $html = $this->home();

        preg_match('/<section id="process".*?<\/section>/s', $html, $section);
        $this->assertSame(5, substr_count($section[0], '<h3 class="type-h3 hyphens-none text-white">'));
        $this->assertStringContainsString('Advisory <span class="whitespace-nowrap">check-ins</span>', $section[0]);
    }

    public function test_what_we_do_has_a_heading_and_lead_row_then_a_ruled_two_by_two_grid(): void
    {
        $html = $this->home();

        preg_match('/<section id="services".*?<\/section>/s', $html, $section);
        $section = $section[0];

        // Heading left, lead right, one row from lg, bottom-aligned; no editorial grid or sticky heading here.
        $this->assertMatchesRegularExpression('/<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-8">\s*<h2 class="type-h2">What we do<\/h2>\s*<p class="max-w-xl type-lead text-slate-600">Four services, built around Xero and other cloud accounting platforms\. Use one, or combine them\.<\/p>/', $section);
        $this->assertStringNotContainsString('lg:grid-cols-12', $section);
        $this->assertStringNotContainsString('lg:sticky', $section);

        // One column below lg, 2 x 2 from lg.
        $this->assertStringContainsString('<ul class="service-grid grid grid-cols-1 lg:grid-cols-2">', $section);
        preg_match_all('/<li class="(service-block [^"]*)"/', $section, $blocks);
        $this->assertCount(4, $blocks[1]);
        $classes = array_map(fn ($class) => explode(' ', $class), $blocks[1]);

        // Rules only between blocks. Below lg: a top rule on every block but the first.
        // From lg: a right rule on the left column, a top rule on the second row only.
        foreach ($classes as $i => $class) {
            $this->assertContains('border-rule', $class);
            $this->assertContains('p-8', $class);
            $this->assertContains('hover:bg-page', $class);
            $this->assertSame($i > 0, in_array('border-t', $class, true), "block $i top rule");
            $this->assertSame($i === 1, in_array('lg:border-t-0', $class, true), "block $i top rule from lg");
            $this->assertSame($i % 2 === 0, in_array('lg:border-r', $class, true), "block $i column rule");
        }

        // Icon in a 48px rounded square, teal at 12%, icon in deep teal; then H3, description, link.
        $this->assertSame(4, substr_count($section, '<span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-teal/12" aria-hidden="true">'));
        $this->assertSame(4, substr_count($section, 'class="h-6 w-6 text-brand-teal-deep"'));
        $this->assertSame(4, substr_count($section, '<h3 class="mt-5 type-h3">'));
        $this->assertSame(4, substr_count($section, '<p class="mt-3 text-base text-slate-600">'));
        $this->assertStringContainsString('Read about cloud bookkeeping', $section);

        // No card boxes, no shadows.
        $this->assertStringNotContainsString('shadow', $section);
        $this->assertStringNotContainsString('rounded-lg border', $section);
    }

    public function test_services_page_uses_the_grid_and_industry_pages_keep_the_rows(): void
    {
        $this->seed(DatabaseSeeder::class);

        $services = $this->get('/services')->assertOk()->getContent();
        $this->assertStringContainsString('service-grid', $services);
        $this->assertSame(4, substr_count($services, '<h2 class="mt-5 type-h3">'));
        $this->assertStringNotContainsString('class="service-row ', $services);

        $sector = CorporateProfile::defaultSectors()[0]['slug'];
        $industry = $this->get('/industries/'.$sector)->assertOk()->getContent();
        $this->assertStringNotContainsString('service-grid', $industry);
        $this->assertGreaterThan(0, substr_count($industry, 'class="service-row group grid grid-cols-1 gap-3 px-4 py-6'));
        $this->assertStringContainsString('md:col-span-5 xl:col-span-6 xl:text-[22px]', $industry);
        $this->assertStringContainsString('mt-1 h-6 w-6 shrink-0 text-brand-teal', $industry);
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
        $this->assertStringContainsString('service-grid', $section[0]);
        $this->assertStringNotContainsString('class="service-row ', $section[0]);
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
