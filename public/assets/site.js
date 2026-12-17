'use strict';

const key = 'paketku:saved';
const saved = new Set();
try {
  for (const id of JSON.parse(localStorage.getItem(key) || '[]')) saved.add(id);
} catch {}
const buttons = document.querySelectorAll('[data-save]');
function refreshSaved() {
  const counter = document.getElementById('counter');
  counter.textContent = saved.size;
  counter.hidden = saved.size === 0;
  for (const button of buttons) {
    const active = saved.has(button.dataset.save);
    button.setAttribute('aria-pressed', active);
    const label = button.querySelector('span');
    if (label) label.textContent = active ? 'Tersimpan' : 'Simpan paket';
  }
  if (document.querySelector('[data-saved="1"]')) {
    for (const card of document.querySelectorAll('[data-card]')) card.hidden = !saved.has(card.dataset.card);
    document.getElementById('empty').hidden = !!document.querySelector('[data-card]:not([hidden])');
  }
}
for (const button of buttons) {
  button.onclick = () => {
    const id = button.dataset.save;
    if (saved.has(id)) saved.delete(id);
    else saved.add(id);
    try { localStorage.setItem(key, JSON.stringify([...saved])); } catch {}
    refreshSaved();
  };
}
refreshSaved();

const search = document.querySelector('.search input[type=search]');
document.addEventListener('keydown', event => {
  if (event.key === '/' && !event.ctrlKey && !event.metaKey && !event.altKey &&
      !event.target.closest('input, textarea, select, [contenteditable]')) {
    event.preventDefault();
    search.focus();
    search.select();
  }
});

const slides = [...document.querySelectorAll('.slide')];
if (slides.length > 1) {
  let current = 0;
  const controls = document.querySelector('.controls');
  controls.hidden = false;
  function showSlide(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => { slide.hidden = i !== current; });
    controls.querySelector('#current').textContent = String(current + 1).padStart(2, '0');
    controls.style.setProperty('--progress', (current + 1) / slides.length);
  }
  for (const button of controls.querySelectorAll('[data-step]')) {
    button.onclick = () => showSlide(current + Number(button.dataset.step));
  }
  showSlide(0);
}

const packages = document.getElementById('packages');
if (packages) {
  const modes = document.querySelector('.modes');
  modes.hidden = false;
  function setMode(name) {
    packages.classList.toggle('list', name === 'list');
    for (const button of modes.querySelectorAll('button')) {
      button.setAttribute('aria-pressed', button.dataset.mode === name);
    }
  }
  for (const button of modes.querySelectorAll('button')) {
    button.onclick = () => {
      setMode(button.dataset.mode);
      try { localStorage.setItem('paketku:mode', button.dataset.mode); } catch {}
    };
  }
  try { setMode(localStorage.getItem('paketku:mode') === 'list' ? 'list' : 'grid'); } catch {}
}

const panel = document.getElementById('estimate');
if (panel) {
  const rows = [...panel.querySelectorAll('.row')];
  const statusText = document.getElementById('status');
  const retry = document.getElementById('retry');
  const money = value => 'Rp' + value.toLocaleString('id-ID');
  function calculate() {
    let total = 0, missing = 0;
    for (const row of rows) {
      const select = row.querySelector('select');
      const output = row.querySelector('strong');
      if (select.disabled) {
        missing++;
        continue;
      }
      const cost = Number(row.querySelector('b').textContent) * Number(select.value);
      output.textContent = money(cost);
      total += cost;
    }
    panel.querySelector('.sum b').textContent = missing ? 'Subtotal sementara' : 'Estimasi total';
    panel.querySelector('.sum strong').textContent = missing === rows.length ? '—' : money(total);
    statusText.textContent = missing ? missing + ' jenis barang belum dihitung karena harga tidak tersedia.' : 'Harga per kemasan. Perubahan hanya berlaku di halaman ini.';
  }
  for (const row of rows) {
    const quantity = row.querySelector('b');
    row.querySelectorAll('button').forEach((button, i) => {
      button.onclick = () => {
        quantity.textContent = Math.min(999, Math.max(1, Number(quantity.textContent) + (i ? 1 : -1)));
        if (panel.dataset.loaded) calculate();
      };
    });
  }
  async function loadPrices() {
    retry.hidden = true;
    statusText.textContent = 'Mengambil harga dari toko…';
    try {
      const result = await fetch(panel.dataset.url, {cache: 'no-store'});
      if (!result.ok) throw new Error();
      const {data} = await result.json();
      if (rows.length !== data.items.length || rows.some((row,i) =>
          row.querySelector('label').textContent !== data.items[i].name ||
          Number(row.querySelector('b').dataset.original) !== data.items[i].quantity)) {
        statusText.textContent = 'Isi paket berubah. Muat ulang halaman untuk melihat versi terbaru.';
        return;
      }
      rows.forEach((row, i) => {
        const select = row.querySelector('select');
        const products = data.items[i].products;
        if (!products.length) return;
        select.replaceChildren(...products.map(p => new Option(p.name + ' · ' + money(p.price), p.price)));
        select.disabled = false;
        select.onchange = calculate;
      });
      panel.dataset.loaded = '1';
      calculate();
    } catch {
      statusText.textContent = 'Harga toko belum tersedia. Kamu tetap bisa melihat isi paket.';
      retry.hidden = false;
    }
  }
  retry.onclick = loadPrices;
  loadPrices();
}
