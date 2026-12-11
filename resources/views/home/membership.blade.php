@php
    $perks = [
        'Digital member card with QR verification',
        'Discounts at partner hospitals and shops',
        'Family gatherings and cultural programmes',
        'Welfare fund support in times of need',
    ];
@endphp

{{-- Membership CTA (Figma 275:25659) --}}
<section class="h-member">
  <div class="wide">
    <div class="h-member-in">
      {{-- Background video (Figma 70:1078). Two copies cross-fade so the loop has no visible cut; the still shows until it plays. --}}
      @foreach ([1, 2] as $copy)
        <video class="h-member-video" src="{{ asset('videos/puba-membership.mp4') }}" muted playsinline preload="metadata" aria-hidden="true" tabindex="-1"></video>
      @endforeach
      <div class="h-member-copy">
        <div>
          <p class="eyebrow">Membership</p>
          <h2>More than a card.</h2>
          <p class="lead">Your digital member card, partner discounts, family events and welfare support.</p>
        </div>
        <ul>
          @foreach ($perks as $perk)
            <li><img src="{{ asset('images/home2/icon-check.svg') }}" width="22" height="22" alt="">{{ $perk }}</li>
          @endforeach
        </ul>
        <div class="row">
          <a class="btn btn-white" href="{{ route('membership') }}">Apply now</a>
          <a class="btn btn-outline" href="{{ route('membership') }}">How membership works</a>
        </div>
      </div>
      <img class="h-member-cards" src="{{ asset('images/home2/member-card.webp') }}" width="550" height="493" alt="PUBA digital member card, front and back" loading="lazy">
    </div>
  </div>
</section>
