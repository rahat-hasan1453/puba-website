<section class="member" id="membership">
  <div class="wide member-in">
    {{-- Background video (public/videos/puba-membership.mp4), Figma 70:1078: under a 20% black, 4px-blur layer. Two copies cross-fade so the loop has no visible cut; the still image shows until it plays. --}}
    @foreach ([1, 2] as $copy)
      <video class="member-video" src="{{ asset('videos/puba-membership.mp4') }}" muted playsinline preload="auto" aria-hidden="true" tabindex="-1"></video>
    @endforeach
    <div>
      <p class="label">Membership</p>
      <h2>More than a card.</h2>
      <p class="copy">Your digital member card, partner discounts, family events and welfare support.</p>
      <ul>
        <li><svg class="icon" width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg>Digital member card with QR verification</li>
        <li><svg class="icon" width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg>Discounts at partner hospitals and shops</li>
        <li><svg class="icon" width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg>Family gatherings and cultural programmes</li>
        <li><svg class="icon" width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg>Welfare fund support in times of need</li>
      </ul>
      <div class="row"><a class="btn btn-white" href="{{ route('membership') }}">Apply now</a><a class="btn btn-outline" href="#">How membership works</a></div>
    </div>
    <div class="cards3d" role="img" aria-label="Front and back of the PUBA digital member card"><img class="c-back" src="{{ asset('images/home/card-back.webp') }}" alt=""><img class="c-front" src="{{ asset('images/home/card-front.webp') }}" alt=""></div>
  </div>
</section>
