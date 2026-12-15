{{-- Past events: photo albums (Figma 224:21959) --}}
<section class="ev-past" id="past" aria-labelledby="ev-past-title">
  <div class="wrap">
    <header class="ev-past-head">
      <div>
        <p class="eyebrow">Past events</p>
        <h2 id="ev-past-title">Catch up on what you missed</h2>
      </div>
      <a class="link" href="{{ route('gallery') }}">Open the gallery<svg class="icon" width="20" height="20" viewBox="0 0 20 20" stroke-width="1.5" aria-hidden="true"><path d="M17.5 13.333 13.333 9.167l-7.5 7.5M4.167 3.333h11.666c.92 0 1.667.747 1.667 1.667v10c0 .92-.746 1.667-1.667 1.667H4.167c-.92 0-1.667-.747-1.667-1.667V5c0-.92.746-1.667 1.667-1.667Zm5 5a1.667 1.667 0 1 1-3.334 0 1.667 1.667 0 0 1 3.334 0Z"/></svg></a>
    </header>
    <ul class="ev-albums">
      @foreach ($albums as $a)
        <li><a href="{{ route('gallery') }}">
          <span class="ph"><img src="{{ asset('images/events/'.$a['photo']) }}" alt="" loading="lazy"></span>
          <span class="ev-tag {{ $a['tone'] }}">{{ $a['tag'] }}</span>
          <b>{{ $a['title'] }}</b>
          <span class="m">{{ $a['meta'] }}</span>
        </a></li>
      @endforeach
    </ul>
  </div>
</section>
