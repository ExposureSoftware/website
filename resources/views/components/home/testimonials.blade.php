@php
    $testimonials = collect(['author-1.jpg', 'author-2.jpg', 'author-3.jpg'])->map(fn ($image) => [
        'image' => $image,
        'quote' => 'Praesent scelerisque, odio eu fermentum malesuada, nisi arcu volutpat nisl, sit amet convallis nunc turp.',
        'name' => 'John Doe',
        'role' => 'CEO, Alphabet',
        'reviews' => 7,
    ]);
@endphp

{{-- Auto-advancing testimonial carousel (replaces Slick), followed by the partner logos. --}}
<section
    id="testimonial"
    class="pt-[70px] pb-[120px]"
    x-data="{
        index: 0,
        count: {{ $testimonials->count() }},
        timer: null,
        go(by) {
            this.index = (this.index + by + this.count) % this.count;
            this.restart();
        },
        restart() {
            clearInterval(this.timer);
            this.timer = setInterval(() => (this.index = (this.index + 1) % this.count), 5000);
        },
        init() { this.restart(); },
        destroy() { clearInterval(this.timer); },
    }"
>
    <div class="site-container">
        <div class="flex flex-wrap justify-between">
            <div class="mt-[45px] flex w-full flex-col lg:w-6/12 xl:w-5/12" data-reveal="fade" style="--reveal-delay: 0.3s">
                <x-home.section-title eyebrow="Testimonials" :reveal="false">
                    What Client Says, About Us
                </x-home.section-title>

                <ul class="flex gap-[3px] pt-2.5" aria-hidden="true">
                    @foreach ([40, 15, 10, 5] as $width)
                        <li class="h-[5px] rounded-full bg-cyan-300/40" style="width: {{ $width }}px"></li>
                    @endforeach
                </ul>

                <p class="pt-[15px]">
                    Duis et metus et massa tempus lacinia. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per
                    inceptos himenaeos. Maecenas ultricies, orci molestie blandit interdum. <br> <br> ipsum ante pellentesque nisl,
                    eget mollis turpis quam nec eros. ultricies, orci molestie blandit interdum.
                </p>

                <div class="mt-auto flex gap-3 pt-10 text-[22px] text-body lg:pt-0">
                    <button type="button" @click="go(-1)" class="transition-colors duration-300 hover:text-black" aria-label="Previous testimonial">
                        <flux:icon.arrow-left class="size-5" />
                    </button>
                    <button type="button" @click="go(1)" class="transition-colors duration-300 hover:text-black" aria-label="Next testimonial">
                        <flux:icon.arrow-right class="size-5" />
                    </button>
                </div>
            </div>

            <div class="w-full lg:w-6/12">
                <div class="relative mt-[50px] max-w-[500px] rounded-[50px] bg-soft pt-[50px] shadow-float" data-reveal="fade" style="--reveal-delay: 0.6s">
                    <svg class="absolute top-2.5 left-[15px] size-[110px] rotate-180 fill-accent-content opacity-10" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                    </svg>

                    <div class="relative overflow-hidden rounded-[50px] md:left-[70px]" aria-roledescription="carousel" aria-live="polite">
                        <div class="flex transition-transform duration-[800ms] ease-in-out" :style="{ transform: `translateX(-${index * 100}%)` }">
                            @foreach ($testimonials as $testimonial)
                                <figure
                                    class="w-full shrink-0 rounded-[50px] bg-white px-[30px] pt-10 pb-[50px]"
                                    aria-roledescription="slide"
                                    :aria-hidden="(index !== {{ $loop->index }}).toString()"
                                >
                                    <blockquote class="pb-[25px] text-lg leading-8 text-ink md:text-2xl md:leading-9">“{{ $testimonial['quote'] }}”</blockquote>

                                    <figcaption class="border-t border-line pt-[50px] sm:flex sm:justify-between">
                                        <div class="flex items-center">
                                            <img src="{{ asset('assets/images/'.$testimonial['image']) }}" alt="" class="rounded-full">
                                            <div class="pl-[30px]">
                                                <p class="mb-2 text-base leading-[1.2] font-bold text-accent-content!">{{ $testimonial['name'] }}</p>
                                                <span class="mt-[5px] inline-block text-sm text-body">{{ $testimonial['role'] }}</span>
                                            </div>
                                        </div>
                                        <div class="pt-[15px] pl-[100px] sm:pl-0 md:pt-0">
                                            <div class="flex text-accent-content" aria-label="5 out of 5 stars">
                                                @for ($i = 0; $i < 5; $i++)
                                                    <flux:icon.star variant="outline" class="size-3.5" />
                                                @endfor
                                            </div>
                                            <span class="mt-[5px] inline-block text-sm text-ink">( {{ $testimonial['reviews'] }} Reviews )</span>
                                        </div>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="brand">
    <div class="site-container">
        <div class="grid grid-cols-2 border-t border-line pt-[70px] md:grid-cols-5">
            @foreach (range(1, 5) as $n)
                <div
                    @class(['mt-[50px] text-center', 'md:text-left' => $n === 1, 'md:text-right' => $n === 5])
                    data-reveal="fade"
                    style="--reveal-delay: {{ 0.1 + $n / 10 }}s"
                >
                    <img src="{{ asset('assets/images/brand-'.$n.'.png') }}" alt="Partner logo" class="inline-block">
                </div>
            @endforeach
        </div>
    </div>
</div>
