@php
    $plans = [
        ['name' => 'Basic', 'price' => 50, 'badge' => '20% Off', 'badgeColor' => 'bg-brand-sky!', 'featured' => false, 'delay' => '0.3s'],
        ['name' => 'Standard', 'price' => 69, 'badge' => 'Special', 'badgeColor' => 'bg-brand-coral!', 'featured' => true, 'delay' => '0.6s'],
        ['name' => 'Premium', 'price' => 99, 'badge' => 'New', 'badgeColor' => 'bg-brand-green!', 'featured' => false, 'delay' => '0.9s'],
    ];
@endphp

<section id="pricing" class="pt-[115px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Pricing Plans" centered reveal="fade-up-big" class="mx-auto pb-5 sm:w-9/12 md:w-8/12 lg:w-5/12">
            Providing Best Pricing <span>For Your Business.</span>
        </x-home.section-title>

        <div class="flex flex-wrap justify-center">
            @foreach ($plans as $plan)
                <div class="w-full sm:w-9/12 md:w-7/12 lg:w-4/12">
                    <div
                        @class([
                            'mt-[30px] px-[30px] pt-[45px] pb-[50px] text-center md:px-[50px] md:pt-[65px] md:pb-[70px]',
                            'bg-white shadow-[0_0_30px_0_rgb(0_0_0/0.07)]' => $plan['featured'],
                        ])
                        data-reveal="fade"
                        style="--reveal-delay: {{ $plan['delay'] }}"
                    >
                        <span class="text-[42px] text-ink">
                            <b class="font-extrabold">{{ $plan['price'] }}</b>/m.<span class="text-lg font-bold text-accent-content">$</span>
                        </span>

                        <div class="mt-5 flex items-center justify-center border-b border-line pb-[50px]">
                            <flux:badge class="rounded-full! border-0! px-[15px]! py-0! text-sm! leading-[25px]! font-normal! text-white! {{ $plan['badgeColor'] }}">{{ $plan['badge'] }}</flux:badge>
                            <h4 class="pl-2.5 text-2xl font-semibold">{{ $plan['name'] }}</h4>
                        </div>

                        <ul class="pt-5">
                            @foreach (['Full Access', 'Unlimited Bandwidth', '50 gb Space', '1 Month Support'] as $feature)
                                <li class="mt-5 text-sm text-body">{{ $feature }}</li>
                            @endforeach
                        </ul>

                        <div class="pt-[70px]">
                            <x-main-btn href="#" :variant="$plan['featured'] ? 'solid' : 'plain'" class="uppercase">Sign Up Now !</x-main-btn>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
