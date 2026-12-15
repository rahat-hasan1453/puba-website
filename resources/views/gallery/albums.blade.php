<section class="gl-albums-section" id="albums" aria-labelledby="gl-albums-title">
  <div class="wrap">
    <p class="eyebrow">Albums</p>
    <h2 id="gl-albums-title">Event by event</h2>
    <ul class="gl-albums">
      @foreach ($albums as $a)
        <li>
          <span class="ph"><img src="{{ asset('images/events/'.$a['photo']) }}" alt="" loading="lazy"></span>
          <span class="gl-tag {{ $a['tone'] }}">{{ $a['tag'] }}</span>
          <b>{{ $a['title'] }}</b>
          <span class="m">{{ $a['meta'] }}</span>
        </li>
      @endforeach
      @foreach ($coming as $a)
        <li>
          <span class="ph gl-empty"><img src="{{ asset('images/home2/icon-image.svg') }}" width="32" height="32" alt=""></span>
          <span class="gl-tag {{ $a['tone'] }}">{{ $a['tag'] }}</span>
          <b>{{ $a['title'] }}</b>
          <span class="m">Photos coming soon</span>
        </li>
      @endforeach
    </ul>
  </div>
</section>
