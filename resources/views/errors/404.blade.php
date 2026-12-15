<x-layouts.app title="Page not found">
  <section class="wrap" style="padding-block:120px 160px;text-align:center">
    <p class="eyebrow">Error 404</p>
    <h1 style="font:400 clamp(32px,4vw,48px)/1.2 var(--display)">We couldn’t find that page</h1>
    <p style="margin:16px 0 32px;color:var(--slate)">It may have moved, or the address has a typo.</p>
    <a class="btn btn-navy" href="{{ route('home') }}">Back to the homepage</a>
  </section>
</x-layouts.app>
