<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|max:100|not_regex:/[\r\n]/')]
    public string $name = '';

    #[Validate('required|email|max:254')]
    public string $email = '';

    #[Validate('required|string|max:5000')]
    public string $message = '';

    public bool $sent = false;

    public function send(): void
    {
        $this->validate();

        $key = 'contact-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, maxAttempts: 5)) {
            $this->addError('message', 'Too many messages. Please try again in a few minutes.');

            return;
        }

        RateLimiter::hit($key, decaySeconds: 600);

        Mail::to(config('mail.contact.address'))
            ->send(new ContactMessage($this->name, $this->email, $this->message));

        $this->reset('name', 'email', 'message');
        $this->sent = true;
    }
};
?>

@php
    // Flux fields restyled to the site's softly bordered inputs.
    $label = 'mb-2! text-base! font-bold! text-ink!';
    $input = 'h-[55px]! rounded-[7px]! border-line! bg-white! px-5! text-base! text-ink! shadow-none!';
@endphp

<form wire:submit="send" class="grid gap-x-[30px] gap-y-[25px] sm:grid-cols-2">
    <flux:field>
        <flux:label :class="$label">Name</flux:label>
        <flux:input wire:model="name" autocomplete="name" :class:input="$input" />
        <flux:error name="name" />
    </flux:field>

    <flux:field>
        <flux:label :class="$label">Email</flux:label>
        <flux:input wire:model="email" type="email" autocomplete="email" :class:input="$input" />
        <flux:error name="email" />
    </flux:field>

    <flux:field class="sm:col-span-2">
        <flux:label :class="$label">Message</flux:label>
        <flux:textarea wire:model="message" placeholder="What are you hoping to build?" rows="7" resize="vertical" class="rounded-[7px]! border-line! bg-white! px-5! py-3! text-base! text-ink! shadow-none!" />
        <flux:error name="message" />
    </flux:field>

    @if ($sent)
        <flux:callout variant="success" icon="check-circle" class="sm:col-span-2" heading="Thanks! Your message has been sent." text="We'll get back to you soon." />
    @endif

    <div class="sm:col-span-2">
        <x-main-btn type="submit">Send message</x-main-btn>
    </div>
</form>
