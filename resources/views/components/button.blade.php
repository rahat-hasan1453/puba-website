@props(['href' => null, 'variant' => 'primary', 'size' => 'md'])

@php
    $base = 'inline-flex items-center justify-center gap-xs rounded-full text-button transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy-500';
    $variants = [
        'primary' => 'bg-navy-700 text-white hover:bg-navy-500',
        'secondary' => 'border border-navy-700 text-navy-700 hover:bg-navy-50',
        'accent' => 'bg-amber-500 text-ink hover:bg-amber-300',
        'ghost' => 'text-navy-700 hover:bg-navy-50',
    ];
    $sizes = ['sm' => 'h-10 px-md', 'md' => 'h-12 px-lg'];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
