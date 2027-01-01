@php
    $reasons = [
        ['image' => 'service-1.png', 'title' => 'Highly Experienced'],
        ['image' => 'service-2.png', 'title' => 'Bunch of Services'],
        ['image' => 'service-3.png', 'title' => 'Quality Support'],
    ];
@endphp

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
