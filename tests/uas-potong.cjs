// Memotong bagian atas tangkapan layar penuh untuk dimasukkan ke laporan.
// Berkas asli tidak diubah; hasil potongan disimpan terpisah.
const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');

const ROOT = path.join(__dirname, '..');
const OUT = path.join(ROOT, 'bukti', 'uas');
const CHROME = 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';

const potong = [
  { kode: 'W1', offset: 0, tinggi: 720 },
  { kode: 'W2', offset: 620, tinggi: 720 },
  { kode: 'W3', offset: 1740, tinggi: 720 },
];

for (const p of potong) {
  const html = `<!doctype html><meta charset="utf-8">
<style>html,body{margin:0;padding:0;background:#fff}
.wadah{width:985px;height:${p.tinggi}px;overflow:hidden;position:relative}
img{position:absolute;top:-${p.offset}px;left:0;width:985px}</style>
<div class="wadah"><img src="uas-${p.kode}.png"></div>`;
  const berkas = path.join(OUT, `potong-${p.kode}.html`);
  fs.writeFileSync(berkas, html);
  execFileSync(CHROME, [
    '--headless', '--disable-gpu', '--hide-scrollbars',
    '--force-device-scale-factor=1',
    `--window-size=985,${p.tinggi}`,
    `--screenshot=${path.join(OUT, `potong-${p.kode}.png`)}`,
    'file:///' + berkas.replace(/\\/g, '/'),
  ]);
  fs.unlinkSync(berkas);
  console.log(`potong-${p.kode}.png dibuat (offset ${p.offset})`);
}
