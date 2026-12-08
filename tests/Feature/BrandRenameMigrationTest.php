<?php

namespace Tests\Feature;

use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BrandRenameMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_stored_text_no_longer_names_kapital_png(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Rows as they were before the migration.
        DB::table('services')->where('key', 'advisory-support')->update([
            'seo_title' => 'Outsourced accounting and advisory in PNG | Kapital PNG',
            'faqs' => json_encode([['q' => 'Who are you?', 'a' => "Kapital PNG's team in Port Moresby."]]),
        ]);
        DB::table('sectors')->orderBy('id')->limit(1)->update(['seo_title' => 'Bookkeeping for agriculture in PNG | Kapital PNG']);
        DB::table('site_settings')->where('key', 'brand_name')->update(['value' => 'Kapital PNG']);
        $post = Post::create([
            'slug' => 'old-article',
            'title' => 'Old article',
            'category' => 'Setup',
            'excerpt' => 'Excerpt',
            'body' => "At Kapital PNG, our onboarding workflow is simple.\n\nKAPITAL PNG surfaces duplicates.",
            'seo_title' => 'Old article | Kapital PNG',
            'seo_description' => 'Bookkeeping with Kapital PNG.',
            'read_minutes' => 3,
            'is_published' => true,
            'published_at' => now(),
        ]);

        (require database_path('migrations/2026_12_08_000002_rename_brand_to_das_kapital_limited.php'))->up();

        $service = DB::table('services')->where('key', 'advisory-support')->first();
        $this->assertSame('Outsourced accounting and advisory in PNG | Das Kapital', $service->seo_title);
        $this->assertSame("Das Kapital Limited's team in Port Moresby.", json_decode($service->faqs, true)[0]['a']);
        $this->assertSame('Bookkeeping for agriculture in PNG | Das Kapital', DB::table('sectors')->orderBy('id')->value('seo_title'));
        $this->assertSame('Das Kapital Limited', DB::table('site_settings')->where('key', 'brand_name')->value('value'));

        $post->refresh();
        $this->assertSame("At Das Kapital Limited, our onboarding workflow is simple.\n\nDas Kapital Limited surfaces duplicates.", $post->body);
        $this->assertSame('Old article | Das Kapital', $post->seo_title);
        $this->assertSame('Bookkeeping with Das Kapital Limited.', $post->seo_description);

        foreach (['services', 'sectors', 'posts', 'site_settings'] as $table) {
            foreach (DB::table($table)->get() as $row) {
                $this->assertStringNotContainsStringIgnoringCase('kapital png', json_encode($row), "{$table} #{$row->id}");
            }
        }
    }
}
