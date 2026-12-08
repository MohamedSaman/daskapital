<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
