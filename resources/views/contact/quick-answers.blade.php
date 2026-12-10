{{-- Quick answers: Figma Contact v3 › Quick answers (219:5041). Four cards, each one link. --}}
@php
    $answers = [
        ['icon' => 'icon-card', 'question' => 'How do I become a member?', 'link' => 'Membership guide', 'href' => route('membership')],
        ['icon' => 'icon-drop', 'question' => 'I need blood urgently', 'link' => 'Go to Blood support', 'href' => route('home').'#blood', 'urgent' => true],
        ['icon' => 'icon-calendar', 'question' => 'How do I register for an event?', 'link' => 'Browse events', 'href' => route('events')],
        // No partnerships page yet: open this page's form with the Partnerships topic chosen
        ['icon' => 'icon-brief', 'question' => 'Can my organisation partner with PUBA?', 'link' => 'Partnerships', 'href' => route('contact', ['topic' => 'partnerships']).'#send-message'],
    ];
@endphp

<section class="cp-quick" aria-labelledby="quick-title">
  <div class="wrap">
    <div class="cp-heading">
      <p class="eyebrow">Quick answers</p>
      <h2 class="cp-h2" id="quick-title">You might not need to write</h2>
    </div>

    <ul class="cp-answers">
      @foreach ($answers as $answer)
        <li>
          <a @class(['cp-answer', 'cp-urgent' => $answer['urgent'] ?? false]) href="{{ $answer['href'] }}">
            <div class="cp-answer-top">
              <span class="cp-tile"><img src="{{ asset('images/contact-page/'.$answer['icon'].'.svg') }}" width="24" height="24" alt=""></span>
              <h3>{{ $answer['question'] }}</h3>
            </div>
            <span class="cp-more">{{ $answer['link'] }}<img src="{{ asset('images/contact-page/'.(($answer['urgent'] ?? false) ? 'icon-arrow-right-red' : 'icon-arrow-right').'.svg') }}" width="18" height="18" alt=""></span>
          </a>
        </li>
      @endforeach
    </ul>
  </div>
</section>
