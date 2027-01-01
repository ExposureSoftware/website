@php
    $tabs = [
        'business' => ['icon' => 'briefcase', 'label' => 'Business <br> Consultancy', 'title' => 'Business Consultancy', 'skill' => 'Consultancy<br> Agency Skill.', 'percent' => 95],
        'digital' => ['icon' => 'megaphone', 'label' => 'Digital <br> Marketing', 'title' => 'Digital Marketing', 'skill' => 'Digital Marketing <br> Skill.', 'percent' => 85],
        'market' => ['icon' => 'arrow-trending-up', 'label' => 'Market <br> Analysis', 'title' => 'Market Analysis', 'skill' => 'Market Analysis <br> Agency Skill.', 'percent' => 75],
    ];

    $reasons = [
        ['image' => 'service-1.png', 'title' => 'Highly Experienced'],
        ['image' => 'service-2.png', 'title' => 'Bunch of Services'],
        ['image' => 'service-3.png', 'title' => 'Quality Support'],
    ];

    // Progress ring geometry: 100px circle with a 3px stroke.
    $circumference = round(2 * M_PI * 48.5, 2);
@endphp

<section id="services" class="pt-[115px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Our services" centered class="mx-auto sm:w-9/12 md:w-8/12 lg:w-6/12 xl:w-5/12">
            Bunch of Services <span>to Rock Your Business</span>
        </x-home.section-title>

        <div class="pt-[30px]" x-data="{ tab: 'business' }">
            <ul class="flex flex-wrap justify-center sm:border-b-2 sm:border-line" role="tablist" data-reveal="fade" style="--reveal-delay: 0.5s">
                @foreach ($tabs as $key => $tab)
                    <li class="w-1/2 sm:w-auto" role="presentation">
                        <button
                            type="button"
                            role="tab"
                            id="{{ $key }}-tab"
                            aria-controls="{{ $key }}"
                            :aria-selected="(tab === '{{ $key }}').toString()"
                            @click="tab = '{{ $key }}'"
                            class="relative flex w-full items-center border-b-2 border-line px-[15px] py-[17px] text-left text-body transition-colors duration-300 before:absolute before:-bottom-0.5 before:left-0 before:h-0.5 before:w-full before:bg-accent before:opacity-0 before:transition-opacity before:duration-300 sm:border-b-0 sm:px-2.5 md:px-[15px] lg:px-[30px]"
                            :class="tab === '{{ $key }}' && 'text-accent-content! before:opacity-100'"
                        >
                            <flux:icon :icon="$tab['icon']" variant="outline" class="size-[34px] shrink-0 stroke-1 sm:size-7 md:size-10 lg:size-[50px]" />
                            <span class="pl-[15px] text-sm font-medium sm:pl-2.5 md:pl-[15px]">{!! $tab['label'] !!}</span>
                        </button>
                    </li>
                @endforeach
            </ul>

            @foreach ($tabs as $key => $tab)
                <div
                    id="{{ $key }}"
                    role="tabpanel"
                    aria-labelledby="{{ $key }}-tab"
                    x-show="tab === '{{ $key }}'"
                    x-transition.opacity.duration.150ms
                    @if (! $loop->first) x-cloak @endif
                    class="grid gap-x-[30px] lg:grid-cols-2"
                >
                    <div class="mt-[50px]">
                        <img src="{{ asset('assets/images/our-service-1.jpg') }}" alt="" class="w-full">
                    </div>

                    <div class="mt-[45px]">
                        <h3 class="text-[22px] sm:text-[26px] md:text-[40px] [&_span]:font-normal">
                            {{ $tab['title'] }} <span>for Your Business Growth.</span>
                        </h3>
                        <p class="mt-[35px]">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam nec est arcu. Maecenas semper tortor.
                            <br> <br>
                            In elementum in risus sed commodo. Phasellus nisi ligula, luctus at tempor vitae, placerat at ante.
                            Cras sed consequat justo. Curabitur laoreet eu est vel convallis.
                        </p>

                        <div
                            class="mt-[55px] flex items-center"
                            x-data="{ shown: false }"
                            x-intersect.once="shown = true"
                        >
                            <div class="relative size-[100px] shrink-0">
                                <svg viewBox="0 0 100 100" class="size-full -rotate-90" aria-hidden="true">
                                    <circle cx="50" cy="50" r="48.5" fill="none" stroke-width="3" class="stroke-soft" />
                                    <circle
                                        cx="50" cy="50" r="48.5" fill="none" stroke-width="3"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $circumference }}"
                                        class="stroke-accent-content transition-[stroke-dashoffset] duration-1000 ease-out"
                                        :style="shown ? { strokeDashoffset: {{ round($circumference * (1 - $tab['percent'] / 100), 2) }} } : {}"
                                    />
                                </svg>
                                <span class="absolute inset-0 flex items-center justify-center text-2xl font-bold text-ink">{{ $tab['percent'] }}%</span>
                            </div>
                            <h4 class="pl-[30px] text-lg">{!! $tab['skill'] !!}</h4>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="service" class="pt-[105px]">
    <div class="site-container">
        <x-home.section-title eyebrow="Why Us" class="md:w-8/12 lg:w-6/12">
            The reasons to choose us <span>as your business partner</span>
        </x-home.section-title>

        <div class="mt-[60px] bg-white shadow-card" data-reveal="fade-up" style="--reveal-delay: 0.6s">
            <div class="flex flex-wrap justify-center">
                @foreach ($reasons as $reason)
                    <div @class([
                        'flex w-full px-5 pt-[65px] pb-[30px] md:w-7/12 lg:w-4/12',
                        'lg:border-x lg:border-line' => $loop->iteration === 2,
                    ])>
                        <div class="shrink-0">
                            <img src="{{ asset('assets/images/'.$reason['image']) }}" alt="">
                        </div>
                        <div class="pl-[25px]">
                            <h4 class="text-lg">{{ $reason['title'] }}</h4>
                            <p class="mt-[15px]">Lorem Ipsum is simply dummy tex of the printing and typesetting industry. Lorem Ipsum .</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-[25px] pb-[15px] text-center">
                <x-main-btn href="#" variant="outline">All Services</x-main-btn>
            </div>
        </div>
    </div>
</section>
