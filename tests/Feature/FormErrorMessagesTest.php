<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard;
use App\Livewire\ConsultationModal;
use App\Livewire\ContactForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormErrorMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_shows_sector_and_message_errors_linked_to_their_fields(): void
    {
        Livewire::test(ContactForm::class)
            ->set('sector', '')
            ->set('message', str_repeat('a', 2001))
            ->call('submit')
            ->assertHasErrors(['sector', 'message'])
            ->assertSeeHtml('aria-describedby="contact-sector-error"')
            ->assertSeeHtml('id="contact-sector-error"')
            ->assertSeeHtml('aria-describedby="contact-message-error"')
            ->assertSeeHtml('id="contact-message-error"');
    }

    public function test_consultation_modal_uses_its_own_error_ids(): void
    {
        Livewire::test(ConsultationModal::class)
            ->set('sector', '')
            ->call('submit')
            ->assertSeeHtml('aria-describedby="modal-sector-error"')
            ->assertSeeHtml('id="modal-sector-error"');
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
}
