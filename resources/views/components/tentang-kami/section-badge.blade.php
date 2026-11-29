@props([
    'icon' => null,
    'variant' => 'light', // 'light' | 'dark'
])

@php
    $textClasses = match($variant) {
        'dark' => 'text-brand-200',
        default => 'text-brand-700',
    };
    $lineClasses = match($variant) {
        'dark' => 'bg-brand-300',
        default => 'bg-brand-700',
    };
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center gap-2.5 text-2xs sm:text-xs font-bold uppercase tracking-[0.14em] {$textClasses}"]) }}>
    <span class="w-5 h-0.5 rounded-full {{ $lineClasses }}" aria-hidden="true"></span>
    <span>{{ $slot }}</span>
</div>
