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
    // Flux fields restyled to the template's tall, softly bordered inputs.
    $label = 'mb-[25px]! text-lg! font-normal! text-ink!';
    $input = 'h-[65px]! rounded-[7px]! border-line! bg-white! px-[30px]! text-lg! text-ink! shadow-none!';
@endphp

<form wire:submit="send" class="grid gap-x-[30px] md:grid-cols-2">
    <flux:field class="mt-[45px]">
        <flux:label :class="$label">Enter Your Name</flux:label>
        <flux:input wire:model="name" placeholder="Full Name" autocomplete="name" :class:input="$input" />
        <flux:error name="name" />
    </flux:field>

    <flux:field class="mt-[45px]">
        <flux:label :class="$label">Enter Your Email</flux:label>
        <flux:input wire:model="email" type="email" placeholder="Email" autocomplete="email" :class:input="$input" />
        <flux:error name="email" />
    </flux:field>

    <flux:field class="mt-[45px] md:col-span-2">
        <flux:label :class="$label">Your Message</flux:label>
        <flux:textarea wire:model="message" placeholder="Enter your message..." rows="8" resize="none" class="h-[270px]! rounded-[7px]! border-line! bg-white! px-[30px]! pt-2.5! text-lg! text-ink! shadow-none!" />
        <flux:error name="message" />
    </flux:field>

    @if ($sent)
        <flux:callout variant="success" icon="check-circle" class="mt-[45px] md:col-span-2" heading="Thanks! Your message has been sent." />
    @endif

    <div class="mt-[45px] md:col-span-2">
        <x-main-btn type="submit" square>Send Now</x-main-btn>
    </div>
</form>
