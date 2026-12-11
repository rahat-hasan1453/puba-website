{{-- Hero: live status, urgent requests and the donor search form (front-end only, no backend yet). --}}
<section class="b-hero" aria-labelledby="b-title" style="--bs-texture:url({{ asset('images/blood-support/hero-texture.webp') }})">
  <span class="glow" data-bleed aria-hidden="true"></span>
  <div class="wrap">
    <div class="b-top">
      <div class="b-copy">
        <p class="live"><span class="dot" aria-hidden="true"></span>Donor network live · 24/7</p>
        <h1 class="h64" id="b-title"><span>Find a donor.</span> <span class="pink">Save a life.</span></h1>
        <p class="lede">500+ verified PUBA members ready to donate — search by blood group and district, or post an urgent request to every matching donor at once.</p>
        <a class="hotline" href="tel:+8801">
          <span class="ph"><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3.75 3h3l1.5 3.75-1.875 1.125a8.25 8.25 0 0 0 3.75 3.75l1.125-1.875 3.75 1.5v3a.75.75 0 0 1-.75.75A12 12 0 0 1 3 3.75.75.75 0 0 1 3.75 3Z"/></svg></span>
          <span><small>Emergency hotline</small><b>+880 1XXX-XXXXXX</b></span>
        </a>
      </div>
      <aside class="live-box" aria-labelledby="urgent-title">
        <div class="lb-head"><h2 id="urgent-title">Urgent requests</h2><span>Updated just now</span></div>
        <ul>
          <li><a href="#"><span class="g">O−</span><span class="t"><b>Square Hospital, Panthapath</b>2 bags · 12 min ago</span><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3.75 9h10.5M9.75 13.5 14.25 9 9.75 4.5"/></svg></a></li>
          <li><a href="#"><span class="g">B+</span><span class="t"><b>Dhaka Medical College</b>1 bag · 38 min ago</span><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3.75 9h10.5M9.75 13.5 14.25 9 9.75 4.5"/></svg></a></li>
          <li><a href="#"><span class="g">AB−</span><span class="t"><b>Chattogram Medical</b>3 bags · 1 hr ago</span><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3.75 9h10.5M9.75 13.5 14.25 9 9.75 4.5"/></svg></a></li>
        </ul>
      </aside>
    </div>
    <form class="search" id="search" action="#results" aria-labelledby="s-title">
      <div class="s-head">
        <h2 id="s-title">Search the donor network</h2>
        <p><svg class="icon" width="14" height="14" viewBox="0 0 14 14" stroke-width=".875" aria-hidden="true"><path d="M4.083 6.125h5.834c.644 0 1.166.522 1.166 1.167v3.5c0 .644-.522 1.166-1.166 1.166H4.083a1.167 1.167 0 0 1-1.166-1.166v-3.5c0-.645.522-1.167 1.166-1.167ZM4.667 6.125v-1.75a2.333 2.333 0 0 1 4.666 0v1.75"/></svg>Donor phone numbers are shared only after they accept</p>
      </div>
      <div class="s-row">
        <div class="s-groups" role="radiogroup" aria-labelledby="g-lab">
          <p class="flab" id="g-lab">Blood group</p>
          <div class="chips">
            <label><input type="radio" name="group" value="A+" required><span>A+</span></label>
            <label><input type="radio" name="group" value="A−"><span>A−</span></label>
            <label><input type="radio" name="group" value="B+" checked><span>B+</span></label>
            <label><input type="radio" name="group" value="B−"><span>B−</span></label>
            <label><input type="radio" name="group" value="O+"><span>O+</span></label>
            <label><input type="radio" name="group" value="O−"><span>O−</span></label>
            <label><input type="radio" name="group" value="AB+"><span>AB+</span></label>
            <label><input type="radio" name="group" value="AB−"><span>AB−</span></label>
          </div>
        </div>
        <div class="s-field">
          <label for="district">District</label>
          <div class="sel"><svg class="icon lead" width="18" height="18" aria-hidden="true"><use href="#b-pin"/></svg><select id="district" name="district" required><option>Dhaka</option><option>Chattogram</option><option>Sylhet</option><option>Rajshahi</option><option>Khulna</option><option>Barishal</option><option>Rangpur</option><option>Mymensingh</option></select><svg class="icon chev" width="18" height="18" aria-hidden="true"><use href="#b-down"/></svg></div>
        </div>
        <div class="s-field">
          <label for="area">Area</label>
          <div class="sel"><svg class="icon lead" width="18" height="18" aria-hidden="true"><use href="#b-pin"/></svg><select id="area" name="area"><option>Dhanmondi</option><option>Gulshan</option><option>Banani</option><option>Mirpur</option><option>Uttara</option><option>Mohammadpur</option><option>Motijheel</option></select><svg class="icon chev" width="18" height="18" aria-hidden="true"><use href="#b-down"/></svg></div>
        </div>
        <div class="s-field">
          <label for="when">Needed by</label>
          <div class="sel"><svg class="icon lead" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M15.375 9a6.375 6.375 0 1 1-12.75 0 6.375 6.375 0 0 1 12.75 0Z"/><path d="M9 5.625V9l2.25 1.5"/></svg><select id="when" name="when"><option>Today</option><option>Tomorrow</option><option>This week</option></select><svg class="icon chev" width="18" height="18" aria-hidden="true"><use href="#b-down"/></svg></div>
        </div>
        <div class="s-go"><button class="btn b-red" type="submit"><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M13.125 8.25a4.875 4.875 0 1 1-9.75 0 4.875 4.875 0 0 1 9.75 0ZM15 15l-3.15-3.15"/></svg>Search donors</button></div>
      </div>
    </form>
  </div>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="b-pin" viewBox="0 0 18 18"><path stroke-width="1.125" d="M9 15.75s-4.875-4.65-4.875-8.25a4.875 4.875 0 0 1 9.75 0c0 3.6-4.875 8.25-4.875 8.25Z"/><path stroke-width="1.125" d="M10.725 7.5a1.725 1.725 0 1 1-3.45 0 1.725 1.725 0 0 1 3.45 0Z"/></symbol>
    <symbol id="b-down" viewBox="0 0 18 18"><path stroke-width="1.125" d="M4.5 6.75 9 11.25l4.5-4.5"/></symbol>
    <symbol id="b-user" viewBox="0 0 15 15"><path stroke-width=".9375" d="M10 5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM2.813 12.813a4.688 4.688 0 0 1 9.375 0"/></symbol>
    <symbol id="b-loc" viewBox="0 0 15 15"><path stroke-width=".9375" d="M7.5 13.125S3.438 9.25 3.438 6.25a4.063 4.063 0 0 1 8.124 0c0 3-4.062 6.875-4.062 6.875Z"/><path stroke-width=".9375" d="M8.938 6.25a1.438 1.438 0 1 1-2.876 0 1.438 1.438 0 0 1 2.876 0Z"/></symbol>
    <symbol id="b-drop15" viewBox="0 0 15 15"><path stroke-width=".9375" d="M7.5 1.875s3.75 4.063 3.75 6.875a3.75 3.75 0 0 1-7.5 0c0-2.812 3.75-6.875 3.75-6.875Z"/></symbol>
    <symbol id="b-drop" viewBox="0 0 18 18"><path stroke-width="1.125" d="M9 2.25s4.5 4.875 4.5 8.25a4.5 4.5 0 0 1-9 0C4.5 7.125 9 2.25 9 2.25Z"/></symbol>
    <symbol id="b-shield" viewBox="0 0 12 12"><path stroke-width=".75" d="M6 1.5 2.25 3v3c0 2.25 1.6 3.9 3.75 4.5 2.15-.6 3.75-2.25 3.75-4.5V3L6 1.5ZM4.5 6l1 1 2-2"/></symbol>
  </svg>
</section>
