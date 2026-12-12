{{-- Results: filters and the donor list. Placeholder donors until a backend exists. --}}
<section class="results" id="results" aria-labelledby="r-title">
  <div class="wrap">
    <aside class="filters" aria-label="Filter donors">
      <div class="f-in">
        <div class="f-head"><h2><svg class="icon" width="18" height="18" viewBox="0 0 18 18" stroke-width="1.125" aria-hidden="true"><path d="M3 4.5h12M5.25 9h7.5M7.5 13.5h3"/></svg>Filters</h2><button type="button" class="reset">Reset</button></div>
        <div class="fg" role="group" aria-labelledby="fg0"><p class="label" id="fg0">Availability</p>
          <label class="ck"><input type="checkbox" checked data-def="1"><span class="box" aria-hidden="true"></span>Available now<small>96</small></label>
          <label class="ck"><input type="checkbox" data-def="0"><span class="box" aria-hidden="true"></span>Donated recently<small>42</small></label>
        </div>
        <div class="fg" role="group" aria-labelledby="fg1"><p class="label" id="fg1">Distance</p>
          <label class="ck"><input type="checkbox" data-def="0"><span class="box" aria-hidden="true"></span>Within 5 km</label>
          <label class="ck"><input type="checkbox" checked data-def="1"><span class="box" aria-hidden="true"></span>Same area</label>
          <label class="ck"><input type="checkbox" data-def="0"><span class="box" aria-hidden="true"></span>Anywhere in district</label>
        </div>
        <div class="fg" role="group" aria-labelledby="fg2"><p class="label" id="fg2">Donor</p>
          <label class="ck"><input type="checkbox" checked data-def="1"><span class="box" aria-hidden="true"></span>Verified members only</label>
          <label class="ck"><input type="checkbox" data-def="0"><span class="box" aria-hidden="true"></span>Willing to travel</label>
        </div>
      </div>
      <div class="notify"><p><b>Notify all matches</b>Send your request to every donor shown</p><button type="button" class="switch" role="switch" aria-checked="true" aria-label="Notify all matches"><span></span></button></div>
    </aside>
    <div class="list">
      <div class="l-head">
        <div><h2 id="r-title"><span class="n">48</span> <span class="grp">B+</span> donors in <span class="where">Dhanmondi, Dhaka</span></h2><p>Sorted by availability and distance</p></div>
        <div class="sort"><label class="sr" for="sort">Sort donors</label><select id="sort"><option>Sort: Nearest</option><option>Sort: Newest</option></select><svg class="icon" width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg></div>
      </div>
      <ul class="donors">
        <li class="donor">
          <span class="av grp">B+</span>
          <div class="d-info"><p class="d-name">Name Surname <span class="ver"><svg class="icon" width="12" height="12"><use href="#b-shield"/></svg>Verified</span></p>
            <ul class="d-meta"><li><svg class="icon" width="15" height="15"><use href="#b-user"/></svg>Graduate · Batch 2016</li><li><svg class="icon" width="15" height="15"><use href="#b-loc"/></svg>Dhanmondi 27 · 1.2 km</li><li><svg class="icon" width="15" height="15"><use href="#b-drop15"/></svg>Last donated 5 months ago</li></ul></div>
          <span class="st ok">Available</span>
          <div class="d-act"><button type="button" class="btn b-out save" aria-pressed="false">Save</button><button type="button" class="btn b-red req"><svg class="icon" width="18" height="18"><use href="#b-drop"/></svg>Request</button></div>
        </li>
        <li class="donor">
          <span class="av grp">B+</span>
          <div class="d-info"><p class="d-name">Name Surname <span class="ver"><svg class="icon" width="12" height="12"><use href="#b-shield"/></svg>Verified</span></p>
            <ul class="d-meta"><li><svg class="icon" width="15" height="15"><use href="#b-user"/></svg>Graduate · Batch 2019</li><li><svg class="icon" width="15" height="15"><use href="#b-loc"/></svg>Jigatola · 2.0 km</li><li><svg class="icon" width="15" height="15"><use href="#b-drop15"/></svg>Last donated 7 months ago</li></ul></div>
          <span class="st ok">Available</span>
          <div class="d-act"><button type="button" class="btn b-out save" aria-pressed="false">Save</button><button type="button" class="btn b-red req"><svg class="icon" width="18" height="18"><use href="#b-drop"/></svg>Request</button></div>
        </li>
        <li class="donor">
          <span class="av grp">B+</span>
          <div class="d-info"><p class="d-name">Name Surname <span class="ver"><svg class="icon" width="12" height="12"><use href="#b-shield"/></svg>Verified</span></p>
            <ul class="d-meta"><li><svg class="icon" width="15" height="15"><use href="#b-user"/></svg>Graduate · Batch 2014</li><li><svg class="icon" width="15" height="15"><use href="#b-loc"/></svg>Kalabagan · 2.6 km</li><li><svg class="icon" width="15" height="15"><use href="#b-drop15"/></svg>Last donated 4 months ago</li></ul></div>
          <span class="st ok">Available</span>
          <div class="d-act"><button type="button" class="btn b-out save" aria-pressed="false">Save</button><button type="button" class="btn b-red req"><svg class="icon" width="18" height="18"><use href="#b-drop"/></svg>Request</button></div>
        </li>
        <li class="donor off">
          <span class="av grp">B+</span>
          <div class="d-info"><p class="d-name">Name Surname <span class="ver"><svg class="icon" width="12" height="12"><use href="#b-shield"/></svg>Verified</span></p>
            <ul class="d-meta"><li><svg class="icon" width="15" height="15"><use href="#b-user"/></svg>Graduate · Batch 2021</li><li><svg class="icon" width="15" height="15"><use href="#b-loc"/></svg>Shankar · 3.1 km</li><li><svg class="icon" width="15" height="15"><use href="#b-drop15"/></svg>Last donated 2 months ago</li></ul></div>
          <span class="st">Available in 2 mo</span>
          <div class="d-act"><button type="button" class="btn b-out save" aria-pressed="false">Save</button><button type="button" class="btn b-out notif" aria-pressed="false">Notify me</button></div>
        </li>
        <li class="donor">
          <span class="av grp">B+</span>
          <div class="d-info"><p class="d-name">Name Surname <span class="ver"><svg class="icon" width="12" height="12"><use href="#b-shield"/></svg>Verified</span></p>
            <ul class="d-meta"><li><svg class="icon" width="15" height="15"><use href="#b-user"/></svg>Graduate · Batch 2012</li><li><svg class="icon" width="15" height="15"><use href="#b-loc"/></svg>Lalmatia · 3.4 km</li><li><svg class="icon" width="15" height="15"><use href="#b-drop15"/></svg>Last donated 11 months ago</li></ul></div>
          <span class="st ok">Available</span>
          <div class="d-act"><button type="button" class="btn b-out save" aria-pressed="false">Save</button><button type="button" class="btn b-red req"><svg class="icon" width="18" height="18"><use href="#b-drop"/></svg>Request</button></div>
        </li>
      </ul>
      <nav class="pages" aria-label="Donor list pages">
        <a href="#results" aria-current="page">1</a><a href="#results">2</a><a href="#results">3</a><span aria-hidden="true">…</span><a href="#results">10</a>
      </nav>
    </div>
  </div>
</section>
