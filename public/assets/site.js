'use strict';

const key = 'paketku:saved';
const saved = new Set();
try {
  for (const id of JSON.parse(localStorage.getItem(key) || '[]')) saved.add(id);
} catch {}
const buttons = document.querySelectorAll('[data-save]');
function refreshSaved() {
  document.getElementById('counter').textContent = saved.size;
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
