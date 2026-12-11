@php
    $nav = ['about' => 'About', 'membership' => 'Membership', 'programmes' => 'Programmes', 'events' => 'Events', 'contact' => 'Contact'];
    // Pages whose hero is dark pass header="dark" to <x-layouts.app>: white nav text and the white
    // wordmark from Figma Site/Header v3 (dark), drawn as the mark plus the two lines of the name
    $dark = isset($attributes) && $attributes->get('header') === 'dark';
@endphp

<header @class(['header', 'header-dark' => $dark])>
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}">@if ($dark)<span class="logo-light" role="img" aria-label="Private University Brothers Association, home"><img class="logo-mark" src="{{ asset('images/membership-page/logo-light-mark.svg') }}" width="39.5231" height="40" alt=""><span><img class="logo-l1" src="{{ asset('images/membership-page/logo-light-line1.svg') }}" width="132.976" height="17.0782" alt=""><img class="logo-l2" src="{{ asset('images/membership-page/logo-light-line2.svg') }}" width="150.752" height="13.2669" alt=""></span></span>@else<img src="{{ asset('images/home/logo.webp') }}" width="201" height="40" alt="Private University Brothers Association, home">@endif</a>
    <nav class="nav" id="nav" aria-label="Main">
      @foreach ($nav as $route => $label)
        <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="actions">
      <a class="lang" href="#" lang="bn" hreflang="bn"><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.5" aria-hidden="true"><circle cx="9" cy="9" r="7.5"/><path d="M9 1.5a11 11 0 0 0 0 15 11 11 0 0 0 0-15ZM1.5 9h15"/></svg>বাংলা</a>
      <a class="login" href="#">Login</a>
      <a class="btn btn-navy" href="{{ route('membership') }}"><img class="cap" src="{{ asset('images/home/cap-icon.webp') }}" alt="">Join PUBA</a>
    </div>
    <button class="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav"><svg class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
</header>
