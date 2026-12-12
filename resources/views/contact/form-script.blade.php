{{-- Message form: live character count, select colour, and gentle validation. Nothing is sent yet. --}}
<script>
(() => {
  const form = document.querySelector('.contact .msg');
  if (!form) return;
  const msg = form.querySelector('#f-msg');
  const count = form.querySelector('#f-count span');
  const phone = form.querySelector('#f-phone');
  const uni = form.querySelector('#f-uni');
  const note = form.querySelector('.form-note');

  msg.addEventListener('input', () => { count.textContent = msg.value.length.toLocaleString('en'); });
  uni.addEventListener('change', () => uni.classList.add('set'));

  // Optional, but if given it must be an 11-digit Bangladeshi mobile number
  const checkPhone = () => {
    const v = phone.value.replace(/[\s-]/g, '');
    const bad = v !== '' && !/^0\d{10}$/.test(v);
    phone.classList.toggle('bad', bad);
    phone.setAttribute('aria-invalid', bad);
    return !bad;
  };
  phone.addEventListener('blur', checkPhone);
  phone.addEventListener('input', () => { if (phone.classList.contains('bad')) checkPhone(); });

  form.addEventListener('submit', (e) => {
    e.preventDefault(); // TODO: send to the secretariat once a form endpoint exists
    const ok = checkPhone() && form.checkValidity();
    note.hidden = !ok;
    if (!ok) {
      form.querySelector('.bad, :invalid')?.focus();
      form.reportValidity();
    }
  });
})();
</script>
