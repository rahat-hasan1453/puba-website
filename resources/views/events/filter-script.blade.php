{{-- Upcoming events: show only the cards in the chosen category --}}
<script>
  (() => {
    const filters = document.querySelector('.ev-filters');
    if (!filters) return;
    const cards = document.querySelectorAll('.ev-card');
    const none = document.querySelector('.ev-none');
    const show = (f) => {
      let shown = 0;
      filters.querySelectorAll('button').forEach((b) => b.setAttribute('aria-pressed', b.dataset.f === f));
      cards.forEach((c) => { const on = f === 'all' || c.dataset.cat === f; c.hidden = !on; if (on) shown++; });
      none.hidden = shown > 0;
    };
    filters.addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) show(b.dataset.f); });
    none.querySelector('[data-reset]').addEventListener('click', () => { show('all'); filters.querySelector('button').focus(); });
  })();
</script>
