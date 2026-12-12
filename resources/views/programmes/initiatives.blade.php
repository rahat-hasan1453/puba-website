{{-- List of initiative tiles: $items = [[svg path(s), title, text], ...] --}}
<ul class="inits">
  @foreach ($items as [$path, $title, $text])
    <li><svg class="icon" width="40" height="40" viewBox="0 0 40 40" stroke-width="1.25" aria-hidden="true">{!! $path !!}</svg><p><b>{{ $title }}</b>{{ $text }}</p></li>
  @endforeach
</ul>
