{{-- Brief spinner while the page settles, as the original template had. --}}
<div
    x-data="{ shown: true }"
    x-init="setTimeout(() => (shown = false), 750)"
    x-show="shown"
    x-transition:leave.opacity.duration.300ms
    class="fixed inset-0 z-[99999] flex items-center justify-center bg-white"
    aria-hidden="true"
>
    <div class="size-16 animate-spin rounded-full border-[6px] border-accent border-r-[#dedede4f] motion-reduce:animate-none"></div>
</div>
