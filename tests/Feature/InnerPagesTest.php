<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Models\Post;
use App\Support\IndustryPhoto;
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

            $this->assertStringContainsString('page-header bg-brand-tint py-12 sm:py-16', $header, $url);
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

    public function test_about_sections_alternate_with_one_primary_band(): void
    {
        $html = $this->html('/about');

        $this->assertSame([
            'page-header:bg-brand-tint',
            'why-we-started:bg-white',
            'mission:bg-brand-primary',
            'values:bg-white',
            'steps-strip:bg-page',
            'closing-cta:bg-white',
        ], $this->sectionOrder($html));
        $this->assertSame(1, substr_count($html, 'bg-brand-primary py-14'), 'one primary band');
    }

    public function test_about_why_we_started_uses_the_editorial_grid(): void
    {
        preg_match('/<section id="why-we-started".*?<\/section>/s', $this->html('/about'), $match);
        $section = $match[0];

        $this->assertStringContainsString('lg:grid-cols-12', $section);
        $this->assertMatchesRegularExpression('/<div class="lg:col-span-4">\s*<h2 class="type-h2 lg:sticky lg:top-28">Why we started<\/h2>/', $section);
        $this->assertStringContainsString('<div class="lg:col-span-8">', $section);
    }

    public function test_about_mission_and_vision_are_two_statements_on_primary(): void
    {
        preg_match('/<section id="mission".*?<\/section>/s', $this->html('/about'), $band);

        $this->assertSame(2, substr_count($band[0], '<h2 class="text-sm font-semibold text-brand-tint-strong">'));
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
        $this->assertSame(3, substr_count($values[0], 'flex h-12 w-12 items-center justify-center rounded-lg bg-brand-tint-strong'));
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
        $this->assertSame(5, substr_count($strip, 'font-heading text-4xl leading-none font-semibold text-brand-primary'));
        foreach (CorporateProfile::howWeWork() as $step) {
            $this->assertStringContainsString($step['title'], $strip);
        }
    }

    // 3. Services index

    public function test_services_index_is_header_grid_step_strip_and_closing_cta(): void
    {
        $html = $this->html('/services');

        $this->assertSame(['page-header:bg-brand-tint', 'services:bg-white', 'steps-strip:bg-page', 'closing-cta:bg-white'], $this->sectionOrder($html));
        $this->assertStringNotContainsString('page-header-photo', $html);

        preg_match('/<section id="services".*?<\/section>/s', $html, $grid);
        $this->assertStringContainsString('service-grid grid grid-cols-1 lg:grid-cols-2', $grid[0]);
        $this->assertSame(4, substr_count($grid[0], 'flex h-12 w-12 items-center justify-center rounded-lg bg-brand-tint-strong'));
        // On white the hover is page-white, not white.
        $this->assertSame(4, substr_count($grid[0], 'hover:bg-page'));
        $this->assertStringNotContainsString('hover:bg-white', $grid[0]);

        $strip = $this->section($html, 'steps-strip');
        $this->assertStringContainsString('href="'.route('process').'"', $strip);
        $this->assertSame(5, substr_count($strip, '<li class="flex items-baseline gap-4'));
    }

    // 4. Service page template

    public function test_every_service_header_has_icon_square_intro_and_booking_button(): void
    {
        foreach (CorporateProfile::services() as $service) {
            $url = '/services/'.$service['slug'];
            $header = $this->section($this->html($url), 'page-header');

            $this->assertMatchesRegularExpression('/<div class="mt-8">\s*<span class="flex h-12 w-12 items-center justify-center rounded-lg bg-brand-tint-strong" aria-hidden="true">\s*<svg[^>]*class="h-6 w-6 text-brand-accent"/s', $header, $url);
            $this->assertMatchesRegularExpression('/<\/span>\s*<\/div>\s*<h1 class="type-page-h1 text-brand-primary mt-5">/', $header, "{$url} icon above the H1");
            $this->assertStringContainsString(e($service['tagline']), $header, $url);
            $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('book-assessment'), '/').'" data-quick-booking class="inline-flex h-12 items-center rounded-lg bg-brand-primary[^"]*">\s*Book a free assessment\s*<\/a>/', $header, $url);

            if ($service['image']) {
                $this->assertStringContainsString('page-header-photo', $header, "{$url} photo");
                $this->assertStringContainsString(ltrim($service['image'], '/'), $header, $url);
            } else {
                $this->assertStringNotContainsString('page-header-photo', $header, "{$url} has no photo");
            }
        }
    }

    public function test_service_whats_included_is_a_two_column_checklist_with_accent_checks(): void
    {
        $service = CorporateProfile::services()[0];
        preg_match('/<section id="included".*?<\/section>/s', $this->html('/services/'.$service['slug']), $included);

        $this->assertStringContainsString(">What's included</h2>", $included[0]);
        $this->assertStringContainsString('grid grid-cols-1 gap-x-10 border-t border-rule sm:grid-cols-2', $included[0]);
        $this->assertSame(count($service['deliverables']), substr_count($included[0], 'class="mt-0.5 h-5 w-5 shrink-0 text-brand-accent"'));
    }

    public function test_what_you_get_appears_on_cloud_bookkeeping_only(): void
    {
        foreach (CorporateProfile::services() as $service) {
            $html = $this->html('/services/'.$service['slug']);
            if ($service['outcomes'] ?? []) {
                preg_match('/<section id="outcomes".*?<\/section>/s', $html, $outcomes);
                $this->assertStringContainsString('>What you get</h2>', $outcomes[0]);
                $this->assertStringContainsString('divide-y divide-rule border-y border-rule', $outcomes[0]);
            } else {
                $this->assertStringNotContainsString('id="outcomes"', $html, $service['slug']);
            }
        }
        $this->assertStringContainsString('id="outcomes"', $this->html('/services/cloud-bookkeeping-png'));
    }

    public function test_service_questions_are_a_native_details_accordion_with_plus_and_minus(): void
    {
        $service = CorporateProfile::findServiceBySlug('ai-financial-analytics');
        $html = $this->html('/services/ai-financial-analytics');
        preg_match('/<section id="questions".*?<\/section>/s', $html, $faq);

        $count = count($service['faqs']);
        $this->assertGreaterThan(0, $count);
        $this->assertSame($count, substr_count($faq[0], '<details class="group border-b border-rule">'));
        $this->assertSame($count, substr_count($faq[0], '<summary class="flex cursor-pointer list-none'));
        $this->assertSame($count, substr_count($faq[0], 'focus-visible:outline-2'), 'visible keyboard focus');
        $this->assertSame($count, substr_count($faq[0], '[&amp;::-webkit-details-marker]:hidden') + substr_count($faq[0], '[&::-webkit-details-marker]:hidden'));
        $this->assertSame($count, substr_count($faq[0], 'h-4 w-4 group-open:hidden'), 'plus when closed');
        $this->assertSame($count, substr_count($faq[0], 'hidden h-4 w-4 group-open:block'), 'minus when open');
        $this->assertStringNotContainsString('<details open', $faq[0]);
        foreach ($service['faqs'] as $item) {
            $this->assertStringContainsString(e($item['q']), $faq[0]);
            $this->assertStringContainsString(e($item['a']), $faq[0]);
        }
        // The FAQ schema is unchanged.
        $this->assertStringContainsString('"@type": "FAQPage"', $html);
    }

    public function test_service_related_links_are_two_ruled_rows_with_the_linked_pages_icon(): void
    {
        foreach (CorporateProfile::services() as $service) {
            preg_match('/<section id="related".*?<\/section>/s', $this->html('/services/'.$service['slug']), $related);
            $this->assertNotEmpty($related, $service['slug']);
            $this->assertStringContainsString('divide-y divide-rule border-y border-rule', $related[0]);
            $this->assertSame(2, substr_count($related[0], 'flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-tint-strong'));
            foreach ($service['related'] as $link) {
                $this->assertStringContainsString('href="'.url($link['path']).'"', $related[0]);
            }
        }

        // Cloud bookkeeping links to the analytics service (bar chart) and retail (store).
        preg_match('/<section id="related".*?<\/section>/s', $this->html('/services/cloud-bookkeeping-png'), $related);
        $this->assertStringContainsString('<path d="M3 3v18h18"/>', $related[0]);
        $this->assertStringContainsString('<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34', $related[0]);
    }

    public function test_service_sections_alternate_white_and_page_white(): void
    {
        $this->assertSame(
            ['page-header:bg-brand-tint', 'included:bg-white', 'outcomes:bg-page', 'questions:bg-white', 'related:bg-page', 'closing-cta:bg-white'],
            $this->sectionOrder($this->html('/services/cloud-bookkeeping-png'))
        );
        $this->assertSame(
            ['page-header:bg-brand-tint', 'included:bg-white', 'questions:bg-page', 'related:bg-white', 'closing-cta:bg-page'],
            $this->sectionOrder($this->html('/services/ai-financial-analytics'))
        );
    }

    // 5. Industries index

    public function test_industries_index_shows_photo_tiles_with_their_focus_line(): void
    {
        $html = $this->html('/industries');

        $this->assertSame(['page-header:bg-brand-tint', 'industries:bg-white', 'starting-out:bg-page', 'closing-cta:bg-white'], $this->sectionOrder($html));
        $this->assertStringNotContainsString('page-header-photo', $html);
        $this->assertStringNotContainsString('<table', $html);

        // Intro, worded as in INDUSTRIES.md.
        $this->assertStringContainsString('Every industry has its own bookkeeping problems. Here is what we focus on for each. Our AI-aided tools handle the routine data work, and our experienced team reviews every set of books, so you get accurate records and clear advice you can act on.', $this->section($html, 'page-header'));

        // Eight photo tiles, each with its focus line; no booking tile in the grid.
        preg_match('/<section id="industries".*?<\/section>/s', $html, $section);
        $sectors = CorporateProfile::sectors();
        $this->assertCount(8, $sectors);
        $this->assertSame(8, substr_count($section[0], 'industry-tile group relative flex h-[180px]'));
        $this->assertStringNotContainsString('industry-cta', $section[0]);
        foreach ($sectors as $sector) {
            $this->assertMatchesRegularExpression(
                '/<a\s+href="'.preg_quote(route('sectors.show', $sector['slug']), '/').'".*?<\/a>\s*<p class="industry-focus mt-3 text-sm text-slate-600">'.preg_quote(e($sector['focusLine']), '/').'<\/p>/s',
                $section[0],
                $sector['slug']
            );
        }
        // The home page tiles carry no focus line.
        $this->assertStringNotContainsString('industry-focus', $this->html('/'));

        // The start-ups block, then the closing block with its button.
        preg_match('/<section id="starting-out".*?<\/section>/s', $html, $starting);
        $this->assertStringContainsString('<h2 class="max-w-3xl type-h2">Starting a business or moving off manual books?</h2>', $starting[0]);
        $this->assertStringContainsString('Whatever your industry, we can help you set up properly from the start: registering your records, choosing the right accounting system, and moving from paper or spreadsheets to clean digital books.', $starting[0]);

        $closing = $this->section($html, 'closing-cta');
        $this->assertStringContainsString('<h2 class="type-h2">Not sure where you fit?</h2>', $closing);
        $this->assertStringContainsString('Book a free assessment and we will tell you what your business needs.', $closing);
        $this->assertMatchesRegularExpression('/data-quick-booking class="[^"]*bg-brand-primary[^"]*">\s*Book a free assessment\s*<\/a>/', $closing);
    }

    // 6. Industry page template

    public function test_every_industry_page_has_header_description_checklist_outcome_and_other_industries(): void
    {
        $sectors = CorporateProfile::sectors();

        foreach ($sectors as $sector) {
            $url = '/industries/'.$sector['slug'];
            $html = $this->html($url);

            $this->assertSame(['page-header:bg-brand-tint', 'overview:bg-white', 'other-industries:bg-page', 'closing-cta:bg-white'], $this->sectionOrder($html), $url);

            // Header: "Bookkeeping for <name>" (lower-case first letter, except NGOs), the focus line as the lead, the photo.
            $header = $this->section($html, 'page-header');
            $this->assertStringContainsString('>Bookkeeping for '.e(CorporateProfile::inSentence($sector['name'])).'</h1>', $header, $url);
            $this->assertStringContainsString(e($sector['focusLine']), $header, $url);

            // Header photo: the same photo the tile uses, else the industry photo.
            $photo = IndustryPhoto::header($sector);
            $this->assertNotNull($photo, $url);
            $this->assertStringContainsString('page-header-photo', $header, $url);
            $this->assertStringContainsString($photo['src'], $header, $url);
            if ($tile = IndustryPhoto::tile($sector)) {
                $this->assertSame($tile['src'], $photo['src'], "{$url} header and tile agree");
            }

            // Description, "How we help" checklist with accent checks, the outcome on the tint.
            preg_match('/<section id="overview".*?<\/section>/s', $html, $overview);
            $this->assertStringContainsString('<p class="industry-description type-lead text-slate-700 lg:col-span-8">'.e($sector['description']).'</p>', $overview[0], $url);
            $this->assertStringContainsString('<h2 class="type-h2 mt-6 lg:col-span-4 lg:col-start-1">How we help</h2>', $overview[0], $url);
            $this->assertSame(count($sector['howWeHelp']), substr_count($overview[0], 'class="mt-0.5 h-5 w-5 shrink-0 text-brand-accent"'), $url);
            foreach ($sector['howWeHelp'] as $item) {
                $this->assertStringContainsString('<span>'.e($item).'</span>', $overview[0], $url);
            }
            $this->assertStringContainsString('<p class="industry-outcome rounded-xl bg-brand-tint px-6 py-5 text-lg text-ink lg:col-span-8 lg:col-start-5"><strong class="font-semibold">Outcome:</strong> '.e($sector['outcome']).'</p>', $overview[0], $url);

            // The old sections are gone.
            $this->assertStringNotContainsString('Common problems we fix', $html, $url);
            $this->assertStringNotContainsString('matched-services', $html, $url);

            preg_match('/<section id="other-industries".*?<\/section>/s', $html, $others);
            $this->assertStringContainsString('<h2 class="type-h2">Industries we work with</h2>', $others[0]);
            $this->assertStringContainsString('industry-tiles-small sm:grid-cols-3 lg:grid-cols-4', $others[0]);
            $this->assertSame(count($sectors) - 1, substr_count($others[0], 'industry-tile group relative flex aspect-[4/3]'), $url);
            $this->assertStringNotContainsString('href="'.route('sectors.show', $sector['slug']).'"', $others[0], "{$url} does not list itself");
            $this->assertStringNotContainsString('industry-cta', $others[0]);
        }
    }

    // 7. How we work

    public function test_how_we_work_is_a_vertical_timeline_with_no_table(): void
    {
        $html = $this->html('/how-we-work');

        $this->assertSame(['page-header:bg-brand-tint', 'steps:bg-white', 'closing-cta:bg-page'], $this->sectionOrder($html));
        $this->assertStringNotContainsString('page-header-photo', $html);
        $this->assertStringNotContainsString('<table', $html);
        $this->assertStringNotContainsString('overflow-x-auto', $html);
        $this->assertStringNotContainsString('min-w-[', $html);

        preg_match('/<section id="steps".*?<\/section>/s', $html, $steps);
        $howWeWork = CorporateProfile::howWeWork();
        $this->assertSame(count($howWeWork), substr_count($steps[0], 'font-heading text-5xl leading-none font-semibold text-brand-primary sm:text-6xl'));
        $this->assertSame(count($howWeWork) - 1, substr_count($steps[0], 'w-px bg-rule'), 'a rule joins each number to the next');

        // What we do and what we need from you: stacked on mobile, side by side from md.
        $this->assertSame(count($howWeWork), substr_count($steps[0], '<dl class="mt-5 grid grid-cols-1 gap-5 border-t border-rule pt-5 md:grid-cols-2 md:gap-10">'));
        foreach ($howWeWork as $index => $step) {
            $this->assertMatchesRegularExpression(
                '/>'.($index + 1).'<\/span>\s*<div[^>]*>\s*<h2 class="type-h3">'.preg_quote(e($step['title']), '/').'<\/h2>.*?What we do<\/dt>\s*<dd[^>]*>'.preg_quote(e($step['what']), '/').'<\/dd>.*?What we need from you<\/dt>\s*<dd[^>]*>'.preg_quote(e($step['needs']), '/').'<\/dd>/s',
                $steps[0],
                $step['title']
            );
        }

        // The HowTo schema is unchanged.
        $this->assertStringContainsString('"@type": "HowTo"', $html);
        $this->assertSame(count($howWeWork), substr_count($html, '"@type": "HowToStep"'));
    }

    // 8. Insights

    public function test_insights_index_features_the_newest_article_then_preview_cards(): void
    {
        $posts = Post::published()->get();
        $this->assertGreaterThanOrEqual(2, $posts->count());

        $html = $this->html('/insights');
        preg_match('/<section id="articles".*?<\/section>/s', $html, $section);

        preg_match('/<article class="insight-featured[^"]*">.*?<\/article>/s', $section[0], $featured);
        $this->assertNotEmpty($featured);
        $this->assertStringContainsString('lg:grid-cols-12', $featured[0]);
        $this->assertMatchesRegularExpression('/<h2 class="mt-4 type-h2">\s*<a href="'.preg_quote(route('insights.show', $posts[0]->slug), '/').'"/', $featured[0]);
        $this->assertStringContainsString(e($posts[0]->excerpt), $featured[0]);

        // The rest as preview cards, newest excluded.
        $this->assertSame($posts->count() - 1, substr_count($section[0], '<article class="flex flex-col rounded-lg border border-rule bg-white p-6">'));
        $this->assertSame(1, substr_count($section[0], route('insights.show', $posts[0]->slug).'"'));
        foreach ($posts->slice(1) as $post) {
            $this->assertStringContainsString('href="'.route('insights.show', $post->slug).'"', $section[0]);
        }
    }

    public function test_article_has_meta_under_the_h1_and_a_68ch_reading_column(): void
    {
        $post = Post::published()->first();
        $html = $this->html('/insights/'.$post->slug);
        $header = $this->section($html, 'page-header');

        $this->assertMatchesRegularExpression('/<h1 class="type-page-h1 text-brand-primary mt-6">[^<]+<\/h1>\s*<p class="article-meta mt-4 text-sm text-slate-600">\s*'.preg_quote(e($post->category), '/').' &middot;\s*<time datetime="'.$post->published_at->toDateString().'">'.$post->published_at->format('j M Y').'<\/time>\s*&middot; '.$post->read_minutes.' min read/', $header);
        $this->assertStringContainsString('<div class="article-body max-w-[68ch] text-lg text-ink">', $html);

        preg_match('/<section id="more-insights".*?<\/section>/s', $html, $more);
        $this->assertStringContainsString('<h2 class="type-h2">More insights</h2>', $more[0]);
        $this->assertGreaterThan(0, substr_count($more[0], '<article class="flex flex-col rounded-lg border border-rule bg-white p-6">'));
        $this->assertStringNotContainsString('href="'.route('insights.show', $post->slug).'"', $more[0]);

        // Article schema unchanged.
        $this->assertStringContainsString('"@type": "Article"', $html);
    }

    public function test_article_body_renders_headings_lists_and_links_and_escapes_html(): void
    {
        Post::create([
            'slug' => 'markdown-check',
            'title' => 'Markdown check',
            'category' => 'Xero',
            'excerpt' => 'Excerpt.',
            'seo_title' => 'Markdown check',
            'seo_description' => 'Excerpt.',
            'body' => "First paragraph.\n\n## A heading\n\n- One\n- Two\n\n1. First\n2. Second\n\nSee [our services](/services).\n\n<script>alert(1)</script>\n\n[bad](javascript:alert(1))",
            'read_minutes' => 2,
            'is_published' => true,
            'published_at' => now()->subYear(),
        ]);

        $html = $this->html('/insights/markdown-check');
        preg_match('/<div class="article-body[^"]*">(.*?)<\/div>/s', $html, $body);

        $this->assertStringContainsString('<p>First paragraph.</p>', $body[1]);
        $this->assertStringContainsString('<h2>A heading</h2>', $body[1]);
        $this->assertStringContainsString('<ul>', $body[1]);
        $this->assertStringContainsString('<li>One</li>', $body[1]);
        $this->assertStringContainsString('<ol>', $body[1]);
        $this->assertStringContainsString('<a href="/services">our services</a>', $body[1]);
        $this->assertStringNotContainsString('<script>', $body[1]);
        $this->assertStringContainsString('&lt;script&gt;', $body[1]);
        $this->assertStringNotContainsString('javascript:', $body[1]);

        $css = file_get_contents(resource_path('css/app.css'));
        foreach (['.article-body :where(h2)', '.article-body :where(ul, ol)', '.article-body :where(a)'] as $selector) {
            $this->assertStringContainsString($selector, $css);
        }
    }

    public function test_seeded_articles_render_their_paragraphs_as_before(): void
    {
        foreach (Post::published()->get() as $post) {
            $html = $this->html('/insights/'.$post->slug);
            foreach (preg_split("/\n\n/", trim(str_replace("\r", '', $post->body))) as $paragraph) {
                $this->assertStringContainsString('<p>'.e($paragraph, false).'</p>', $html, $post->slug);
            }
        }
    }

    // 9. Contact

    public function test_contact_has_details_with_icon_squares_left_and_the_form_card_right(): void
    {
        $html = $this->html('/contact');
        $this->assertSame(['page-header:bg-brand-tint', 'contact-details:bg-white'], $this->sectionOrder($html));
        $this->assertStringNotContainsString('page-header-photo', $html);

        preg_match('/<section id="contact-details".*?<\/section>/s', $html, $section);
        $this->assertStringContainsString('lg:grid-cols-12', $section[0]);

        // Details come first in the source, so they stack above the form on mobile.
        $details = strpos($section[0], '<div class="lg:col-span-5">');
        $form = strpos($section[0], '<div class="lg:col-span-7">');
        $this->assertNotFalse($details);
        $this->assertGreaterThan($details, $form);
        $this->assertStringContainsString('wire:submit="submit"', substr($section[0], $form));
        $this->assertStringContainsString('rounded-2xl border border-rule bg-white p-6 sm:p-8', substr($section[0], $form), 'form in a card');

        $this->assertSame(4, substr_count($section[0], 'flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-brand-tint-strong'));
        foreach (['Phone', 'WhatsApp', 'Email', 'Postal address'] as $label) {
            $this->assertStringContainsString('<dt class="text-sm text-slate-600">'.$label.'</dt>', $section[0]);
        }
        $this->assertStringContainsString('href="'.CorporateProfile::PHONE_URI.'"', $section[0]);
        $this->assertStringContainsString('href="https://wa.me/67575388212"', $section[0]);
        $this->assertStringContainsString('href="mailto:daskapitalltd@gmail.com"', $section[0]);
        $this->assertStringContainsString(e(CorporateProfile::ADDRESS), $section[0]);
    }

    // 10. Book an assessment

    public function test_book_page_puts_intro_and_note_left_and_the_form_card_right(): void
    {
        $html = $this->html('/book-assessment');
        $header = $this->section($html, 'page-header');

        $this->assertSame(['page-header:bg-brand-tint'], $this->sectionOrder($html));
        $this->assertStringContainsString('grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12', $header);

        $left = strpos($header, '<div class="lg:col-span-7">');
        $right = strpos($header, '<div class="lg:col-span-5">');
        $this->assertNotFalse($left);
        $this->assertGreaterThan($left, $right);

        $leftColumn = substr($header, $left, $right - $left);
        $this->assertStringContainsString('Book a free bookkeeping assessment</h1>', $leftColumn);
        $this->assertStringContainsString('with no obligation.', $leftColumn);
        $this->assertStringContainsString("We'll contact you as soon as possible to arrange a time.", $leftColumn);

        $rightColumn = substr($header, $right);
        $this->assertStringContainsString('wire:submit="submit"', $rightColumn);
        $this->assertStringContainsString('rounded-2xl border border-rule bg-white p-6 sm:p-8', $rightColumn);

        // The note appears once, beside the form, not inside it.
        $this->assertSame(1, substr_count($html, 'to arrange a time.'));
    }

    // 11. Thank you, 404 and privacy policy

    public function test_thank_you_is_centred_with_a_check_square_and_button_links(): void
    {
        foreach ([null, 'book-assessment', 'quick-booking'] as $source) {
            $html = ($source ? $this->withSession(['enquiry_source' => $source]) : $this)->get('/thank-you')->assertOk()->getContent();
            preg_match('/<section class="status-page.*?<\/section>/s', $html, $section);

            $this->assertStringContainsString('mx-auto max-w-2xl px-6 text-center', $section[0]);
            $this->assertStringContainsString('mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-brand-tint-strong', $section[0]);
            $this->assertStringContainsString('<path d="M20 6 9 17l-5-5"/>', $section[0], 'check icon');
            $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('home'), '/').'" class="inline-flex h-12 items-center rounded-lg bg-brand-primary[^"]*">Back to home<\/a>/', $section[0]);
            $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('insights.index'), '/').'" class="inline-flex h-12 items-center rounded-lg border border-rule[^"]*">Read our latest insights<\/a>/', $section[0]);
        }
    }

    public function test_404_is_centred_with_a_search_square_and_button_links(): void
    {
        $html = $this->get('/no-such-page')->assertNotFound()->getContent();
        preg_match('/<section class="status-page.*?<\/section>/s', $html, $section);

        $this->assertStringContainsString('text-center', $section[0]);
        $this->assertStringContainsString('<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>', $section[0], 'search icon');
        $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('book-assessment'), '/').'" data-quick-booking class="inline-flex h-12[^"]*bg-brand-primary[^"]*">Book a free assessment<\/a>/', $section[0]);
        foreach ([['home', 'Home'], ['services.index', 'Services'], ['contact', 'Contact']] as [$route, $label]) {
            $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route($route), '/').'" class="inline-flex h-12 items-center rounded-lg border border-rule[^"]*">'.$label.'<\/a>/', $section[0], $label);
        }
    }

    public function test_privacy_policy_is_a_68ch_column_of_ruled_sections(): void
    {
        $html = $this->html('/privacy-policy');

        $this->assertStringContainsString('<div class="privacy-body max-w-[68ch] border-t border-rule text-base text-ink">', $html);
        $this->assertSame(7, substr_count($html, '<section class="privacy-section border-b border-rule py-6">'));
        foreach (['Who we are.', 'What we collect.', 'Why we collect it.', 'Who we share it with.', 'Your choices.', 'Cookies.', 'Contact.'] as $heading) {
            $this->assertStringContainsString('<h2 class="text-lg font-semibold text-ink">'.$heading.'</h2>', $html);
        }
        $this->assertStringContainsString('Last updated: 8 December 2026', $this->section($html, 'page-header'));
    }

    // Follow-up

    public function test_industry_tile_names_never_break_at_a_hyphen(): void
    {
        foreach (['/', '/industries', '/industries/agriculture-businesses-png'] as $url) {
            $html = $this->html($url);
            $this->assertStringContainsString('NGOs and <span class="whitespace-nowrap">not-for-profits</span>', $html, $url);
            $this->assertStringContainsString('Mining and <span class="whitespace-nowrap">resource-sector</span> suppliers', $html, $url);
        }
    }

    public function test_about_header_shows_the_office_photo(): void
    {
        $this->assertFileExists(public_path('images/about/office.webp'));
        $this->assertFileDoesNotExist(public_path('images/about/office.png'));
        [$width] = getimagesize(public_path('images/about/office.webp'));
        $this->assertSame(1200, $width);

        $this->assertStringContainsString('images/about/office.webp', $this->section($this->html('/about'), 'page-header'));
    }

    public function test_unused_advisory_photo_is_deleted(): void
    {
        $this->assertFileDoesNotExist(public_path('images/about-advisory.jpg'));
        $this->assertFileDoesNotExist(public_path('images/about-advisory.webp'));
    }
}
