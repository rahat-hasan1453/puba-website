{{-- Every photo, then placeholders for the ones still to come --}}
<section class="gl-photos" aria-label="Photos">
  <div class="wrap">
    <ul class="gl-grid">
      @foreach ($photos as $p)
        <li @isset($p['span']) class="gl-{{ $p['span'] }}" @endisset>
          @isset($p['photo'])
            <a href="{{ asset('images/gallery/'.$p['photo']) }}" data-lightbox>
              <img src="{{ asset('images/gallery/'.$p['photo']) }}" alt="{{ $p['alt'] }}" loading="lazy">
            </a>
          @else
            <span class="gl-empty">
              <img src="{{ asset('images/home2/icon-image.svg') }}" width="32" height="32" alt="">
              Photo coming soon
            </span>
          @endisset
        </li>
      @endforeach
    </ul>
  </div>
</section>
