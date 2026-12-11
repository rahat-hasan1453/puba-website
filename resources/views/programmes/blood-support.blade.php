{{-- Blood Support band: same section as the homepage (styles in site.css, video loop in home.js). Figma 301:27490 --}}
<div class="what">
  <div class="wide">
    <section class="blood" id="blood">
      {{-- Background video (public/videos/puba-blood.mp4). Two copies cross-fade so the loop has no visible cut; the still image shows until it plays. --}}
      @foreach ([1, 2] as $copy)
        <video class="blood-video" src="{{ asset('videos/puba-blood.mp4') }}" muted playsinline preload="auto" aria-hidden="true" tabindex="-1"></video>
      @endforeach
      <div class="blood-in">
        <div>
          <p class="label">PUBA Blood Support</p>
          <h2>Need blood?<br>Our members are ready.</h2>
          <p class="copy">Register as a donor or update your details. Searching donors by group and area, and emergency requests, will follow later with privacy safeguards.</p>
        </div>
        <form class="form" onsubmit="return false">
          <fieldset>
            <legend class="sr">Blood group</legend>
            <div class="groups">
              @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                <label><input type="radio" name="group" value="{{ $group }}">{{ str_replace('-', '−', $group) }}</label>
              @endforeach
            </div>
          </fieldset>
          <div class="two fields">
            <label>Country<input name="country" placeholder="Bangladesh" autocomplete="country-name"></label>
            <label>District / city<input name="city" placeholder="Dhaka" autocomplete="address-level2"></label>
          </div>
          <div class="two sends">
            {{-- /blood-support is built on its own branch; url() avoids depending on its route name here --}}
            <a class="btn btn-red" href="{{ url('/blood-support') }}#register">Register as a donor <span aria-hidden="true">↗</span></a>
            <a class="btn btn-red-o" href="{{ url('/blood-support') }}">Update details <span aria-hidden="true">↗</span></a>
          </div>
          <small>The live PUBA Blood Support system, opens in a new tab.</small>
        </form>
      </div>
    </section>
  </div>
</div>
