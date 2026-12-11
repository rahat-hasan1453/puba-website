<section class="bnet" id="blood" aria-labelledby="bn-title">
  <div class="wrap">
    <div class="bnet-in">
      <div class="bnet-copy">
        <p class="label">PUBA blood support</p>
        <h2 id="bn-title">Blood Support, powered by members</h2>
        <p class="copy">Search donors by blood group and area, post an emergency request, or register yourself — the whole network sees it in minutes.</p>
        <div class="bnet-row">
          <a class="btn b-white" href="{{ url('/blood-support') }}"><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M9 2.25s4.5 4.875 4.5 8.25a4.5 4.5 0 0 1-9 0C4.5 7.125 9 2.25 9 2.25Z"/></svg>Find a blood donor</a>
          <a class="btn btn-glass b-glass" href="{{ url('/blood-support') }}#register">Register as a donor</a>
        </div>
      </div>
      <ul class="bgroups" aria-label="Find donors by blood group">
        @foreach (['A+', 'A−', 'B+', 'B−', 'O+', 'O−', 'AB+', 'AB−'] as $group)
          <li><a href="{{ url('/blood-support') }}"><b>{{ $group }}</b>Donors</a></li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
