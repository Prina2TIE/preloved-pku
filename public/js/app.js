// Gallery produk
document.querySelectorAll('[data-thumb]').forEach(t => t.addEventListener('click', () => {
  document.getElementById('mainImg').src = t.dataset.thumb;
  document.querySelectorAll('[data-thumb]').forEach(x => x.classList.remove('active'));
  t.classList.add('active');
}));



// Pratinjau foto upload, tambah dan hapus foto
document.querySelectorAll('input[type=file][data-preview]').forEach(inp => {
    let selectedFiles = new DataTransfer();

    const box = document.querySelector(inp.dataset.preview);
    if (!box) return;

    function renderPreview() {
        box.innerHTML = '';

        [...selectedFiles.files].forEach((file, index) => {
            const wrapper = document.createElement('div');
            wrapper.style.display = 'inline-block';
            wrapper.style.position = 'relative';
            wrapper.style.margin = '5px';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'thumb';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.title = 'Hapus foto';
            remove.style.cssText =
                'position:absolute;top:-8px;right:-8px;' +
                'background:#dc3545;color:white;border:0;' +
                'border-radius:50%;width:25px;height:25px;' +
                'cursor:pointer;font-weight:bold;';

            remove.addEventListener('click', () => {
                const updated = new DataTransfer();

                [...selectedFiles.files].forEach((f, i) => {
                    if (i !== index) updated.items.add(f);
                });

                selectedFiles = updated;
                inp.files = selectedFiles.files;
                renderPreview();
            });

            wrapper.appendChild(img);
            wrapper.appendChild(remove);
            box.appendChild(wrapper);
        });
    }

    inp.addEventListener('change', () => {
        [...inp.files].forEach(file => {
            if (selectedFiles.files.length < 5) {
                selectedFiles.items.add(file);
            }
        });

        inp.files = selectedFiles.files;
        renderPreview();
    });
});



// Format rupiah pada input harga
document.querySelectorAll('[data-rupiah]').forEach(el => {
  const out = document.querySelector(el.dataset.rupiah);
  const f = () => { if (out) out.textContent = 'Rp' + (parseInt(el.value || 0)).toLocaleString('id-ID'); };
  el.addEventListener('input', f); f();
});

// Chat: polling tiap 4 detik, tanpa library tambahan
(function () {
  const box = document.getElementById('chatBox'); if (!box) return;
  let sig = box.dataset.sig;
  const toBottom = () => box.scrollTop = box.scrollHeight;
  toBottom();
  setInterval(async () => {
    try {
      const r = await fetch(box.dataset.poll, { headers: { Accept: 'application/json' } });
      if (!r.ok) return; const j = await r.json();
      if (j.sig !== sig) { const atBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;
        box.innerHTML = j.html; sig = j.sig; if (atBottom) toBottom(); }
    } catch (e) {}
  }, 4000);
})();
