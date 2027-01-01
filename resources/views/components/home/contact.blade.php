@php
    $contact = config('site.contact');

    $details = array_values(array_filter([
        $contact['location'] ? ['icon' => 'map-pin', 'color' => 'bg-ink', 'text' => $contact['location'], 'href' => null] : null,
        $contact['email'] ? ['icon' => 'envelope', 'color' => 'bg-brand-rose', 'text' => $contact['email'], 'href' => 'mailto:'.$contact['email']] : null,
        $contact['phone'] ? ['icon' => 'phone', 'color' => 'bg-brand-sky', 'text' => $contact['phone'], 'href' => 'tel:'.preg_replace('/[^\d+]/', '', $contact['phone'])] : null,
    ]));
@endphp

<section id="contact" class="py-[120px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Our Contact" centered delay="0.3s" class="mx-auto pb-5 lg:w-4/12">
            Get In <span>Touch.</span>
        </x-home.section-title>

        @if ($details)
            <div class="grid gap-x-[30px] pt-[30px] md:grid-cols-2 lg:grid-cols-3">
                @foreach ($details as $detail)
                    <div class="mt-[30px] flex items-center" data-reveal="fade-up" style="--reveal-delay: {{ 0.3 * $loop->iteration }}s">
                        <div class="flex size-[50px] shrink-0 items-center justify-center rounded-full text-white {{ $detail['color'] }}">
                            <flux:icon :icon="$detail['icon']" class="size-6" />
                        </div>
                        <div class="pl-5">
                            @if ($detail['href'])
                                <a href="{{ $detail['href'] }}" class="text-ink transition-colors duration-300 hover:text-accent-content">{{ $detail['text'] }}</a>
                            @else
                                <p class="mb-0 text-ink">{{ $detail['text'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="pt-[115px]" data-reveal="fade-up-big" style="--reveal-delay: 0.5s">
            <h4 class="pb-2.5 text-[26px] font-bold text-black md:text-[32px]">
                <flux:icon.envelope class="mr-2 inline-block size-8 align-[-4px] text-accent-content" />
                Leave <span class="font-normal">A Message.</span>
            </h4>

            <livewire:contact-form />
        </div>
    </div>
</section>
