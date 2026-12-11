{{--
  Benefit line illustrations from Figma (Icon/Mission/Grow, Icon/Mission/Connect,
  Icon/Action/Give, Icon/Benefit/Digital card): 160x64, 1.25px monoline.
  Inline so they can draw themselves like the homepage programme icons:
  .ln strokes draw in order (--d delay, --t duration), .pop marks (the dashes) pop in.
  Geometry is Figma's, split into one path per stroke.
--}}
@php
    // Short dash marks along a horizontal line: [x1, x2] pairs at height $y, popping in from $start
    $dashes = fn (array $segments, float $y, float $start) => collect($segments)->map(
        fn ($s, $i) => ['d' => "M{$s[0]} {$y}H{$s[1]}", 'delay' => $start + $i * 0.06]
    );

    $icons = [
        'grow' => [
            'ln' => [
                ['M8 52H70', 0, .3],
                ['M40 52V30', .25, .2],
                ['M40 40C40 33 34 29 27 29C27 36 33 40 40 40Z', .4, .25],
                ['M40 34C40 26 47 22 54 22C54 30 47 34 40 34Z', .5, .25],
                ['M70 52C100 52 102 16 132 16H146', .55, .5],
                ['M140 22L146 16L140 10', 1.05, .15],
            ],
            'pop' => $dashes([[80, 81.5], [85.5, 88.5], [92.5, 95.5], [99.5, 102.5], [106.5, 109.5], [113.5, 116.5], [120.5, 123.5], [127.5, 130.5], [134.5, 137.5], [141.5, 144.5], [148.5, 150]], 52, .6),
        ],
        'connect' => [
            'ln' => [
                ['M16 16C16 18.2091 14.2091 20 12 20C9.79086 20 8 18.2091 8 16C8 13.7909 9.79086 12 12 12C14.2091 12 16 13.7909 16 16Z', 0, .25],
                ['M16 48C16 50.2091 14.2091 52 12 52C9.79086 52 8 50.2091 8 48C8 45.7909 9.79086 44 12 44C14.2091 44 16 45.7909 16 48Z', 0, .25],
                ['M16 16C38 16 40 32 60 32', .2, .35],
                ['M16 48C38 48 40 32 60 32', .2, .35],
                ['M76 32C76 36.4183 72.4183 40 68 40C63.5817 40 60 36.4183 60 32C60 27.5817 63.5817 24 68 24C72.4183 24 76 27.5817 76 32Z', .5, .3],
                ['M88 32C88 36.4183 84.4183 40 80 40C75.5817 40 72 36.4183 72 32C72 27.5817 75.5817 24 80 24C84.4183 24 88 27.5817 88 32Z', .6, .3],
                ['M116 32H150', 1.1, .3],
                ['M144 38L150 32L144 26', 1.35, .15],
            ],
            'pop' => $dashes([[93, 94.3571], [97.9762, 100.69], [104.31, 107.024], [110.643, 112]], 32, .85),
        ],
        'give' => [
            'ln' => [
                ['M60 30C52 25 50 20 52.5 17C55 14 59 15 60 18.5C61 15 65 14 67.5 17C70 20 68 25 60 30Z', 0, .4],
                ['M8 44H40', .15, .25],
                ['M40 44H80C80 52 72 56 60 56C48 56 40 52 40 44Z', .4, .4],
                ['M110 44H150', 1.05, .3],
                ['M144 50L150 44L144 38', 1.3, .15],
            ],
            'pop' => collect([['d' => 'M60 34V35.2', 'delay' => .35], ['d' => 'M60 38.8V40', 'delay' => .42]])
                ->concat($dashes([[86, 87.2857], [90.7143, 93.2857], [96.7143, 99.2857], [102.714, 104]], 44, .8)),
        ],
        'card' => [
            'ln' => [
                ['M8 32H40', 0, .25],
                ['M44 16H84C86.2091 16 88 17.7909 88 20V44C88 46.2091 86.2091 48 84 48H44C41.7909 48 40 46.2091 40 44V20C40 17.7909 41.7909 16 44 16Z', .2, .45],
                ['M48.5 23H54.5C55.3284 23 56 23.6716 56 24.5V28.5C56 29.3284 55.3284 30 54.5 30H48.5C47.6716 30 47 29.3284 47 28.5V24.5C47 23.6716 47.6716 23 48.5 23Z', .55, .2],
                ['M47 39H63', .65, .15],
                ['M68 39H80', .75, .12],
                ['M118 32H150', 1.1, .3],
                ['M144 38L150 32L144 26', 1.35, .15],
            ],
            'pop' => $dashes([[94, 95.2857], [98.7143, 101.286], [104.714, 107.286], [110.714, 112]], 32, .85),
        ],
    ];
    $icon = $icons[$name];
@endphp
<svg class="mp-line-icon" width="160" height="64" viewBox="0 0 160 64" fill="none" stroke="#FFC947" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  @foreach ($icon['ln'] as [$d, $delay, $time])
    <path class="ln" pathLength="1" style="--d:{{ $delay }}s;--t:{{ $time }}s" d="{{ $d }}"/>
  @endforeach
  @foreach ($icon['pop'] as $mark)
    <path class="pop" style="--d:{{ $mark['delay'] }}s" d="{{ $mark['d'] }}"/>
  @endforeach
</svg>
