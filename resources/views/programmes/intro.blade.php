@php
    $panels = [
        ['id' => 'brotherhood', 'img' => 'panel-brotherhood.webp', 'name' => 'Brotherhood & communication'],
        ['id' => 'education', 'img' => 'panel-education.webp', 'name' => 'Education & professional development'],
        ['id' => 'welfare', 'img' => 'career-seminar.webp', 'name' => 'Welfare & national development'],
    ];
@endphp
<section class="p-hero" aria-labelledby="p-title">
  <div class="wrap">
    <nav class="crumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><svg class="icon" width="16" height="16" viewBox="0 0 16 16" stroke-width="1.5" aria-hidden="true"><path d="M6 4l4 4-4 4"/></svg><span aria-current="page">Programmes</span></nav>
    <div class="p-intro">
      <h1 class="h64" id="p-title"><span>Three programmes.</span> <span class="blue">One brotherhood.</span></h1>
      <div class="p-side">
        <p>Everything PUBA does sits in one of three programmes — run by member volunteers, funded by member fees and open to every graduate.</p>
        <dl class="p-stats">
          <div><dt>3</dt><dd>programmes</dd></div>
          <div><dt>300+</dt><dd>volunteers</dd></div>
          <div><dt>40+</dt><dd>events a year</dd></div>
        </dl>
      </div>
    </div>
    <div class="panels">
      @foreach ($panels as $i => $panel)
        <a class="panel" href="#{{ $panel['id'] }}"><img src="{{ asset('images/programmes/'.$panel['img']) }}" alt=""><span class="pill">Programme {{ sprintf('%02d', $i + 1) }}</span><span class="sr">{{ $panel['name'] }}</span></a>
      @endforeach
    </div>
  </div>
</section>
