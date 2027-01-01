@php
    $details = [
        ['icon' => 'map-pin', 'color' => 'bg-ink', 'lines' => ['21 King Street, Melbourne <br> Victoria, 1202 Australia.'], 'delay' => '0.3s'],
        ['icon' => 'envelope', 'color' => 'bg-brand-rose', 'lines' => ['hello@uideck.com', 'support@uideck.com'], 'delay' => '0.6s'],
        ['icon' => 'phone', 'color' => 'bg-brand-sky', 'lines' => ['+99 000 1111 555', '+88 999 5555 444'], 'delay' => '0.9s'],
    ];
@endphp

<section id="contact" class="py-[120px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Our Contact" centered delay="0.3s" class="mx-auto pb-5 lg:w-4/12">
            Get In <span>Touch.</span>
        </x-home.section-title>

        <div class="grid gap-x-[30px] pt-[30px] md:grid-cols-2 lg:grid-cols-3">
            @foreach ($details as $detail)
                <div class="mt-[30px] flex" data-reveal="fade-up" style="--reveal-delay: {{ $detail['delay'] }}">
                    <div class="flex size-[50px] shrink-0 items-center justify-center rounded-full text-white {{ $detail['color'] }}">
                        <flux:icon :icon="$detail['icon']" class="size-6" />
                    </div>
                    <div class="pl-5">
                        @foreach ($detail['lines'] as $line)
                            <p class="text-ink">{!! $line !!}</p>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-[115px]" data-reveal="fade-up-big" style="--reveal-delay: 0.5s">
            <h4 class="pb-2.5 text-[26px] font-bold text-black md:text-[32px]">
                <flux:icon.envelope class="mr-2 inline-block size-8 align-[-4px] text-accent" />
                Leave <span class="font-normal">A Message.</span>
            </h4>

            <livewire:contact-form />
        </div>
    </div>
</section>
