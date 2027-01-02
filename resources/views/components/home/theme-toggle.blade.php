{{--
    Lets visitors choose light, dark or their system's setting (the default).
    Flux's @fluxAppearance keeps the choice in localStorage and sets the .dark
    class on <html>; $flux.appearance reads and changes it.
--}}
@php
    /** @var array<string, array{label: string, icon: string}> $modes */
    $modes = [
        'light' => ['label' => 'Light', 'icon' => 'sun'],
        'dark' => ['label' => 'Dark', 'icon' => 'moon'],
        'system' => ['label' => 'System', 'icon' => 'computer-desktop'],
    ];
@endphp

<flux:dropdown x-data align="end" {{ $attributes }}>
    <flux:button
        variant="subtle"
        square
        class="size-11! text-ink! hover:bg-soft! hover:text-accent-content!"
        aria-label="Color theme"
        x-bind:aria-label="'Color theme: ' + ({ light: 'Light', dark: 'Dark', system: 'System' })[$flux.appearance]"
    >
        <flux:icon.sun x-show="! $flux.dark" class="size-6" />
        <flux:icon.moon x-show="$flux.dark" x-cloak class="size-6" />
    </flux:button>

    <flux:menu class="min-w-36">
        @foreach ($modes as $mode => $option)
            <flux:menu.item
                :icon="$option['icon']"
                x-on:click="$flux.appearance = '{{ $mode }}'"
                x-bind:aria-current="$flux.appearance === '{{ $mode }}' ? 'true' : null"
                x-bind:class="$flux.appearance === '{{ $mode }}' && 'font-bold text-accent-content!'"
            >{{ $option['label'] }}</flux:menu.item>
        @endforeach
    </flux:menu>
</flux:dropdown>
