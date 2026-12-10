// Contact page: live "N of 1,000 characters" count under the message box.
const box = document.getElementById('cp-message');
const count = document.getElementById('cp-message-count');

if (box && count) {
    const max = box.maxLength > 0 ? box.maxLength : 1000;
    const n = new Intl.NumberFormat('en');
    const update = () => {
        count.textContent = `${n.format(box.value.length)} of ${n.format(max)} characters`;
    };
    box.addEventListener('input', update);
    update();
}
