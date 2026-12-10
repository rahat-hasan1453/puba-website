{{--
  Reports: Figma About › Reports (219:4606).
  The PDFs don't exist yet, so the cards link to "#" (app.js stops those jumping to the top).
--}}
@php
    $reports = [
        ['big' => '§', 'title' => 'PUBA Constitution', 'size' => '1.2 MB', 'dark' => true],
        ['big' => '2025', 'title' => 'Annual report', 'size' => '4.8 MB'],
        ['big' => '2024', 'title' => 'Annual report', 'size' => '4.1 MB'],
        ['big' => '2023', 'title' => 'Annual report', 'size' => '3.6 MB'],
    ];
@endphp

<section class="wrap ap-reports" id="reports" aria-labelledby="reports-title">
  <div class="ap-head-row">
    <div class="ap-heading ap-tight">
      <p class="label">05 — Reports</p>
      <h2 id="reports-title">Governance, in the open</h2>
    </div>
    <p class="ap-note">Our constitution and annual reports, published for every member to read.</p>
  </div>

  <ul class="ap-docs">
    @foreach ($reports as $r)
      @php $dark = $r['dark'] ?? false; @endphp
      <li>
        <a @class(['ap-doc', 'ap-doc-dark' => $dark]) href="#" aria-label="Download {{ $r['title'] }}{{ $dark ? '' : ' '.$r['big'] }} (PDF, {{ $r['size'] }})">
          <span class="ap-doc-top">
            <span class="ap-tag">PDF</span>
            <img src="{{ asset('images/about-page/'.($dark ? 'icon-download-light.svg' : 'icon-download.svg')) }}" width="20" height="20" alt="">
          </span>
          <span class="ap-doc-big" aria-hidden="true">{{ $r['big'] }}</span>
          <span class="ap-doc-name"><b>{{ $r['title'] }}</b><small>PDF · {{ $r['size'] }}</small></span>
        </a>
      </li>
    @endforeach
  </ul>
</section>
