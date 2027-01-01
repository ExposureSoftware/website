<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        config(['mail.contact.address' => 'inbox@example.test']);
    }

    public function test_the_home_page_includes_the_contact_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire('contact-form');
    }

    public function test_a_valid_message_is_emailed_to_the_contact_address(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Ada Lovelace')
            ->set('email', 'ada@example.test')
            ->set('message', 'I would like to talk about a project.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '')
            ->assertSet('email', '')
            ->assertSet('message', '');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo('inbox@example.test')
                && $mail->hasReplyTo('ada@example.test')
                && $mail->senderName === 'Ada Lovelace'
                && $mail->body === 'I would like to talk about a project.';
        });
    }

    public function test_all_fields_are_required(): void
    {
        Livewire::test('contact-form')
            ->call('send')
            ->assertHasErrors(['name' => 'required', 'email' => 'required', 'message' => 'required'])
            ->assertSet('sent', false);

        Mail::assertNothingSent();
    }

    public function test_the_email_must_be_valid(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Ada Lovelace')
            ->set('email', 'not-an-email')
            ->set('message', 'Hello')
            ->call('send')
            ->assertHasErrors(['email' => 'email']);

        Mail::assertNothingSent();
    }

    public function test_the_name_cannot_contain_line_breaks(): void
    {
        Livewire::test('contact-form')
            ->set('name', "Ada\r\nBcc: someone@example.test")
            ->set('email', 'ada@example.test')
            ->set('message', 'Hello')
            ->call('send')
            ->assertHasErrors(['name' => 'not_regex']);

        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        $form = Livewire::test('contact-form');

        foreach (range(1, 5) as $attempt) {
            $form->set('name', 'Ada Lovelace')
                ->set('email', 'ada@example.test')
                ->set('message', "Message {$attempt}")
                ->call('send')
                ->assertHasNoErrors();
        }

        $form->set('name', 'Ada Lovelace')
            ->set('email', 'ada@example.test')
            ->set('message', 'One too many')
            ->call('send')
            ->assertHasErrors('message');

        Mail::assertSentCount(5);
    }
}
