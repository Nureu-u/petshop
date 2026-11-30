<?php /** Nút hiện/ẩn mật khẩu (con mắt) và dấu * bắt buộc, dùng cho form đăng nhập/đăng ký. */ ?>
<style>
    .req { color: var(--c-danger, #C0392B); margin-left: 2px; font-weight: 700; }
    .pw-field { position: relative; display: block; margin-top: 6px; }
    .pw-field input { padding-right: 46px; margin-top: 0; }
    .pw-field input::-ms-reveal, .pw-field input::-ms-clear { display: none; }
    .pw-toggle {
        position: absolute; top: 50%; right: 6px; transform: translateY(-50%);
        width: 34px; height: 34px; padding: 0; border: 0; border-radius: 8px;
        background: transparent; color: var(--c-muted, #6B7280); cursor: pointer;
        display: grid; place-items: center;
    }
    .pw-toggle:hover { color: var(--c-primary, #E8743B); }
    .pw-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .pw-toggle .off { display: none; }
    .pw-toggle.on .eye { display: none; }
    .pw-toggle.on .off { display: block; }
</style>
<script>
document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('.pw-toggle');
    if (!btn) { return; }
    var input = btn.parentElement.querySelector('input');
    if (!input) { return; }
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.classList.toggle('on', show);
    btn.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
});
function viMessage(el) {
    if (!el.setCustomValidity || !el.form) { return; }
    el.setCustomValidity('');
    var v = el.validity, msg = '';
    if (v.valueMissing) { msg = 'Vui lòng điền vào ô này.'; }
    else if (v.typeMismatch && el.type === 'email') { msg = 'Vui lòng nhập email hợp lệ (ví dụ: ten@gmail.com).'; }
    else if (el.minLength > 0 && el.value.length > 0 && el.value.length < el.minLength) {
        msg = 'Vui lòng nhập ít nhất ' + el.minLength + ' ký tự (hiện bạn mới nhập ' + el.value.length + ' ký tự).';
    }
    el.setCustomValidity(msg);
}
document.addEventListener('invalid', function (ev) { viMessage(ev.target); }, true);
document.addEventListener('input', function (ev) { viMessage(ev.target); });
</script>
