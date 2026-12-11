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
        {{-- TODO: point both links at the live PUBA Blood Support system --}}
        <form class="form" onsubmit="return false">
          <fieldset>
            <legend class="sr">Blood group</legend>
            <div class="groups">
              <label><input type="radio" name="group" value="A+">A+</label><label><input type="radio" name="group" value="A-">A−</label><label><input type="radio" name="group" value="B+">B+</label><label><input type="radio" name="group" value="B-">B−</label>
              <label><input type="radio" name="group" value="O+">O+</label><label><input type="radio" name="group" value="O-">O−</label><label><input type="radio" name="group" value="AB+">AB+</label><label><input type="radio" name="group" value="AB-">AB−</label>
            </div>
          </fieldset>
          <div class="two fields">
            <label>Country<input name="country" placeholder="Bangladesh" autocomplete="country-name"></label>
            <label>District / city<input name="city" placeholder="Dhaka" autocomplete="address-level2"></label>
          </div>
          <div class="two sends">
            <a class="btn btn-red" href="{{ route('blood-support') }}#register">Register as a donor <span aria-hidden="true">↗</span></a>
            <a class="btn btn-red-o" href="{{ route('blood-support') }}#register">Update details <span aria-hidden="true">↗</span></a>
          </div>
          <small>The live PUBA Blood Support system, opens in a new tab.</small>
        </form>
      </div>
    </section>

    <section class="progs" id="programmes">
      <p class="eyebrow">What we do</p>
      <h2>Three programmes, one purpose</h2>
      <div class="prog-grid">
        <article class="prog" style="background:#fff9eb">
          <svg viewBox="0 0 240 96" stroke="#8F5D05" aria-hidden="true"><path class="ln" pathLength="1" style="--d:0.00s;--t:0.35s" d="M12 48h57"/><circle class="pop" style="--d:0.3s" cx="78" cy="48" r="9"/><circle class="pop" style="--d:0.5s" cx="102" cy="27" r="9"/><circle class="pop" style="--d:0.5s" cx="102" cy="69" r="9"/><circle class="pop" style="--d:0.8s" cx="126" cy="48" r="9"/><path class="ln" pathLength="1" style="--d:0.45s;--t:0.2s" d="M84.75 42l10.5-9"/><path class="ln" pathLength="1" style="--d:0.45s;--t:0.2s" d="M84.75 54l10.5 9"/><path class="ln" pathLength="1" style="--d:0.70s;--t:0.2s" d="M102 36v24"/><path class="ln" pathLength="1" style="--d:0.75s;--t:0.2s" d="M108.75 33l10.5 9"/><path class="ln" pathLength="1" style="--d:0.75s;--t:0.2s" d="M108.75 63l10.5-9"/><path class="pop" style="--d:1.00s" d="M135 48h2.143"/><path class="pop" style="--d:1.07s" d="M142.857 48h4.286"/><path class="pop" style="--d:1.14s" d="M152.857 48h4.286"/><path class="pop" style="--d:1.21s" d="M162.857 48H165"/><path class="ln" pathLength="1" style="--d:1.25s;--t:0.3s" d="M174 48h51"/><path class="ln" pathLength="1" style="--d:1.50s;--t:0.15s" d="M225 48l-9-9"/><path class="ln" pathLength="1" style="--d:1.50s;--t:0.15s" d="M225 48l-9 9"/></svg>
          <h3>Brotherhood &amp;<br>communication</h3><p>Reunions, family gatherings and a member directory.</p><a href="#" aria-label="Learn more about Brotherhood and communication">Learn more →</a>
        </article>
        <article class="prog" style="background:#f2f6fd">
          <svg viewBox="0 0 240 96" stroke="#274887" aria-hidden="true"><path class="ln" pathLength="1" style="--d:0.00s;--t:0.45s" d="M36 33l18 18-18 18-18-18 18-18Z"/><path class="ln" pathLength="1" style="--d:0.35s;--t:0.2s" d="M28.5 51h15"/><path class="ln" pathLength="1" style="--d:0.50s;--t:0.12s" d="M43.5 51l-4.5-4.5"/><path class="ln" pathLength="1" style="--d:0.50s;--t:0.12s" d="M43.5 51l-4.5 4.5"/><path class="ln" pathLength="1" style="--d:0.50s;--t:0.17s" d="M54 51h27"/><path class="ln" pathLength="1" style="--d:0.67s;--t:0.17s" d="M81 51v-9h30"/><path class="ln" pathLength="1" style="--d:0.84s;--t:0.17s" d="M111 42v-9h30"/><path class="ln" pathLength="1" style="--d:1.01s;--t:0.17s" d="M141 33v-9h27"/><path class="ln" pathLength="1" style="--d:1.18s;--t:0.2s" d="M168 24h51"/><path class="ln" pathLength="1" style="--d:1.36s;--t:0.12s" d="M219 24l-9-9"/><path class="ln" pathLength="1" style="--d:1.36s;--t:0.12s" d="M219 24l-9 9"/><path class="pop" style="--d:0.60s" d="M66 78h2.443"/><path class="pop" style="--d:0.67s" d="M74.957 78h4.886"/><path class="pop" style="--d:0.74s" d="M86.357 78h4.886"/><path class="pop" style="--d:0.81s" d="M97.757 78h4.886"/><path class="pop" style="--d:0.88s" d="M109.157 78h4.886"/><path class="pop" style="--d:0.95s" d="M120.557 78h4.886"/><path class="pop" style="--d:1.02s" d="M131.957 78h4.886"/><path class="pop" style="--d:1.09s" d="M143.357 78h4.886"/><path class="pop" style="--d:1.16s" d="M154.757 78h4.886"/><path class="pop" style="--d:1.23s" d="M166.157 78h4.886"/><path class="pop" style="--d:1.30s" d="M177.557 78h2.443"/><path class="ln" pathLength="1" style="--d:0.75s;--t:0.18s" d="M81 72v12"/><path class="ln" pathLength="1" style="--d:0.95s;--t:0.18s" d="M111 72v12"/><path class="ln" pathLength="1" style="--d:1.15s;--t:0.18s" d="M141 72v12"/><path class="ln" pathLength="1" style="--d:1.35s;--t:0.18s" d="M171 72v12"/></svg>
          <h3>Education &amp;<br>Professional development</h3><p>Reunions, family gatherings and a member directory.</p><a href="#" aria-label="Learn more about Education and Professional development">Learn more →</a>
        </article>
        <article class="prog" style="background:#fdefef">
          <svg viewBox="0 0 240 96" stroke="#B91C1C" aria-hidden="true"><path class="ln" pathLength="1" style="--d:0.00s;--t:0.25s" d="M12 48h27"/><path class="ln" pathLength="1" style="--d:0.20s;--t:0.5s" d="M60 27l21 21-21 21-21-21 21-21Z"/><path class="ln" pathLength="1" style="--d:0.60s;--t:0.2s" d="M60 39v18"/><path class="ln" pathLength="1" style="--d:0.70s;--t:0.2s" d="M51 48h18"/><path class="ln" pathLength="1" style="--d:0.85s;--t:0.5s" d="M81 48h138"/><path class="ln" pathLength="1" style="--d:1.32s;--t:0.14s" d="M219 48l-9-9"/><path class="ln" pathLength="1" style="--d:1.32s;--t:0.14s" d="M219 48l-9 9"/><path class="ln" pathLength="1" style="--d:0.95s;--t:0.5s" d="M93 48c24 0 30-27 57-27h45"/><path class="ln" pathLength="1" style="--d:1.42s;--t:0.14s" d="M195 21l-9-9"/><path class="ln" pathLength="1" style="--d:1.42s;--t:0.14s" d="M195 21l-9 9"/><mask id="m-low" maskUnits="userSpaceOnUse" x="0" y="0" width="240" height="96"><path class="ln" pathLength="1" stroke="#fff" stroke-width="8" style="--d:1.05s;--t:.5s" d="M93 48c24 0 30 27 57 27h45"/></mask><path mask="url(#m-low)" stroke-dasharray="4.8 6.4" d="M93 48c24 0 30 27 57 27h45"/><path class="ln" pathLength="1" style="--d:1.52s;--t:0.14s" d="M195 75l-9-9"/><path class="ln" pathLength="1" style="--d:1.52s;--t:0.14s" d="M195 75l-9 9"/></svg>
          <h3>Welfare &amp;<br>National development</h3><p>Regular contact, networking and solidarity: reunions, family gatherings and a member directory.</p><a href="#" aria-label="Learn more about Welfare and National development">Learn more →</a>
        </article>
      </div>
    </section>
  </div>
</div>
