@php
    $columns = [
        'About' => ['Who we are' => '#', 'Vision & mission' => '#', 'Executive committee' => '#', 'Constitution' => '#', 'Annual reports' => '#'],
        'Programmes' => ['Brotherhood & communication' => route('programmes'), 'Education & development' => route('programmes'), 'Welfare & national development' => route('programmes'), 'Blood donation network' => route('home').'#blood', 'Scholarships' => '#'],
        'Get involved' => ['Become a member' => route('membership'), 'Volunteer' => '#', 'Donate' => '#', 'Partner with us' => '#'],
        'Resources' => ['Notices' => '#', 'Events' => route('events'), 'Gallery' => route('home').'#gallery', 'News & press' => '#', 'FAQ' => '#'],
        'Members' => ['Member login' => '#', 'Member directory' => '#', 'University chapters' => '#'],
    ];
@endphp

{{--
  Site footer, used on every page through the layout: <x-site-footer />
  (Figma: PUBA-Website › Homepage v1 › Footer, 218:4188). Styles: resources/css/footer.css.
  The link columns are the $columns array below.
--}}
<footer class="footer" id="contact">
  <div class="wrap">
    <div class="foot-top">
      <div class="f-brand">
        <img src="{{ asset('images/footer/brand-logo.webp') }}" width="129.436" height="131" alt="PUBA">
        <p>A non-political, non-profit brotherhood of private university graduates, serving members and society for a better Bangladesh.</p>
      </div>
      <nav class="cols" aria-label="Footer">
        @foreach ($columns as $heading => $links)
          <div><h3>{{ $heading }}</h3><ul>
            @foreach ($links as $label => $href)
              <li><a href="{{ $href }}">{{ $label }}</a></li>
            @endforeach
          </ul></div>
        @endforeach
      </nav>
      <div class="f-contact">
        <a class="btn btn-white" href="{{ route('membership') }}">Become a member</a>
        <address>PUBA Secretariat<br>Dhaka, Bangladesh<br><a href="mailto:info@pubabd.org">info@pubabd.org</a></address>
        <div class="social">
          <a href="#" aria-label="Facebook"><img src="{{ asset('images/footer/icon-facebook.svg') }}" width="18" height="18" alt=""></a>
          <a href="#" aria-label="YouTube"><img src="{{ asset('images/footer/icon-youtube.svg') }}" width="18" height="18" alt=""></a>
          <a href="#" aria-label="LinkedIn"><img src="{{ asset('images/footer/icon-linkedin.svg') }}" width="18" height="18" alt=""></a>
        </div>
      </div>
    </div>
    <div class="mark" aria-hidden="true">
      <div class="mark-in">
        <img class="mark-icon" src="{{ asset('images/footer/mark-icon.svg') }}" width="225.144" height="227.87" alt="">
        <img class="mark-l1" src="{{ asset('images/footer/mark-line1.svg') }}" width="740.585" height="95.1137" alt="">
        <img class="mark-l2" src="{{ asset('images/footer/mark-line2.svg') }}" width="839.584" height="73.8908" alt="">
      </div>
    </div>
  </div>
  <div class="bottom"><div class="legal">
    <img class="rule" src="{{ asset('images/footer/divider.svg') }}" width="1463.2" height="245.6" alt="">
    <img class="shade" src="{{ asset('images/footer/divider-shade.png') }}" width="1448" height="17" alt="">
    <p>© {{ date('Y') }} Private University Brothers Association (PUBA). All rights reserved. PUBA is a non-political, non-profit organisation of private university graduates in Bangladesh.</p>
    <nav aria-label="Legal"><a href="#">Privacy policy</a><a href="#">Terms of use</a><a href="{{ route('contact') }}">Contact</a></nav>
  </div></div>
</footer>
