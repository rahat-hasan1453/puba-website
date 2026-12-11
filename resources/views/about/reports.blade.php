{{-- Reports: Figma 219:4606 --}}
@php
    $reports = [
        ['big' => '§', 'name' => 'PUBA Constitution', 'size' => '1.2 MB', 'dark' => true],
        ['big' => '2025', 'name' => 'Annual report', 'size' => '4.8 MB'],
        ['big' => '2024', 'name' => 'Annual report', 'size' => '4.1 MB'],
        ['big' => '2023', 'name' => 'Annual report', 'size' => '3.6 MB'],
    ];
@endphp

<section class="ab-reports" id="reports">
  <div class="wrap">
    <div class="ab-sec-head">
      <div><p class="eyebrow ab-gold">Reports</p><h2>Governance, in the open</h2></div>
      <p>Our constitution and annual reports, published for every member to read.</p>
    </div>
    <div class="ab-report-row">
      @foreach ($reports as $r)
        @php $dark = $r['dark'] ?? false; @endphp
        <a @class(['ab-report', 'dark' => $dark]) href="#">
          <span class="ab-r-top"><span class="ab-pdf">PDF</span><img src="{{ asset('images/about-page/'.($dark ? 'icon-download-white.svg' : 'icon-download.svg')) }}" width="20" height="20" alt=""></span>
          <span class="ab-big">{{ $r['big'] }}</span>
          <span class="ab-r-name"><b>{{ $r['name'] }}</b><small>PDF · {{ $r['size'] }}</small></span>
        </a>
      @endforeach
    </div>
  </div>
</section>
