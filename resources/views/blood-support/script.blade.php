{{--
  Page behaviour. Front-end states only: there is no backend yet, so the search
  form, requests, saves and notifications are not sent anywhere.
--}}
<script>
(function () {
  var calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

  // Line icons: draw in when they scroll into view (skipped with reduced motion)
  var page = document.querySelector('.bs');
  if (!calm && 'IntersectionObserver' in window) {
    page.classList.add('anim');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.6 });
    page.querySelectorAll('.line-icon').forEach(function (el) { io.observe(el); });
  }

  // Blood group: search chips and the "network today" cards stay in sync
  var form = document.getElementById('search');
  var cards = [].slice.call(document.querySelectorAll('.bs .gcards button'));
  function setGroup(g) {
    var r = form.querySelector('input[name=group][value="' + g + '"]');
    if (r) r.checked = true;
    cards.forEach(function (c) { c.setAttribute('aria-pressed', c.dataset.g === g); });
    document.querySelectorAll('.bs .grp').forEach(function (el) { el.textContent = g; });
  }
  form.addEventListener('change', function (e) { if (e.target.name === 'group') setGroup(e.target.value); });
  cards.forEach(function (c) { c.addEventListener('click', function () { setGroup(c.dataset.g); }); });

  // Search: front-end validation only (a blood group and a district are required)
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.reportValidity()) return;
    document.querySelector('#r-title .where').textContent = form.area.value + ', ' + form.district.value;
    document.getElementById('results').scrollIntoView({ behavior: calm ? 'auto' : 'smooth' });
  });

  // Filters: reset to the default selection, notify switch
  document.querySelector('.bs .reset').addEventListener('click', function () {
    document.querySelectorAll('.bs .filters input[type=checkbox]').forEach(function (i) { i.checked = i.dataset.def === '1'; });
  });
  var sw = document.querySelector('.bs .switch');
  sw.addEventListener('click', function () { sw.setAttribute('aria-checked', sw.getAttribute('aria-checked') !== 'true'); });

  // Donor actions
  document.querySelector('.bs .donors').addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) return;
    if (b.classList.contains('save') || b.classList.contains('notif')) {
      var on = b.getAttribute('aria-pressed') !== 'true';
      b.setAttribute('aria-pressed', on);
      b.textContent = b.classList.contains('save') ? (on ? 'Saved' : 'Save') : (on ? 'We’ll notify you' : 'Notify me');
    } else if (b.classList.contains('req')) {
      var done = !b.classList.contains('done');
      b.classList.toggle('done', done);
      b.lastChild.textContent = done ? 'Requested' : 'Request';
    }
  });

  // Pagination (static demo: highlights the chosen page)
  var pages = document.querySelector('.bs .pages');
  pages.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    pages.querySelectorAll('a').forEach(function (x) { x.removeAttribute('aria-current'); });
    a.setAttribute('aria-current', 'page');
  });
})();
</script>
