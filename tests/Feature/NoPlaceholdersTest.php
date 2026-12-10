<?php

namespace Tests\Feature;

use App\Data\CorporateProfile;
use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Open questions for the client live in COPY.md, never on the public site.
 */
class NoPlaceholdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_public_page_contains_a_to_confirm_marker(): void
    {
        $this->seed(DatabaseSeeder::class);

        $urls = [
            route('home'),
            route('about'),
            route('services.index'),
            route('sectors.index'),
            route('process'),
            route('insights.index'),
            route('contact'),
            route('book-assessment'),
            route('thank-you'),
            route('privacy-policy'),
        ];
        foreach (CorporateProfile::services() as $service) {
            $urls[] = route('services.show', $service['slug']);
        }
        foreach (CorporateProfile::sectors() as $sector) {
            $urls[] = route('sectors.show', $sector['slug']);
        }
        foreach (Post::published()->get() as $post) {
            $urls[] = route('insights.show', $post->slug);
        }

        $this->assertNotEmpty(Post::published()->get(), 'The seeder should publish at least one insight.');

        // The eight industry pages from INDUSTRIES.md are all checked; the removed Start-ups page is not one of them.
        $industryUrls = array_values(array_filter($urls, fn ($url) => str_contains($url, '/industries/')));
        $this->assertCount(8, $industryUrls);
        $this->assertContains(route('sectors.show', 'construction-contracting-png'), $industryUrls);
        $this->assertContains(route('sectors.show', 'mining-resource-suppliers-png'), $industryUrls);
        $this->assertNotContains(url('/industries/startups-moving-off-manual-books-png'), $industryUrls);

        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('[To confirm', $html, "Marker found on {$url}");
            $this->assertStringNotContainsString('to-confirm', $html, "Marker style found on {$url}");
        }

        // Both versions of the thank-you page.
        $html = $this->withSession(['enquiry_source' => 'book-assessment'])->get(route('thank-you'))->assertOk()->getContent();
        $this->assertStringNotContainsString('[To confirm', $html);
    }
}
