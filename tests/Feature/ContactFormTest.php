<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function (): void {
    Mail::fake();
    config(['mail.contact.address' => 'inbox@example.test']);
});

test('the home page includes the contact form', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire('contact-form');
});

test('a valid message is emailed to the contact address', function (): void {
    Livewire::test('contact-form')
        ->set('name', 'Ada Lovelace')
        ->set('email', 'ada@example.test')
        ->set('message', 'I would like to talk about a project.')
        ->call('send')
        ->assertHasNoErrors()
        ->assertSet('sent', true)
        ->assertSeeHtml('role="status"')
        ->assertSee('Your message has been sent.')
        ->assertSet('name', '')
        ->assertSet('email', '')
        ->assertSet('message', '');

    Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail): bool => $mail->hasTo('inbox@example.test')
        && $mail->hasReplyTo('ada@example.test')
        && $mail->senderName === 'Ada Lovelace'
        && $mail->body === 'I would like to talk about a project.');
});

test('all fields are required', function (): void {
    Livewire::test('contact-form')
        ->call('send')
        ->assertHasErrors(['name' => 'required', 'email' => 'required', 'message' => 'required'])
        ->assertSeeHtml('role="alert"')
        ->assertSeeHtml('text-red-700!')
        ->assertSet('sent', false);

    Mail::assertNothingSent();
});

test('the email must be valid', function (): void {
    Livewire::test('contact-form')
        ->set('name', 'Ada Lovelace')
        ->set('email', 'not-an-email')
        ->set('message', 'Hello')
        ->call('send')
        ->assertHasErrors(['email' => 'email']);

    Mail::assertNothingSent();
});

test('the name cannot contain line breaks', function (): void {
    Livewire::test('contact-form')
        ->set('name', "Ada\r\nBcc: someone@example.test")
        ->set('email', 'ada@example.test')
        ->set('message', 'Hello')
        ->call('send')
        ->assertHasErrors(['name' => 'not_regex']);

    Mail::assertNothingSent();
});

test('submissions are rate limited', function (): void {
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
});
