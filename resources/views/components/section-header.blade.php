@props(['eyebrow' => null, 'title', 'align' => 'left'])

<div {{ $attributes->class(['flex flex-col gap-sm', 'items-center text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p class="text-eyebrow text-ink-accent">{{ $eyebrow }}</p>
    @endif
    <h2 class="text-h2 text-ink">{{ $title }}</h2>
</div>
