{{--
  Site header, used on every page through the layout (Figma: Site/Header v3, 123:3383).

    <x-site-header theme="dark" />   white text, for pages that open on a photo (the homepage)
    <x-site-header />                dark text on a light glass bar, for everything else

  A page picks its theme through the layout: <x-layouts.app header="dark">.
  Styles: resources/css/header.css. Mobile menu: resources/js/app.js.
--}}
@props(['theme' => 'light'])

@php
    $dark = $theme === 'dark';
    $nav = [
        ['About', route('about'), 'about'],
        ['Programmes', route('programmes'), 'programmes'],
        ['Events', route('events'), 'events'],
        ['Membership', route('membership'), 'membership'],
        ['Blood support', route('blood-support'), 'blood-support'],
        ['Contact', route('contact'), 'contact'],
    ];
@endphp

<header {{ $attributes->class(['header', 'header-dark' => $dark]) }}>
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}" aria-label="Private University Brothers Association, home">
      @if ($dark)
        <span class="logo-v3" aria-hidden="true">
          <img class="logo-mark" src="{{ asset('images/home2/logo-mark.svg') }}" width="39.523" height="40" alt="">
          <span class="logo-words">
            <span class="logo-line">
              <img src="{{ asset('images/home2/logo-line1.svg') }}" width="132.976" height="17.078" alt="">
              <img class="on-white" src="{{ asset('images/home2/logo-line1-navy.svg') }}" width="132.976" height="17.078" alt="">
            </span>
            <span class="logo-line">
              <img src="{{ asset('images/home2/logo-line2.svg') }}" width="150.752" height="13.267" alt="">
              <img class="on-white" src="{{ asset('images/home2/logo-line2-navy.svg') }}" width="150.752" height="13.267" alt="">
            </span>
          </span>
        </span>
      @else
        <img src="{{ asset('images/home/logo.webp') }}" width="201" height="40" alt="">
      @endif
    </a>

    <nav class="nav" id="nav" aria-label="Main">
      @foreach ($nav as [$label, $href, $route])
        <a href="{{ $href }}" @if ($route && request()->routeIs($route)) aria-current="page" @endif>
          @if ($label === 'Blood support')<img class="nav-dot" src="{{ asset('images/home2/nav-dot.svg') }}" width="8" height="8" alt="">@endif{{ $label }}
        </a>
      @endforeach
    </nav>

    <div class="actions">
      <a class="lang" href="#" lang="bn" hreflang="bn">
        @if ($dark)
          <img src="{{ asset('images/home2/icon-globe.svg') }}" width="18" height="18" alt="">
        @else
          <svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.5" aria-hidden="true"><circle cx="9" cy="9" r="7.5"/><path d="M9 1.5a11 11 0 0 0 0 15 11 11 0 0 0 0-15ZM1.5 9h15"/></svg>
        @endif
        বাংলা
      </a>
      <a class="login" href="#">Login</a>
      <a class="btn btn-navy" href="{{ route('membership') }}"><span class="btn-mark"><img src="{{ asset('images/home2/brand-mark.svg') }}" width="19.762" height="20" alt=""></span>Join PUBA</a>
    </div>

    <button class="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav"><svg class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
</header>
