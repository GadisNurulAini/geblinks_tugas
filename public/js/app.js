(function () {
    var $ = function (id) { return document.getElementById(id); };
    var ov = $('ov'), grid = $('grid'), last = null;

    // Popup produk (hanya ada di halaman yang punya daftar produk)
    if (ov && grid) {
        var waBase = ov.dataset.wa;

        var openModal = function (card) {
            var d = card.dataset;
            last = document.activeElement;
            var thumb = $('m-thumb');
            thumb.style.background = d.bg;
            thumb.innerHTML = '';
            if (d.image) {
                var img = document.createElement('img');
                img.src = d.image; img.alt = d.name;
                thumb.appendChild(img);
            } else {
                thumb.textContent = d.emoji;
            }
            $('m-name').textContent = d.name;
            $('m-price').textContent = d.price;
            $('m-desc').textContent = d.desc;
            $('m-feat').innerHTML = '';
            JSON.parse(d.features || '[]').forEach(function (f) {
                var li = document.createElement('li');
                li.textContent = f;
                $('m-feat').appendChild(li);
            });
            $('m-tp').href = d.tokopedia;
            $('m-wa').href = waBase + '?text=' + encodeURIComponent('Halo Geblinks, saya mau tanya produk ' + d.name);
            ov.classList.add('on');
            $('x').focus();
        };

        var closeModal = function () {
            ov.classList.remove('on');
            if (last) last.focus();
        };

        grid.addEventListener('click', function (e) {
            var c = e.target.closest('.card');
            if (c) openModal(c);
        });
        $('x').addEventListener('click', closeModal);
        ov.addEventListener('click', function (e) { if (e.target === ov) closeModal(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && ov.classList.contains('on')) closeModal();
        });
    }

    // Popup WhatsApp (ada di semua halaman)
    var waBtn = $('wa-b'), waPop = $('wa-p');
    waBtn.addEventListener('click', function () {
        var open = waPop.classList.toggle('on');
        waBtn.setAttribute('aria-expanded', open);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') waPop.classList.remove('on');
    });
})();
