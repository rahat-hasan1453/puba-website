<section class="prow blue-t" id="education" aria-labelledby="pr2">
  <div class="wrap">
    <div class="prow-in boxed">
      <div class="content" data-draw>
        @include('programmes.icon-education')
        <div><p class="ptag">02 · Education &amp; professional development</p><h2 id="pr2">Grow your career with 2,000 colleagues</h2></div>
        <p class="desc">Professional forums, mentoring and scholarships turn our network into a career engine — for members and the next generation.</p>
        @include('programmes.initiatives', ['items' => [
          ['<path d="M11.667 17.5 20 13.333l8.333 4.167L20 21.667 11.667 17.5ZM15 19.167v4.166c2.5 1.667 7.5 1.667 10 0v-4.166M28.333 17.5v5"/>', 'Scholarships', 'For deserving students.'],
          ['<path d="M14.167 15.833h11.666c.92 0 1.667.747 1.667 1.667V25c0 .92-.746 1.667-1.667 1.667H14.167c-.92 0-1.667-.747-1.667-1.667v-7.5c0-.92.746-1.667 1.667-1.667ZM17.5 15.833v-1.666a1.667 1.667 0 0 1 1.667-1.667h1.666a1.667 1.667 0 0 1 1.667 1.667v1.666M12.5 20.833h15"/>', 'Professional forums', 'Connect by profession.'],
          ['<path d="M19.167 15.833a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM26.25 18.333a2.083 2.083 0 1 1-4.167 0 2.083 2.083 0 0 1 4.167 0ZM12.5 26.667a4.167 4.167 0 0 1 8.333 0M21.25 26.667a2.917 2.917 0 0 1 5.833 0"/>', 'Mentoring circles', 'Learn from senior members.'],
          ['<path d="m20 12.5 1.5 4.333 4.333 1.5-4.333 1.5L20 24.167l-1.5-4.334-4.333-1.5 4.333-1.5L20 12.5Z"/>', 'Skill workshops', 'Practical, member-led sessions.'],
        ]])
        @include('programmes.more-link', ['href' => route('events'), 'text' => 'Explore education programmes'])
      </div>
      <div class="photos right">
        <img class="ph" src="{{ asset('images/programmes/career-seminar.webp') }}" alt="Members listening to a speaker at a PUBA career seminar" loading="lazy">
        <img class="inset" src="{{ asset('images/programmes/professional-forum.webp') }}" alt="Members seated at a PUBA professional forum" loading="lazy">
        <span class="gtag"><svg class="icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M1.333 6 8 2.667 14.667 6 8 9.333 1.333 6ZM4 7.333v3.334c2 1.333 6 1.333 8 0V7.333M14.667 6v4"/></svg>Career seminar</span>
      </div>
    </div>
  </div>
</section>
