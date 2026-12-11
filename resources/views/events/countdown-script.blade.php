{{-- Hero countdown: update days / hours / minutes until the next event every 15 seconds --}}
<script>
  (() => {
    const box = document.querySelector('[data-countdown]');
    if (!box) return;
    const start = new Date(box.dataset.countdown).getTime();
    const pad = (n) => String(n).padStart(2, '0');
    const tick = () => {
      const left = Math.max(0, Math.floor((start - Date.now()) / 60000));
      box.querySelector('[data-unit=d]').textContent = pad(Math.floor(left / 1440));
      box.querySelector('[data-unit=h]').textContent = pad(Math.floor((left % 1440) / 60));
      box.querySelector('[data-unit=m]').textContent = pad(left % 60);
      if (start <= Date.now()) {
        box.querySelector('.ev-cd-label').textContent = 'Happening now';
        clearInterval(timer);
      }
    };
    const timer = setInterval(tick, 15000);
    tick();
  })();
</script>
