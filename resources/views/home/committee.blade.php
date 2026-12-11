@php
    $people = [
        [
            'name' => 'Mehedi Hasan', 'role' => 'President', 'img' => 'leader-mehedi.webp',
            'heading' => 'It will be a - Mindfulness Community to build Bangladesh.',
            'message' => 'Dear alumni, welcome to the official website of PUBA. Our universities may differ, but we share one identity. We want to build an association where members are a source of strength for one another and step forward when society needs them. Let us take PUBA forward together.',
        ],
        // TODO: replace the two placeholder messages with the real ones
        [
            'name' => 'Hasan Md. Yousuf', 'role' => 'General Secretary', 'img' => 'leader-2.webp',
            'heading' => '[Placeholder heading: General Secretary]',
            'message' => '[Placeholder: Hasan Md. Yousuf’s message goes here. Aim for about 50 words, the same length as the President’s message, so the section keeps its height.]',
        ],
        [
            'name' => 'Abduj Zawad', 'role' => 'Organising Secretary', 'img' => 'leader-3.webp',
            'heading' => '[Placeholder heading: Organising Secretary]',
            'message' => '[Placeholder: Abduj Zawad’s message goes here. Aim for about 50 words, the same length as the President’s message, so the section keeps its height.]',
        ],
    ];
@endphp

{{-- Leadership messages (Figma 275:25533). Choosing a small photo swaps it into the large frame. --}}
<section class="h-committee">
  @include('home.committee-pattern')
  <div class="wide">
    <p class="label">Messages from the leadership</p>
    <h2>Words from our committee</h2>

    <div class="h-stage">
      @foreach ($people as $i => $p)
        <button type="button" class="h-person h-person-{{ $i }}" data-slot="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ $p['name'] }}, {{ $p['role'] }}: show message">
          <span class="ph"><img src="{{ asset('images/home2/'.$p['img']) }}" alt=""></span>
          <span class="cap-t"><span><b>{{ $p['name'] }}</b>{{ $p['role'] }}</span></span>
        </button>
      @endforeach
      <div class="h-messages" aria-live="polite">
        @foreach ($people as $i => $p)
          <blockquote @class(['h-message', 'on' => $i === 0])><strong>{{ $p['heading'] }}</strong>{{ $p['message'] }}</blockquote>
        @endforeach
      </div>
    </div>

    <div class="h-dots">
      @foreach ($people as $i => $p)
        <button type="button" aria-label="{{ $p['role'] }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"><i></i></button>
      @endforeach
    </div>
  </div>
</section>
