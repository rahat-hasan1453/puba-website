{{-- Overlapping member avatars before a "… going" count --}}
<span class="ev-faces" aria-hidden="true">
  @foreach (range(1, $count) as $i)
    <img src="{{ asset("images/events/face-$i.webp") }}" width="28" height="28" alt="" loading="lazy">
  @endforeach
</span>
