{{-- Full-size viewer. Without JavaScript the tiles simply open the image. --}}
<dialog class="gl-box" aria-label="Photo viewer">
  <img src="data:," alt="">
  <button type="button" data-step="-1" aria-label="Previous photo">‹</button>
  <button type="button" data-step="1" aria-label="Next photo">›</button>
  <button type="button" data-close aria-label="Close">×</button>
</dialog>
<script>
(() => {
  const box = document.querySelector('.gl-box');
  const links = [...document.querySelectorAll('a[data-lightbox]')];
  if (!box || !box.showModal) return;
  const img = box.querySelector('img');
  let at = 0;
  const show = (i) => {
    at = (i + links.length) % links.length;
    img.src = links[at].href;
    img.alt = links[at].querySelector('img').alt;
  };
  links.forEach((a, i) => a.addEventListener('click', (e) => {
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    show(i);
    box.showModal();
  }));
  box.addEventListener('click', (e) => {
    const b = e.target.closest('button');
    if (b?.dataset.step) show(at + Number(b.dataset.step));
    else if (b || e.target === box) box.close();
  });
  box.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') show(at - 1);
    if (e.key === 'ArrowRight') show(at + 1);
  });
})();
</script>
