@php
    $groups = ['A+', 'A−', 'B+', 'B−', 'O+', 'O−', 'AB+', 'AB−'];
@endphp

{{-- About PUBA + quick actions (Figma 275:25352) --}}
<section class="h-intro" id="about">
  <div class="h-blob" aria-hidden="true"><div><img src="{{ asset('images/home2/blob.svg') }}" alt=""></div></div>

  <div class="wrap h-intro-in">
    <div class="h-about">
      <div class="h-about-head">
        <p class="eyebrow">About PUBA</p>
        <h2>Our Universities differ.<br>Our identity is one</h2>
        <img class="h-rule" src="{{ asset('images/home2/about-rule.svg') }}" width="508.5" height="1" alt="">
        <div class="h-brand">
          <img src="{{ asset('images/home2/about-logo.svg') }}" width="55.332" height="56" alt="">
          <p>A non-political, non-profit brotherhood of private university graduates, serving members and society for a better Bangladesh.</p>
        </div>
      </div>

      <div class="h-about-body">
        <p class="h-statement">At PUBA, we are a united and trusted brotherhood of private university graduates. Built on mutual respect, trust and cooperation, we connect graduates of every private university, stand by members and their families in times of need, and serve society for a better Bangladesh — non-political, non-profit and accountable.</p>
        <div class="h-vm">
          <div class="h-vision">
            <h3>Vision</h3>
            <p>A united and trusted brotherhood of private university graduates, contributing to a better Bangladesh</p>
          </div>
          <div class="h-mission">
            <h3>Mission</h3>
            <ul>
              <li>Keep graduates connected beyond convocation</li>
              <li>Support members' education and careers</li>
              <li>Assist members and families in need</li>
              <li>Advocate for students' rights and serve society</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="h-tiles">
      <div class="h-row h-row-1">
        <form class="h-blood" id="blood" action="#" aria-labelledby="blood-title">
          <div>
            <p class="eyebrow">Urgent help</p>
            <h2 id="blood-title">Find a blood donor in minutes</h2>
            <p class="h-blood-copy">Search 500+ member donors by group and area, or post an emergency request.</p>
          </div>
          <fieldset class="h-groups">
            <legend class="sr">Blood group</legend>
            @foreach ($groups as $g)
              <label><input type="radio" name="group" value="{{ $g }}">{{ $g }}</label>
            @endforeach
          </fieldset>
          <button class="btn h-search" type="submit"><img src="{{ asset('images/home2/icon-search.svg') }}" width="18" height="18" alt="">Search donors</button>
        </form>

        <article class="h-card">
          <img class="h-card-glow" src="{{ asset('images/home2/card-glow.svg') }}" alt="">
          <img class="h-card-img" src="{{ asset('images/home2/member-card.webp') }}" width="420" height="377" alt="PUBA digital member card, front and back">
          <div>
            <h2>Digital member card</h2>
            <p>Your membership, verified by QR, on your phone.</p>
          </div>
          <a class="h-link h-link-amber" href="{{ route('membership') }}">Get your card<img src="{{ asset('images/home2/arrow-amber.svg') }}" width="18" height="18" alt=""></a>
        </article>
      </div>

      <div class="h-row h-row-2">
        <article class="h-tile h-tile-benefits">
          <img class="h-3d" src="{{ asset('images/home2/icon3d-benefits.webp') }}" width="72" height="72" alt="">
          <h3>Member benefits</h3>
          <p>Discounts at partner hospitals and shops.</p>
          <a class="h-link" href="{{ route('membership') }}">Explore<img src="{{ asset('images/home2/arrow-link.svg') }}" width="18" height="18" alt=""></a>
        </article>
        <article class="h-tile h-tile-forums">
          <img class="h-3d" src="{{ asset('images/home2/icon3d-forums.webp') }}" width="72" height="72" alt="">
          <h3>Professional forums</h3>
          <p>Engineers, lawyers, bankers and more.</p>
          <a class="h-link" href="{{ route('programmes') }}">Explore<img src="{{ asset('images/home2/arrow-link.svg') }}" width="18" height="18" alt=""></a>
        </article>
        <article class="h-tile h-tile-events">
          <h3>Events &amp; reunions</h3>
          <p>6 gatherings this season</p>
          <a class="h-link h-link-white" href="#events">Explore<img src="{{ asset('images/home2/arrow-white.svg') }}" width="18" height="18" alt=""></a>
        </article>
      </div>
    </div>
  </div>
</section>
