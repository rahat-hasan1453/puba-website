@php
    $steps = [
        ['icon' => 'step-user.svg', 'title' => 'Check eligibility', 'text' => 'Graduated from a UGC-approved private university? You’re eligible.', 'time' => '1 min'],
        ['icon' => 'step-send.svg', 'title' => 'Apply online', 'text' => 'Fill in your details and upload your certificate or transcript.', 'time' => '5 min'],
        ['icon' => 'step-shield.svg', 'title' => 'Verification', 'text' => 'The secretariat verifies your graduation within 7 working days.', 'time' => 'Up to 7 days'],
        ['icon' => 'step-card.svg', 'title' => 'Pay & get your card', 'text' => 'Pay the fee online and your digital member card is issued instantly.', 'time' => '2 min'],
    ];
    $ready = [
        ['icon' => 'need-image.svg', 'label' => 'A recent photo'],
        ['icon' => 'need-book.svg', 'label' => 'Graduation certificate or transcript'],
        ['icon' => 'step-card.svg', 'label' => 'NID or passport number'],
        ['icon' => 'need-phone.svg', 'label' => 'An active mobile number'],
    ];
    $img = fn ($file) => asset('images/membership-page/'.$file);
@endphp

{{-- How to join: Figma Membership › How to join (219:13349). Four-step stepper, then what to have ready. --}}
<section class="mp-join" id="how-to-join" aria-labelledby="mp-join-title">
  <div class="wrap">
    <div class="mp-head-row">
      <div class="mp-head">
        <p class="eyebrow">How to join</p>
        <h2 id="mp-join-title">Four steps. About ten minutes.</h2>
        <p>Membership is open to graduates of any UGC-approved private university in Bangladesh.</p>
      </div>
      <a class="link mp-link" href="#faq-eligibility">Check eligibility<img class="icon" src="{{ $img('icon-arrow-right.svg') }}" width="20" height="20" alt=""></a>
    </div>

    <ol class="mp-steps">
      @foreach ($steps as $step)
        <li class="mp-step">
          <div class="mp-step-top"><span class="mp-num">{{ $loop->iteration }}</span><i></i></div>
          <div class="mp-step-body">
            <h3><img src="{{ $img($step['icon']) }}" width="20" height="20" alt="">{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
            <p class="mp-time"><img src="{{ $img('step-clock.svg') }}" width="14" height="14" alt=""><span class="sr">Takes </span>{{ $step['time'] }}</p>
          </div>
        </li>
      @endforeach
    </ol>

    <div class="mp-ready">
      <h3>Have these ready:</h3>
      <ul>
        @foreach ($ready as $item)
          <li><img src="{{ $img($item['icon']) }}" width="20" height="20" alt="">{{ $item['label'] }}</li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
