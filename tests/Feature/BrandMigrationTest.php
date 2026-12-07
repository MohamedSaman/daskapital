<?php

namespace Tests\Feature;

use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BrandMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_stored_text_no_longer_names_das_kapital(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Rows as they were before the migration.
        DB::table('services')->where('key', 'advisory-support')->update([
            'deliverables' => json_encode(["Access to Das Kapital Limited's wider services: tax, import and export, and business advisory"]),
            'faqs' => json_encode([['q' => 'Can you help with tax?', 'a' => "Yes, through Das Kapital Limited's wider tax and advisory services."]]),
        ]);
        $post = Post::create([
            'slug' => 'old-article',
            'title' => 'Old article',
            'category' => 'Setup',
            'excerpt' => 'Excerpt',
            'body' => "At DAS KAPITAL LIMITED, our onboarding workflow is simple.\n\nDas Kapital surfaces duplicates.",
            'seo_title' => 'Old article | Kapital PNG',
            'seo_description' => 'Bookkeeping with Das Kapital Limited.',
            'read_minutes' => 3,
            'is_published' => true,
            'published_at' => now(),
        ]);

        (require database_path('migrations/2026_12_08_000001_remove_das_kapital_from_visible_text.php'))->up();

        $service = DB::table('services')->where('key', 'advisory-support')->first();
        $this->assertSame(['Access to our wider services: tax, import and export, and business advisory'], json_decode($service->deliverables, true));
        $this->assertSame('Yes, through our wider tax and advisory services.', json_decode($service->faqs, true)[0]['a']);

        $post->refresh();
        $this->assertSame("At Kapital PNG, our onboarding workflow is simple.\n\nKapital PNG surfaces duplicates.", $post->body);
        $this->assertSame('Bookkeeping with Kapital PNG.', $post->seo_description);
    }
}
