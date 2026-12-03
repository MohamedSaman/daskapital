<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class PostPublishDateTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_a_published_post_keeps_its_original_publish_date(): void
    {
        $original = Carbon::parse('2026-11-01 09:30:00');
        $post = $this->makePost(['is_published' => true, 'published_at' => $original]);

        $this->travelTo('2026-12-03 14:00:00');

        $this->dashboard()
            ->call('editPost', $post->id)
            ->set('postTitle', 'An Updated Title')
            ->call('savePost')
            ->assertHasNoErrors();

        $post->refresh();
        $this->assertSame('An Updated Title', $post->title);
        $this->assertTrue($post->published_at->equalTo($original));
    }

    public function test_a_new_published_post_gets_the_current_date(): void
    {
        $this->travelTo('2026-12-03 14:00:00');

        $this->dashboard()
            ->call('newPost')
            ->set('postTitle', 'Brand New Article')
            ->set('postExcerpt', 'Short excerpt.')
            ->set('postBody', 'Body text.')
            ->call('savePost')
            ->assertHasNoErrors();

        $post = Post::where('slug', 'brand-new-article')->sole();
        $this->assertTrue($post->published_at->equalTo(Carbon::parse('2026-12-03 14:00:00')));
    }

    public function test_publishing_a_draft_sets_the_date_and_saving_as_draft_clears_it(): void
    {
        $post = $this->makePost(['is_published' => false, 'published_at' => null]);

        $this->travelTo('2026-12-03 14:00:00');

        $component = $this->dashboard()
            ->call('editPost', $post->id)
            ->set('postPublished', true)
            ->call('savePost')
            ->assertHasNoErrors();

        $this->assertTrue($post->refresh()->published_at->equalTo(Carbon::parse('2026-12-03 14:00:00')));

        $component->set('postPublished', false)->call('savePost')->assertHasNoErrors();

        $this->assertNull($post->refresh()->published_at);
        $this->assertFalse($post->is_published);
    }

    private function dashboard()
    {
        return Livewire::actingAs(User::factory()->create())->test(Dashboard::class);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makePost(array $attributes): Post
    {
        return Post::create(array_merge([
            'slug' => 'existing-article',
            'title' => 'Existing Article',
            'category' => 'Xero & PNG Compliance',
            'excerpt' => 'Existing excerpt.',
            'body' => 'Existing body.',
            'seo_title' => 'Existing Article | DAS KAPITAL LIMITED',
            'seo_description' => 'Existing excerpt.',
            'read_minutes' => 4,
        ], $attributes));
    }
}
