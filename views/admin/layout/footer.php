<?php
/* View: Khung trang - phan cuoi */
?>
        </div>
    </section>
</div>
<script src="<?= e(admin_asset('public/js/admin-ui.js')) ?>"></script>
<?php if (!empty($adminLive)): ?>
<script>
/* TU CAP NHAT: moi 3 giay hoi lai chinh trang nay, neu bang / tab dem so co thay doi thi thay phan do.
   Khong tai lai trang. Bo qua khi: dang o tab khac, dang chon o nhap/o chon, dang hien hop xac nhan. */
(function () {
    var INTERVAL = 3000;                         // 3 giay; muon nhanh/cham hon thi sua so nay
    var SEL = '.content table.tb, .content .vt';  // cac phan duoc thay (bang du lieu va tab co dem so)
    var busy = false;
    if (!window.fetch || !window.DOMParser) { return; }

    function userIsBusy() {
        var a = document.activeElement;
        if (a && /^(INPUT|SELECT|TEXTAREA)$/.test(a.tagName) && a.closest('.content')) { return true; }
        return !!document.querySelector('.cm-title');   // hop "Ban chac chan?" dang mo
    }
    function refresh() {
        if (busy || document.hidden || userIsBusy()) { return; }
        busy = true;
        fetch(window.location.href, { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.ok ? r.text() : ''; })
            .then(function (html) {
                if (!html || userIsBusy()) { return; }
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var oldEls = document.querySelectorAll(SEL), newEls = doc.querySelectorAll(SEL);
                if (!oldEls.length || oldEls.length !== newEls.length) { return; }  // cau truc khac (vd bi dang xuat) thi thoi
                for (var i = 0; i < oldEls.length; i++) {
                    if (oldEls[i].outerHTML !== newEls[i].outerHTML) {
                        oldEls[i].replaceWith(document.importNode(newEls[i], true));
                    }
                }
            })
            .catch(function () {})
            .then(function () { busy = false; });
    }
    setInterval(refresh, INTERVAL);
})();
</script>
<?php endif; ?>
</body>
</html>
