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

    public function test_home_sections_alternate_with_a_light_hero_one_primary_band_and_a_light_close(): void
    {
        $html = $this->home();

        preg_match_all('/<section id="([a-z-]+)" class="(bg-[a-z-]+)/', $html, $matches, PREG_SET_ORDER);
        $backgrounds = array_column($matches, 2, 1);

        $this->assertSame([
            'top' => 'bg-brand-tint',
            'problem' => 'bg-white',
            'services' => 'bg-page',
            'process' => 'bg-brand-primary',
            'industries' => 'bg-page',
            'reports' => 'bg-white',
            'why' => 'bg-page',
            'insights' => 'bg-white',
            'contact' => 'bg-brand-tint',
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

    public function test_how_we_work_is_a_timeline_with_tint_strong_numerals(): void
    {
        $html = $this->home();

        preg_match('/<section id="process".*?<\/section>/s', $html, $section);
        $this->assertStringContainsString('lg:grid-cols-5', $section[0]);
        $this->assertStringContainsString('lg:before:h-px lg:before:bg-brand-tint-strong', $section[0]);
        $this->assertSame(5, preg_match_all('/font-heading text-5xl leading-none font-semibold text-brand-tint-strong[^"]*">\d<\/span>/', $section[0]));
    }

    public function test_home_renders_eight_industry_tiles_in_a_four_by_two_grid(): void
    {
        $html = $this->home();

        preg_match_all('/<a\s+href="([^"]+)"\s+class="industry-tile /', $html, $links);
        $expected = array_map(fn ($sector) => route('sectors.show', $sector['slug']), CorporateProfile::defaultSectors());

        $this->assertCount(8, $links[1]);
        $this->assertSame($expected, $links[1]);

        foreach ($expected as $url) {
            $this->get(parse_url($url, PHP_URL_PATH))->assertOk();
        }

        // Eight industry tiles and nothing else: no booking tile.
        preg_match('/<section id="industries".*?<\/section>/s', $html, $section);
        preg_match_all('/href="[^"]*\/industries\/[a-z0-9-]+"/', $section[0], $industryLinks);
        $this->assertCount(8, $industryLinks[0]);
        $this->assertSame(8, substr_count($section[0], '<li'));
        $this->assertStringNotContainsString('industry-cta', $section[0]);
        $this->assertStringNotContainsString('Not sure where you fit?', $section[0]);
        $this->assertStringNotContainsString('book-assessment', $section[0]);

        // Two per row with 180px tiles below 640px, four per row from lg (4 x 2).
        $this->assertStringContainsString('<ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">', $section[0]);
        $this->assertSame(8, substr_count($section[0], 'industry-tile group relative flex h-[180px]'));
        $this->assertSame(8, substr_count($section[0], 'sm:h-auto sm:aspect-[4/5]'));
    }

    public function test_industry_tiles_use_a_new_photo_then_the_current_photo_then_primary(): void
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
        $this->assertCount(8, $tiles);

        // 1. A new photo in the folder takes precedence.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/industries\/agriculture-businesses-png\.webp"\s+alt="Coffee cooperative manager with a tablet among coffee plants"\s+width="\d+"\s+height="\d+"\s+loading="lazy"/', $tiles['agriculture-businesses-png']);

        // 2. Retail and professional without a new photo keep their current photo.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/sectors\/retail\.webp"\s+alt="A shop assistant taking a card payment at a point-of-sale terminal"\s+width="900"\s+height="600"\s+loading="lazy"/', $tiles['retail-trade-services-png']);
        $this->assertStringContainsString('images/sectors/professional.webp', $tiles['professional-services-png']);

        // 3. Import and export without a new photo is a solid primary tile.
        $this->assertStringNotContainsString('<img', $tiles['import-export-businesses-png']);
        $this->assertStringNotContainsString('bg-linear-to-t', $tiles['import-export-businesses-png']);
        $this->assertStringContainsString('bg-brand-primary', $tiles['import-export-businesses-png']);

        // Only those three tiles have a photo, each with one gradient; the rest are primary.
        $this->assertSame(3, substr_count($section[0], '<img'));
        $this->assertSame(3, substr_count($section[0], 'bg-linear-to-t'), 'one gradient per photo tile only');
        $this->assertStringNotContainsString('images/industries/', str_replace('images/industries/agriculture-businesses-png.webp', '', $section[0]));
        $this->assertStringNotContainsString('<ul class="grid grid-cols-1 border-t', $section[0]);
    }

    public function test_light_hero_with_primary_button_and_link_trust_row_and_port_moresby_photo(): void
    {
        $html = $this->home();

        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $hero = $hero[0];

        // Pale tint, no band styles (tint-strong on primary) in the hero.
        $this->assertStringStartsWith('<section id="top" class="bg-brand-tint ', $hero);
        $this->assertStringNotContainsString('text-white/', $hero);
        $this->assertStringNotContainsString('text-brand-tint-strong"', $hero);
        $this->assertStringContainsString('--color-brand-tint: #F0F9FF;', file_get_contents(base_path('resources/css/app.css')));

        // Text: primary H1 40px below lg (type-h1), 44px from 1024px, 56px from 1280px; slate-700 lead at 34rem.
        $this->assertStringContainsString('<h1 class="type-h1 text-brand-primary lg:text-[2.75rem] xl:text-[3.5rem]">', $hero);
        $this->assertStringContainsString('<p class="mt-6 max-w-[34rem] type-lead text-slate-700">', $hero);

        // Primary button with white text, primary underlined link.
        $this->assertStringContainsString('rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark lg:w-auto', $hero);
        $this->assertStringContainsString('h-12 w-full items-center justify-center', $hero);
        $this->assertMatchesRegularExpression('/class="text-sm font-semibold text-brand-primary underline underline-offset-4[^"]*">See how we work</', $hero);

        // Trust row in slate-700 with accent checks, directly under the buttons; no partner badge line.
        $this->assertStringContainsString('hero-trust mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-700', $hero);
        $this->assertSame(3, substr_count($hero, '<svg class="h-4 w-4 shrink-0 text-brand-accent"'));
        $this->assertSame(3, substr_count($html, 'class="trust-item flex items-center gap-2">'));
        $this->assertStringNotContainsString('basis-full', $hero);

        // Photo: 280px below lg, 520px from lg, rounded 16px, cover, centred (the crop puts the waterfront in the middle).
        // Grid: 50/50 from 1024px, 45/55 from 1280px; the photo column starts at the top.
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/home\/port-moresby-waterfront\.webp"[^>]*class="hero-photo h-\[280px\] w-full rounded-2xl object-cover object-\[25%_30%\] lg:object-\[34%_50%\] xl:object-\[51%_50%\] lg:h-\[520px\]"/', $hero);
        $this->assertStringContainsString('lg:grid-cols-2 lg:gap-x-12 xl:grid-cols-[45fr_55fr]', $hero);
        $this->assertStringContainsString('<div class="lg:self-center">', $hero);
        $this->assertStringContainsString('hero-visual relative lg:self-start', $hero);
    }

    public function test_hero_report_card_is_one_upright_card_with_status_pills(): void
    {
        $html = $this->home();

        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $hero = $hero[0];

        preg_match('/<div class="(report-card [^"]*)"/', $hero, $card);
        $classes = explode(' ', $card[1]);

        // White, 1px #DDE5EA border, rounded 12px, the one soft shadow.
        foreach (['bg-white', 'border', 'border-card-rule', 'rounded-xl', 'shadow-card'] as $class) {
            $this->assertContains($class, $classes);
        }
        $css = file_get_contents(base_path('resources/css/app.css'));
        $this->assertStringContainsString('--color-card-rule: #DDE5EA;', $css);
        $this->assertStringContainsString('--shadow-card: 0 12px 32px rgba(7, 89, 133, 0.12);', $css);

        // Below lg: over the photo's bottom edge by 40px, 16px in from each side, upright.
        foreach (['relative', 'mx-4', '-mt-10'] as $class) {
            $this->assertContains($class, $classes);
        }
        // From lg: bottom 24px below the 520px photo, hanging left by the 48px column gap only.
        foreach (['lg:absolute', 'lg:top-[calc(520px+24px)]', 'lg:-translate-y-full', 'lg:-left-12', 'lg:w-[var(--card-w)]'] as $class) {
            $this->assertContains($class, $classes);
        }
        $this->assertStringContainsString('lg:gap-x-12', $hero);
        $this->assertDoesNotMatchRegularExpression('/\brotate-/', $hero);

        // Compact: at most 340px wide from lg, 16px padding, 14px ledger, 12px column header row.
        $this->assertStringContainsString('lg:[--card-w:min(340px,85%)]', $hero);
        $this->assertStringContainsString('<table class="w-full text-left text-sm">', $hero);
        $this->assertStringContainsString('<tr class="border-b border-card-rule text-[0.75rem] text-slate-600">', $hero);
        $this->assertStringContainsString('<div class="border-b border-card-rule px-4 py-1.5">', $hero);

        // Header line, three lines (no "Fuel and transport"), summary, caption underneath.
        $this->assertStringContainsString('<span class="font-heading text-[15px] font-semibold tracking-tight text-ink">Das Kapital</span> &middot; Monthly report &middot; Sample', $hero);
        $this->assertSame(3, substr_count($hero, 'class="ledger-status"'));
        preg_match_all('/<tr class="ledger-row[^"]*">\s*<td[^>]*>([^<]+)<\/td>/', $hero, $lines);
        $this->assertSame(['Customer payment', 'Supplier invoice', 'Supplier invoice (duplicate)'], $lines[1]);
        $this->assertStringNotContainsString('Fuel and transport', $hero);

        // Below 640px: two lines (the payment and the flagged duplicate) and no Amount column.
        preg_match_all('/<tr class="(ledger-row[^"]*)">\s*<td[^>]*>([^<]+)<\/td>/', $hero, $rows, PREG_SET_ORDER);
        $mobile = array_values(array_map(fn ($row) => $row[2], array_filter($rows, fn ($row) => $row[1] === 'ledger-row')));
        $this->assertSame(['Customer payment', 'Supplier invoice (duplicate)'], $mobile);
        $this->assertSame(1, substr_count($hero, '<tr class="ledger-row hidden sm:table-row">'));
        $this->assertStringContainsString('<th scope="col" class="hidden px-2 py-1 text-right font-medium sm:table-cell">Amount</th>', $hero);
        $this->assertSame(3, substr_count($hero, '<td class="hidden px-2 py-1.5 text-right whitespace-nowrap text-ink sm:table-cell">K&nbsp;'));
        $this->assertStringContainsString('ledger-summary', $hero);
        $this->assertMatchesRegularExpression('/<\/div>\s*<figcaption class="[^"]*">Sample figures for illustration only\.<\/figcaption>\s*<\/figure>/', $hero);

        // Status pills: Matched primary on tint-strong (5.17:1), Flagged #A8361F on #FBE6E2.
        $this->assertSame(2, substr_count($hero, 'status-pill inline-flex rounded-full px-2.5 text-sm leading-5 font-semibold bg-brand-tint-strong text-brand-primary">Matched</span>'));
        $this->assertSame(1, substr_count($hero, 'status-pill inline-flex rounded-full px-2.5 text-sm leading-5 font-semibold bg-flag-bg text-flag">Flagged</span>'));
        $this->assertStringContainsString('--color-flag: #A8361F;', $css);
        $this->assertStringContainsString('--color-flag-bg: #FBE6E2;', $css);
    }

    public function test_photo_band_is_gone_and_the_port_moresby_photo_is_only_in_the_hero(): void
    {
        $html = $this->home();

        $this->assertStringNotContainsString('photo-band', $html);
        $this->assertStringNotContainsString('[To confirm: photo of your team or office]', $html);
        $this->assertSame(1, substr_count($html, 'images/home/port-moresby-waterfront.webp'));

        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $this->assertStringContainsString('images/home/port-moresby-waterfront.webp', $hero[0]);

        // Batch 15: 1200 x 600 WebP of the Port Moresby waterfront, with alt text and the crop positions.
        $this->assertSame([1200, 600, IMAGETYPE_WEBP], array_slice(getimagesize(public_path('images/home/port-moresby-waterfront.webp')), 0, 3));
        $this->assertFileDoesNotExist(public_path('images/home/team.webp'));
        $this->assertMatchesRegularExpression('/<img\s+src="[^"]+images\/home\/port-moresby-waterfront\.webp"\s+alt="Illustration of the Port Moresby waterfront, with the city centre beside Ela Beach and the harbour"\s+width="1200"\s+height="600"/', $hero[0]);
        $this->assertStringContainsString('object-cover object-[25%_30%] lg:object-[34%_50%] xl:object-[51%_50%] lg:h-[520px]"', $hero[0]);
    }

    public function test_header_is_solid_white_with_a_rule_and_an_svg_logo_without_tagline(): void
    {
        $html = $this->home();

        preg_match('/<header.*?<\/header>/s', $html, $header);
        $this->assertStringContainsString('class="sticky top-0 z-40 border-b border-rule bg-white"', $header[0]);
        $this->assertStringNotContainsString('backdrop-blur', $header[0]);
        // Inline SVG logo linking home, black, 32px tall on mobile and 40px from sm; no tagline at any size.
        $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('home'), '/').'"[^>]*>\s*<svg class="block h-8 w-auto sm:h-10" width="341.91" height="94.32" role="img" aria-label="Das Kapital Limited" xmlns="http:\/\/www.w3.org\/2000\/svg" viewBox="0 0 341.91 94.32">/', $header[0]);
        $this->assertStringNotContainsString('Cloud bookkeeping and AI-aided analytics', $header[0]);
        $this->assertStringNotContainsString('<img', $header[0]);
        $this->assertStringNotContainsString('font-heading', $header[0]);
    }

    public function test_closing_section_is_light_tint_with_a_primary_heading_and_button(): void
    {
        preg_match('/<section id="contact".*?<\/section>/s', $this->home(), $section);
        $section = $section[0];

        // Tint #F0F9FF, no white-on-band styles left (the footer below stays dark).
        $this->assertStringStartsWith('<section id="contact" class="bg-brand-tint py-16 sm:py-20">', $section);
        $this->assertStringNotContainsString('text-white"', substr($section, 0, strpos($section, 'data-quick-booking')));
        $this->assertStringNotContainsString('bg-white', $section);

        // Heading in primary (5.57:1 on tint), lead and call line in slate-700 (9.71:1).
        $this->assertStringContainsString('<h2 class="max-w-3xl type-h2 text-brand-primary">Find out where your books stand</h2>', $section);
        $this->assertStringContainsString('<p class="mt-4 type-lead text-slate-700">', $section);
        $this->assertStringContainsString('<p class="mt-5 text-base text-slate-700">', $section);

        // Primary button with white text (5.93:1), primary phone link.
        $this->assertMatchesRegularExpression('/href="[^"]*\/book-assessment" data-quick-booking class="mt-8 inline-flex h-12 items-center rounded-lg bg-brand-primary px-6 text-base font-semibold text-white transition-colors hover:bg-brand-primary-dark">\s*Book a free assessment\s*</', $section);
        $this->assertMatchesRegularExpression('/Or call <a href="tel:[^"]+" class="font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-primary-dark">/', $section);
    }

    public function test_footer_is_footer_blue_with_four_columns_and_a_bottom_bar(): void
    {
        $html = $this->home();

        preg_match('/<footer.*?<\/footer>/s', $html, $footer);
        $footer = $footer[0];

        // Footer blue directly under the light closing section, 1px white/10 top border; 64px top padding; clears the mobile bar.
        $this->assertStringContainsString('<footer class="border-t border-white/10 bg-brand-footer pb-14 text-sm lg:pb-0">', $footer);
        $this->assertStringContainsString('<div class="mx-auto max-w-7xl px-6 pt-16 lg:px-8">', $footer);
        $this->assertMatchesRegularExpression('/<section id="contact" class="bg-brand-tint [^"]*">.*?<\/section>\s*<\/main>\s*\{?\{?[^<]*<footer/s', $html);
        $this->assertStringNotContainsString('pb-14', substr($html, strpos($html, '<body'), 120));

        // One column, two on tablet, four on desktop; 48px gaps. Services and company pair up below lg.
        $this->assertStringContainsString('grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4', $footer);
        $this->assertStringContainsString('footer-nav grid grid-cols-2 gap-12 md:order-3 md:col-span-2 lg:contents', $footer);
        $this->assertStringContainsString('footer-contact md:order-2 lg:order-4', $footer);

        // Column 1: the footer SVG (white, DAS letters footer blue) at 40px linking home, no tagline, description in white/70 underneath.
        $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('home'), '/').'" class="inline-block">\s*<svg class="block h-10 w-auto" width="341.91" height="94.32" role="img" aria-label="Das Kapital Limited" [^>]*>.*?<\/svg>\s*<\/a>\s*<p class="mt-4 max-w-xs leading-relaxed text-white\/70">/s', $footer);
        $this->assertStringNotContainsString('Cloud bookkeeping and AI-aided analytics</span>', $footer);
        $this->assertStringNotContainsString('text-slate-600', $footer);
        $this->assertStringContainsString('text-white/70">Cloud bookkeeping and AI-aided analytics for businesses in Papua New Guinea.</p>', $footer);

        // Headings 14px semibold white, sentence case, in desktop order.
        preg_match_all('/<h2[^>]*class="text-sm font-semibold text-white">([^<]+)<\/h2>/', $footer, $headings);
        $this->assertSame(['Services', 'Company', 'Contact'], $headings[1]);

        // Links white/80, white with underline on hover.
        $link = 'class="text-white/80 underline-offset-4 transition-colors hover:text-white hover:underline"';
        foreach (['Cloud bookkeeping', 'AI-aided financial analytics', 'Xero setup and migration', 'Advisory and outsourced support', 'Industries', 'How we work', 'About', 'Insights', 'Contact', '+675 7538 8212'] as $label) {
            $this->assertStringContainsString($link.'>'.$label.'</a>', $footer);
        }

        // Contact: tint-strong icons, gmail only, postal address, white button with primary text.
        $this->assertSame(3, substr_count($footer, '<svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-tint-strong"'));
        $this->assertStringContainsString('href="mailto:daskapitalltd@gmail.com"', $footer);
        $this->assertStringContainsString('P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea', $footer);
        $this->assertMatchesRegularExpression('/class="mt-6 inline-flex h-12 items-center rounded-lg bg-white px-6 text-base font-semibold text-brand-primary[^"]*">\s*Book a free assessment/', $footer);

        // Bottom bar: line, copyright left, privacy right, 14px white/80 (white/60 is 3.81:1 on footer blue).
        $this->assertMatchesRegularExpression('/<div class="footer-bottom mt-16 flex [^"]*border-t border-white\/10 py-6 text-sm text-white\/80 sm:flex-row sm:items-center sm:justify-between">\s*<p>&copy; '.date('Y').' Das Kapital Limited<\/p>\s*<a href="[^"]*\/privacy-policy"[^>]*>Privacy policy<\/a>/', $footer);
        $this->assertStringNotContainsString('[To confirm', $footer);
    }

    public function test_problem_section_pairs_each_problem_with_its_fix(): void
    {
        $html = $this->home();

        preg_match('/<section id="problem".*?<\/section>/s', $html, $section);
        $section = $section[0];

        // Top row: H2 left, lead right, one row from lg, bottom-aligned; no closing line, no editorial grid.
        $this->assertMatchesRegularExpression('/<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-8">\s*<h2 class="type-h2">Does this sound like your business\?<\/h2>\s*<p class="max-w-xl type-lead text-slate-600">We fix that with books kept current on a cycle that suits you, and reports you can read\.<\/p>/', $section);
        $this->assertSame(1, substr_count($section, 'We fix that with books kept current'));
        $this->assertStringNotContainsString('lg:grid-cols-12', $section);
        $this->assertStringNotContainsString('problem-row', $section);

        // A real table, captioned, with explicit roles so the pairing survives the stacked layout below md.
        $this->assertStringContainsString('<table role="table" class="comparison mt-10 w-full table-fixed border-collapse text-left text-base max-md:block lg:mt-12">', $section);
        $this->assertStringContainsString('<caption class="sr-only">Without us and with Das Kapital</caption>', $section);

        // Header row: 14px, slate-600 and primary, 1px rule under it; visually hidden below md, still read.
        $this->assertStringContainsString('<thead role="rowgroup" class="max-md:sr-only">', $section);
        $this->assertStringContainsString('<tr role="row" class="border-b border-rule text-sm">', $section);
        $this->assertMatchesRegularExpression('/<th scope="col" role="columnheader" class="[^"]*text-slate-600">Without us<\/th>/', $section);
        $this->assertMatchesRegularExpression('/<th scope="col" role="columnheader" class="border-l border-rule [^"]*text-brand-primary">With Das Kapital<\/th>/', $section);

        // No arrows: only the check before each fix.
        $this->assertStringNotContainsString('comparison-arrow', $section);
        $this->assertSame(4, substr_count($section, '<svg '));

        // Four rows, rules between; each problem is the row header and its fix the cell, in order.
        $this->assertStringContainsString('<tbody role="rowgroup" class="divide-y divide-rule max-md:block">', $section);
        preg_match_all('/<tr role="row" class="comparison-row max-md:block max-md:py-5">\s*<th scope="row" role="rowheader" class="([^"]*)">([^<]+)<\/th>\s*<td role="cell" class="([^"]*)">(.*?)<\/td>\s*<\/tr>/s', $section, $rows, PREG_SET_ORDER);
        $this->assertCount(4, $rows);

        $pairs = array_map(fn ($row) => [html_entity_decode($row[2], ENT_QUOTES), trim(strip_tags($row[4]))], $rows);
        $this->assertSame([
            ['The books are months behind and the receipts keep piling up.', 'Books reconciled every week or month.'],
            ['You don\'t know your real cash position until the bank statement arrives.', 'Your cash position in the cloud, any time.'],
            ['GST and payroll deadlines turn into a last-minute rush.', 'GST and payroll records ready before the deadline.'],
            ['You get reports, but no one explains what they mean.', 'A plain-language summary with every report.'],
        ], $pairs);

        foreach ($rows as [, $problemClass, , $fixClass, $fix]) {
            // Problem slate-600; 20px vertical padding from md, two equal columns 16px either side of the line.
            $this->assertStringContainsString('font-normal text-slate-600', $problemClass);
            $this->assertStringContainsString('md:py-5 md:pr-4', $problemClass);
            $this->assertStringContainsString('md:py-5 md:pl-4', $fixClass);

            // A 1px rule-colour line between the columns, from md only.
            $this->assertStringContainsString('md:border-l md:border-rule', $fixClass);
            $this->assertDoesNotMatchRegularExpression('/(^| )border-l( |$)/', $fixClass);

            // Fix in ink with an accent check before it.
            $this->assertMatchesRegularExpression('/<span class="flex items-start gap-2 text-ink">\s*<svg class="mt-1 h-5 w-5 shrink-0 text-brand-accent"[^>]*aria-hidden="true"/', $fix);
        }
        $this->assertStringContainsString('<colgroup class="max-md:hidden">', $section);
        $this->assertSame(2, substr_count($section, '<col class="w-1/2">'));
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
        $this->assertMatchesRegularExpression('/<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-8">\s*<h2 class="type-h2">What we do<\/h2>\s*<p class="max-w-xl type-lead text-slate-600">Four services, built around cloud accounting platforms\. Use one, or combine them\.<\/p>/', $section);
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
            $this->assertContains('hover:bg-white', $class);
            $this->assertSame($i > 0, in_array('border-t', $class, true), "block $i top rule");
            $this->assertSame($i === 1, in_array('lg:border-t-0', $class, true), "block $i top rule from lg");
            $this->assertSame($i % 2 === 0, in_array('lg:border-r', $class, true), "block $i column rule");
        }

        // Icon in a 48px rounded square, tint-strong, icon in accent; then H3, description, link.
        $this->assertSame(4, substr_count($section, '<span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-tint-strong" aria-hidden="true">'));
        $this->assertSame(4, substr_count($section, 'class="h-6 w-6 text-brand-accent"'));
        $this->assertSame(4, substr_count($section, '<h3 class="mt-5 type-h3">'));
        $this->assertSame(4, substr_count($section, '<p class="mt-3 text-base text-slate-600">'));
        $this->assertStringContainsString('Read about cloud bookkeeping', $section);

        // No card boxes, no shadows.
        $this->assertStringNotContainsString('shadow', $section);
        $this->assertStringNotContainsString('rounded-lg border', $section);
    }

    public function test_services_page_uses_the_grid_and_industry_pages_list_no_services(): void
    {
        $this->seed(DatabaseSeeder::class);

        $services = $this->get('/services')->assertOk()->getContent();
        $this->assertStringContainsString('service-grid', $services);
        $this->assertSame(4, substr_count($services, '<h2 class="mt-5 type-h3">'));
        $this->assertStringNotContainsString('class="service-row ', $services);

        $sector = CorporateProfile::defaultSectors()[0]['slug'];
        $industry = $this->get('/industries/'.$sector)->assertOk()->getContent();
        $this->assertStringNotContainsString('service-grid', $industry);
        $this->assertStringNotContainsString('class="service-row ', $industry);
        $this->assertStringNotContainsString('matched-services', $industry);
    }

    public function test_headings_and_logo_use_schibsted_grotesk_600_and_body_stays_instrument_sans(): void
    {
        $html = $this->home();
        $css = file_get_contents(base_path('resources/css/app.css'));
        $package = json_decode(file_get_contents(base_path('package.json')), true);

        // Newsreader is gone; Schibsted Grotesk 600 is self-hosted; Instrument Sans stays for body text.
        $this->assertArrayNotHasKey('@fontsource/newsreader', $package['dependencies'] + ($package['devDependencies'] ?? []));
        $this->assertArrayHasKey('@fontsource/schibsted-grotesk', $package['dependencies']);
        $this->assertStringNotContainsStringIgnoringCase('newsreader', $css);
        $this->assertStringContainsString("@import '@fontsource/schibsted-grotesk/600.css';", $css);
        $this->assertSame(1, substr_count($css, "@import '@fontsource/schibsted-grotesk/"));
        $this->assertStringContainsString("--font-heading: 'Schibsted Grotesk',", $css);
        $this->assertStringContainsString("--font-heading--font-feature-settings: 'tnum' 0;", $css);
        $this->assertStringContainsString("--font-sans: 'Instrument Sans',", $css);
        $this->assertStringNotContainsString('font-serif', $css);

        // h1 to h3: 600, -0.025em, line-height 1.1 at every size.
        foreach (['type-h1', 'type-h2', 'type-h3'] as $utility) {
            preg_match('/@utility '.$utility.' \{.*?\n\}/s', $css, $block);
            $this->assertStringContainsString('font-family: var(--font-heading);', $block[0], $utility);
            $this->assertStringContainsString('font-weight: 600;', $block[0], $utility);
            $this->assertStringContainsString('letter-spacing: -0.025em;', $block[0], $utility);
            $this->assertSame(1, substr_count($block[0], 'line-height:'), $utility);
            $this->assertStringContainsString('line-height: 1.1;', $block[0], $utility);
            // Tabular figures would set . , : at figure width in this face.
            $this->assertStringContainsString('font-variant-numeric: normal;', $block[0], $utility);
        }

        // Preload the heading face; no Newsreader file anywhere in the page.
        $this->assertMatchesRegularExpression('/<link rel="preload" href="[^"]*schibsted-grotesk-latin-600-normal[^"]*\.woff2" as="font" type="font\/woff2" crossorigin>/', $html);
        $this->assertStringNotContainsStringIgnoringCase('newsreader', $html);
        $this->assertStringNotContainsString('font-serif', $html);

        // The hero report card header keeps "Das Kapital" as text in Schibsted Grotesk 600, not the logo image.
        preg_match('/<section id="top".*?<\/section>/s', $html, $hero);
        $this->assertStringContainsString('<span class="font-heading text-[15px] font-semibold tracking-tight text-ink">Das Kapital</span> &middot; Monthly report', $hero[0]);
        $this->assertStringNotContainsString('logo-das-kapital', $hero[0]);
    }

    public function test_reports_section_has_a_summary_card_and_a_six_bar_sample_chart(): void
    {
        $html = $this->home();

        preg_match('/<section id="reports".*?<\/section>/s', $html, $section);
        $this->assertStringContainsString('Sample summary', $section[0]);
        $this->assertStringContainsString('Cash is up K&nbsp;12,400', $section[0]);
        $this->assertSame(5, substr_count($section[0], 'fill="#0284C7"'));
        $this->assertSame(1, substr_count($section[0], 'fill="#075985"'));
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
        $this->assertMatchesRegularExpression('/trust-item[^>]*>\s*<svg class="h-4 w-4 shrink-0 text-brand-accent"/', $html);

        preg_match_all('/<a[^>]+href="[^"]*book-assessment"[^>]*class="([^"]*rounded-lg[^"]*)"|<a\s+href="[^"]*book-assessment"\s+class="([^"]*rounded-lg[^"]*)"/', $html, $buttons);
        $classes = array_filter(array_merge($buttons[1], $buttons[2]));
        $this->assertNotEmpty($classes);
        foreach ($classes as $class) {
            $this->assertStringContainsString('h-12', $class);
            $this->assertStringContainsString('text-base', $class);
        }
    }
}
