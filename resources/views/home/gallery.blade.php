{{-- Gallery: every photo in public/images/gallery, sized close to its own shape. Drag or scroll sideways. --}}
@php
    // [file, width, height, alt]
    $photos = [
        ['photo-10.webp', 507, 380, 'Members speaking at the 3rd Reunion podium'],
        ['photo-05.webp', 345, 460, 'A member casting a vote at a PUBA election'],
        ['photo-09.webp', 569, 320, 'Members sharing a meal at a reunion'],
        ['photo-02.webp', 533, 400, 'Group photo of PUBA members in a banquet hall'],
        ['photo-13.webp', 639, 300, 'Members gathered under a tent at an outdoor event'],
        ['photo-16.webp', 560, 420, 'Three members seated side by side at a gathering'],
        ['photo-06.webp', 453, 340, 'Members seated at tables in a large hall'],
        ['photo-17.webp', 345, 460, 'A member at the ballot box during a PUBA vote'],
        ['photo-14.webp', 640, 320, 'Large group photo of members at an indoor event'],
        ['photo-03.webp', 533, 400, 'PUBA members gathered for a group photo under the chandeliers'],
        ['photo-11.webp', 604, 340, 'Members seated at an indoor gathering'],
        ['photo-12.webp', 587, 440, 'Members standing by the podium at a PUBA event'],
        ['photo-08.webp', 640, 300, 'Members gathered at the stage of a PUBA event'],
        ['photo-07.webp', 533, 400, 'Group photo of members at a PUBA gathering'],
        ['photo-04.webp', 567, 320, 'Members posing together in front of a green backdrop'],
        ['photo-15.webp', 560, 420, 'Members posing for a group photo in a banquet hall'],
        ['photo-01.webp', 480, 360, 'Members seated together in a decorated banquet hall'],
    ];
@endphp

<section class="gallery" id="gallery">
  <p class="eyebrow">Our moments</p>
  <h2>Faces of the brotherhood</h2>
  <div class="strip" tabindex="0" role="group" aria-label="Photo gallery, scroll sideways">
    @foreach ($photos as [$file, $w, $h, $alt])
      <img style="--w:{{ $w }}px;--h:{{ $h }}px" src="{{ asset('images/gallery/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $alt }}" loading="lazy" decoding="async">
    @endforeach
  </div>
  <a class="btn btn-glass" href="#gallery">Open the gallery</a>
</section>
