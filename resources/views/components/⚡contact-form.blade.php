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
    // Flux's red-500 errors are 3.8:1 on white; red-700 meets WCAG AA.
    $error = 'text-red-700! dark:text-red-300!';
    $input = 'h-[55px]! rounded-[7px]! border-line! bg-white! px-5! text-base! dark:bg-page! text-ink! shadow-none!';
@endphp

<form wire:submit="send" class="grid gap-x-[30px] gap-y-[25px] sm:grid-cols-2">
    <flux:field>
        <flux:label :class="$label">Name</flux:label>
        <flux:input wire:model="name" autocomplete="name" :class:input="$input" />
        <flux:error name="name" :class="$error" />
    </flux:field>

    <flux:field>
        <flux:label :class="$label">Email</flux:label>
        <flux:input wire:model="email" type="email" autocomplete="email" :class:input="$input" />
        <flux:error name="email" :class="$error" />
    </flux:field>

    <flux:field class="sm:col-span-2">
        <flux:label :class="$label">Message</flux:label>
        <flux:textarea wire:model="message" placeholder="What are you hoping to build?" rows="7" resize="vertical" class="rounded-[7px]! border-line! bg-white! px-5! py-3! dark:bg-page! text-base! text-ink! shadow-none!" />
        <flux:error name="message" :class="$error" />
    </flux:field>

    @if ($sent)
        {{-- Flux's success callout is too pale to meet WCAG AA, so this is plain markup in darker green. --}}
        <div role="status" class="flex gap-3 rounded-[7px] border border-green-200 bg-green-50 px-5 py-4 dark:border-green-800 dark:bg-green-950 sm:col-span-2">
            <flux:icon.check-circle variant="solid" class="size-5 shrink-0 text-green-700 dark:text-green-300" />
            <div class="text-sm text-green-900 dark:text-green-100">
                <p class="mb-0 font-bold text-green-900 dark:text-green-100">Thanks! Your message has been sent.</p>
                <p class="mb-0 text-green-900 dark:text-green-100">We'll get back to you soon.</p>
            </div>
        </div>
    @endif

    <div class="sm:col-span-2">
        <x-main-btn type="submit">Send message</x-main-btn>
    </div>
</form>
