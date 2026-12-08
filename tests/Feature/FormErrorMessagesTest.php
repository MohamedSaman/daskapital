<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard;
use App\Livewire\ContactForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormErrorMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_shows_name_and_message_errors_linked_to_their_fields(): void
    {
        Livewire::test(ContactForm::class)
            ->set('message', str_repeat('a', 2001))
            ->call('submit')
            ->assertHasErrors(['fullName', 'message'])
            ->assertSeeHtml('aria-describedby="contact-full-name-error"')
            ->assertSeeHtml('id="contact-full-name-error"')
            ->assertSeeHtml('aria-describedby="contact-message-error"')
            ->assertSeeHtml('id="contact-message-error"');
    }

    public function test_admin_post_form_shows_errors_on_every_failing_field(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(Dashboard::class)
            ->call('setTab', 'posts')
            ->call('newPost')
            ->set('postCategory', '')
            ->set('postReadMinutes', 0)
            ->call('savePost')
            ->assertHasErrors(['postTitle', 'postCategory', 'postExcerpt', 'postBody', 'postReadMinutes'])
            ->assertSeeHtml('aria-describedby="post-title-error"')
            ->assertSeeHtml('id="post-category-error"')
            ->assertSeeHtml('aria-describedby="post-category-error"')
            ->assertSeeHtml('id="post-minutes-error"')
            ->assertSeeHtml('id="post-excerpt-error"')
            ->assertSeeHtml('id="post-body-error"');
    }

    public function test_admin_settings_form_shows_field_errors(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(Dashboard::class)
            ->call('setTab', 'settings')
            ->set('settingEmail', 'not-an-email')
            ->set('settingPhone', '')
            ->call('saveSettings')
            ->assertHasErrors(['settingEmail', 'settingPhone'])
            ->assertSeeHtml('aria-describedby="set-email-error"')
            ->assertSeeHtml('id="set-email-error"')
            ->assertSeeHtml('id="set-phone-error"');
    }

    public function test_admin_post_body_explains_markdown_and_links_the_help_text(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test(Dashboard::class)
            ->call('setTab', 'posts')
            ->call('newPost')
            ->assertSeeHtml('<p id="post-body-help" class="mt-1 text-xs text-slate-600">You can use Markdown: ## for a heading, - for a list, [text](https://link) for a link.</p>')
            ->assertSeeHtml('aria-describedby="post-body-help"')
            ->call('savePost')
            ->assertSeeHtml('aria-describedby="post-body-help post-body-error"');
    }
}
