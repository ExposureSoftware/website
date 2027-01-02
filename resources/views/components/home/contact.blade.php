@php
    $contact = config('site.contact');

    $details = array_values(array_filter([
        $contact['email'] ? ['icon' => 'envelope', 'color' => 'bg-azure-600', 'text' => $contact['email'], 'href' => 'mailto:'.$contact['email']] : null,
        $contact['phone'] ? ['icon' => 'phone', 'color' => 'bg-violet-700', 'text' => $contact['phone'], 'href' => 'tel:'.preg_replace('/[^\d+]/', '', $contact['phone'])] : null,
        $contact['location'] ? ['icon' => 'map-pin', 'color' => 'bg-navy-950 dark:bg-navy-800', 'text' => $contact['location'], 'href' => null] : null,
    ]));
@endphp

<section id="contact" class="py-[120px]">
    <div class="site-container grid gap-[50px] lg:grid-cols-12 lg:gap-[30px]">
        <div class="lg:col-span-5">
            <x-home.section-title eyebrow="Contact" delay="0.3s">
                Let's talk about <span>your project.</span>
            </x-home.section-title>

            <p class="mt-5 mb-0" data-reveal="fade-up" style="--reveal-delay: 0.4s">
                Tell us what you're building, or what's getting in your way. The first conversation and the estimate are free, and you'll hear back from the person who'll do the work.
            </p>

            @if ($details)
                <ul class="mt-[30px] space-y-5" data-reveal="fade-up" style="--reveal-delay: 0.5s">
                    @foreach ($details as $detail)
                        <li class="flex items-center gap-5">
                            <span class="flex size-[50px] shrink-0 items-center justify-center rounded-full text-white {{ $detail['color'] }}">
                                <flux:icon :icon="$detail['icon']" class="size-6" />
                            </span>
                            @if ($detail['href'])
                                <a href="{{ $detail['href'] }}" class="break-all text-ink underline-offset-4 transition-colors duration-300 hover:text-accent-content hover:underline">{{ $detail['text'] }}</a>
                            @else
                                <span class="text-ink">{{ $detail['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (config('site.booking_url'))
                <div class="mt-[35px]" data-reveal="fade-up" style="--reveal-delay: 0.6s">
                    <p class="mb-[15px] text-ink">Prefer to talk it through?</p>
                    <x-main-btn :href="config('site.booking_url')" variant="outline" icon:trailing="arrow-up-right" target="_blank" rel="noopener">
                        Book a 30-minute call<span class="sr-only"> (opens in a new tab)</span>
                    </x-main-btn>
                </div>
            @endif
        </div>

        <div class="rounded-[7px] bg-surface p-[25px] shadow-card sm:p-10 lg:col-span-7" data-reveal="fade-up" style="--reveal-delay: 0.5s">
            <livewire:contact-form />
        </div>
    </div>
</section>
