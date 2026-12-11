<section class="prow red-t" id="welfare" aria-labelledby="pr3">
  <div class="wrap prow-in">
    <div class="photos">
      <img class="ph" src="{{ asset('images/programmes/community-day.webp') }}" alt="Members sharing lunch at a PUBA community day" loading="lazy">
      <img class="inset" src="{{ asset('images/programmes/welfare-meeting.webp') }}" alt="Members at a PUBA welfare meeting" loading="lazy">
      <span class="gtag"><svg class="icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 13.333S2.667 10.333 2.667 6.667A2.667 2.667 0 0 1 8 4.8a2.667 2.667 0 0 1 5.333 1.867C13.333 10.333 8 13.333 8 13.333Z"/></svg>Community day</span>
    </div>
    <div class="content">
      <svg class="art icon" width="160" height="64" viewBox="0 0 160 64" stroke-width="1.25" aria-hidden="true"><path d="M8 32h18M40 18l14 14-14 14-14-14 14-14ZM40 26v12M34 32h12M54 32h92M140 38l6-6-6-6M62 32c16 0 20-18 38-18h30M124 20l6-6-6-6M124 44l6 6-6 6"/><path d="M62 32c16 0 20 18 38 18h30" stroke-dasharray="3.2 4.1"/></svg>
      <div><p class="label">03 · Welfare &amp; national development</p><h2 id="pr3">Show up when it matters most</h2></div>
      <p class="desc">From a midnight blood request to long-term family support, members stand together — and serve the wider community too.</p>
      @include('programmes.initiatives', ['items' => [
        ['<path d="M20 12.5s5 5.417 5 9.167a5 5 0 0 1-10 0C15 17.917 20 12.5 20 12.5Z"/>', 'Blood donation network', '500+ donors on call.'],
        ['<path d="M20 26.667s-6.667-3.75-6.667-8.334A3.333 3.333 0 0 1 20 16a3.333 3.333 0 0 1 6.667 2.333c0 4.584-6.667 8.334-6.667 8.334Z"/>', 'Welfare fund', 'Support in times of hardship.'],
        ['<path d="M20 12.5 11.667 26.667h16.666L20 12.5ZM20 18.333v3.334M20 24.167h.008"/>', 'Emergency response', 'Fast help for members’ families.'],
        ['<path d="M15.833 19.167V15a1.25 1.25 0 0 1 2.5 0v4.167m0-.834V13.75a1.25 1.25 0 0 1 2.5 0v4.583-3.75a1.25 1.25 0 0 1 2.5 0V20m0-2.5a1.25 1.25 0 0 1 2.5 0v3.333a6.667 6.667 0 0 1-6.666 6.667h-.834a5 5 0 0 1-4.166-2.5l-2.084-3.333a1.25 1.25 0 0 1 2.084-1.25l1.666 2.083"/>', 'Community service', 'Drives and national initiatives.'],
      ]])
      {{-- /blood-support is built on its own branch; url() avoids depending on its route name here --}}
      @include('programmes.more-link', ['href' => url('/blood-support'), 'text' => 'How welfare support works'])
    </div>
  </div>
</section>
