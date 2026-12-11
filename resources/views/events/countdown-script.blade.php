{{-- Hero countdown: live days / hours / minutes / seconds until the next event, once a second --}}
<script>
  (() => {
    const box = document.querySelector('[data-countdown]');
    if (!box) return;
    const start = new Date(box.dataset.countdown).getTime();
    const cells = Object.fromEntries([...box.querySelectorAll('[data-unit]')].map((b) => [b.dataset.unit, b]));
    const set = (key, n) => {
      const text = String(n).padStart(2, '0');
      if (cells[key].textContent !== text) cells[key].textContent = text;
    };
    let timer;
    const tick = () => {
      const left = Math.max(0, Math.floor((start - Date.now()) / 1000));
      set('d', Math.floor(left / 86400));
      set('h', Math.floor((left % 86400) / 3600));
      set('m', Math.floor((left % 3600) / 60));
      set('s', left % 60);
      if (left === 0) {
        box.querySelector('.ev-cd-label').textContent = 'Happening now';
        return;
      }
      // Line the next update up with the turn of the second
      timer = setTimeout(tick, 1000 - (Date.now() % 1000) + 10);
    };
    tick();
    // Background tabs throttle timers: catch up as soon as the page is visible again
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) { clearTimeout(timer); tick(); }
    });
  })();
</script>
