{{--
  Figma "Line icon" (monoline illustration), inlined from public/images/blood-support/
  so its strokes can animate: each path draws in (pathLength=1) when the icon scrolls
  into view, then the trailing arrow keeps nudging forward. See blood-support.css.
  Usage: @include('blood-support.line-icon', ['name' => 'icon-age'])
--}}
@php
    $svg = file_get_contents(public_path("images/blood-support/{$name}.svg"));
    $count = substr_count($svg, '<path ');
    $i = 0;
    $svg = preg_replace_callback('/<path /', function () use (&$i, $count) {
        $i++;
        $class = $i === $count ? ' class="arw"' : '';
        return '<path pathLength="1" style="--i:'.($i - 1).'"'.$class.' ';
    }, $svg);
    $svg = preg_replace('/<svg preserveAspectRatio="none" overflow="visible" style="display: block;"/', '<svg class="line-icon" aria-hidden="true" focusable="false"', $svg, 1);
@endphp
{!! $svg !!}
