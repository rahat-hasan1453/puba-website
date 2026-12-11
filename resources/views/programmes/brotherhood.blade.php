<section class="prow gold-t" id="brotherhood" aria-labelledby="pr1">
  <div class="wrap prow-in">
    <div class="photos">
      <img class="ph" src="{{ asset('images/programmes/grand-reunion.webp') }}" alt="PUBA members together at the Grand Reunion 2025">
      <img class="inset" src="{{ asset('images/programmes/family-gathering.webp') }}" alt="Members sharing a meal at a family gathering" loading="lazy">
      <span class="gtag"><svg class="icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8.334 5.333a2.333 2.333 0 1 1-4.667 0 2.333 2.333 0 0 1 4.667 0ZM1.667 13.333a4.333 4.333 0 0 1 8.667 0M10.667 3a2.333 2.333 0 0 1 0 4.667M12 9.333a4.333 4.333 0 0 1 2.334 4"/></svg>Grand Reunion 2025</span>
    </div>
    <div class="content" data-draw>
      @include('programmes.icon-brotherhood')
      <div><p class="ptag">01 · Brotherhood &amp; communication</p><h2 id="pr1">Stay close to the people who shaped you</h2></div>
      <p class="desc">Reunions, family gatherings and a trusted member directory keep graduates from every campus connected long after convocation.</p>
      @include('programmes.initiatives', ['items' => [
        ['<path d="M20.416 16.667a2.917 2.917 0 1 1-5.833 0 2.917 2.917 0 0 1 5.833 0ZM12.083 26.667a5.417 5.417 0 0 1 10.833 0M23.333 13.75a2.917 2.917 0 0 1 0 5.833M25 21.667a5.417 5.417 0 0 1 2.916 5"/>', 'Grand reunions', 'Our biggest night of the year.'],
        ['<path d="M12.5 19.167 20 13.333l7.5 5.834M14.167 18.333v8.334h11.666v-8.334"/>', 'Family gatherings', 'Iftar, picnics and cultural evenings.'],
        ['<path d="M13.333 14.167A1.667 1.667 0 0 1 15 12.5h11.666v13.333H15a1.667 1.667 0 0 0-1.667 1.667V14.167ZM13.333 25.833V14.167M16.666 15.833h6.667"/>', 'Member directory', 'Find alumni by campus or batch.'],
        ['<path d="M27.5 20a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0ZM12.5 20h15M20 12.5a11.6 11.6 0 0 1 2.73 7.5A11.6 11.6 0 0 1 20 27.5a11.6 11.6 0 0 1-2.73-7.5A11.6 11.6 0 0 1 20 12.5Z"/>', 'University chapters', '40+ chapters, one network.'],
      ]])
      @include('programmes.more-link', ['href' => route('events'), 'text' => 'See upcoming gatherings'])
    </div>
  </div>
</section>
