<div id="home" data-section class="relative lg:flex lg:h-[800px] lg:items-center 2xl:h-[990px]">
    <div class="site-container">
        <div class="pt-[150px] lg:w-7/12 lg:pt-0">
            <h1 class="text-[28px] font-normal text-black sm:text-[34px] md:text-[60px] lg:text-[48px] xl:text-[60px] [&_b]:font-bold" data-reveal="fade-up" style="--reveal-delay: 0.2s">
                <b>Your</b> <span class="text-accent-content">Consultancy</span> Partner for <b>Growth.</b>
            </h1>

            <p class="max-w-[490px] pt-10 text-base" data-reveal="fade-up" style="--reveal-delay: 0.5s">
                Exposure Software's focus is on helping you build the tools you <strong>need</strong> to
                increase your business and optimize your workflows.
            </p>

            <div class="relative z-10 mt-[60px] lg:mt-[120px]" data-reveal="fade-up" style="--reveal-delay: 0.8s">
                <label for="hero-email" class="sr-only">Email address</label>
                <input
                    id="hero-email"
                    type="email"
                    placeholder="username@yourdomain.com"
                    class="h-14 w-full rounded-full border-0 bg-white px-[30px] text-2xl text-ink shadow-soft outline-none placeholder:text-body/60 md:h-[70px]"
                >
                <x-main-btn class="mt-2.5 w-full uppercase tracking-[1px] sm:absolute! sm:top-[3px] sm:right-[3px] sm:mt-0 sm:w-auto sm:h-[50px]! md:h-[64px]! md:px-10!">
                    Sign Up
                </x-main-btn>
            </div>
        </div>
    </div>

    <div
        class="relative mx-auto flex w-full items-center pt-[50px] sm:w-[540px] md:w-[720px] lg:absolute lg:top-0 lg:right-0 lg:h-full lg:w-[47%] lg:pt-0"
        data-reveal="fade-right-big"
        style="--reveal-delay: 1.1s"
    >
        <img src="{{ asset('assets/images/hero-image.png') }}" alt="" class="w-full lg:w-auto">
    </div>
</div>
