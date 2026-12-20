// Uji lewat antarmuka web sungguhan: Chrome headless dikendalikan lewat
// Chrome DevTools Protocol (tanpa Playwright/Puppeteer). Skrip ini hanya
// mengisi form, mengklik tombol, membaca DOM, dan mengambil tangkapan layar.
const fs = require('fs');
const path = require('path');

const PORT_CDP = 9222;
const BASE = 'http://127.0.0.1:8127';
const OUT = path.join(__dirname, '..', 'bukti', 'uas');

const tugas = JSON.parse(process.argv[2]); // [{kode, nama, matkul, deadline, jam}]
const hariIni = process.argv[3];

let ws;
let id = 0;
const menunggu = new Map();
const pendengar = new Map();

function kirim(method, params = {}) {
  return new Promise((resolve, reject) => {
    const pesan = { id: ++id, method, params };
    menunggu.set(pesan.id, { resolve, reject });
    ws.send(JSON.stringify(pesan));
  });
}

function tungguKejadian(nama, batas = 15000) {
  return new Promise((resolve, reject) => {
    const t = setTimeout(() => reject(new Error('Menunggu ' + nama + ' habis')), batas);
    pendengar.set(nama, () => { clearTimeout(t); pendengar.delete(nama); resolve(); });
  });
}

async function nilai(ekspresi) {
  const r = await kirim('Runtime.evaluate', { expression: ekspresi, returnByValue: true, awaitPromise: true });
  if (r.exceptionDetails) throw new Error('JS error: ' + r.exceptionDetails.text);
  return r.result.value;
}

async function navigasi(url) {
  const selesai = tungguKejadian('Page.loadEventFired');
  await kirim('Page.navigate', { url });
  await selesai;
}

async function potret(berkas) {
  const m = await kirim('Page.getLayoutMetrics');
  const s = m.cssContentSize || m.contentSize;
  const r = await kirim('Page.captureScreenshot', {
    format: 'png',
    captureBeyondViewport: true,
    clip: { x: 0, y: 0, width: Math.ceil(s.width), height: Math.ceil(s.height), scale: 1 },
  });
  fs.writeFileSync(berkas, Buffer.from(r.data, 'base64'));
  return { lebar: Math.ceil(s.width), tinggi: Math.ceil(s.height) };
}

(async () => {
  fs.mkdirSync(OUT, { recursive: true });

  const daftar = await (await fetch(`http://127.0.0.1:${PORT_CDP}/json/list`)).json();
  const halaman = daftar.find((t) => t.type === 'page');
  ws = new WebSocket(halaman.webSocketDebuggerUrl);

  await new Promise((res, rej) => { ws.onopen = res; ws.onerror = rej; });
  ws.onmessage = (ev) => {
    const msg = JSON.parse(ev.data);
    if (msg.id && menunggu.has(msg.id)) {
      const { resolve, reject } = menunggu.get(msg.id);
      menunggu.delete(msg.id);
      msg.error ? reject(new Error(msg.error.message)) : resolve(msg.result);
    } else if (msg.method && pendengar.has(msg.method)) {
      pendengar.get(msg.method)();
    }
  };

  await kirim('Page.enable');
  await kirim('Runtime.enable');
  await kirim('Emulation.setDeviceMetricsOverride', { width: 1000, height: 900, deviceScaleFactor: 1, mobile: false });

  console.log('Tanggal hari ini (Asia/Makassar): ' + hariIni);
  console.log('Alamat: ' + BASE);
  await navigasi(BASE);
  console.log('Halaman dimuat, judul: ' + (await nilai('document.title')));
  console.log('Jumlah tugas di antrean awal: ' + (await nilai("document.querySelectorAll('ol > li').length")));

  const hasil = [];
  for (const t of tugas) {
    await navigasi(BASE);
    const sebelum = await nilai("document.querySelectorAll('ol > li').length");

    // Isi form seperti pengguna: set nilai lalu kirim lewat tombol submit.
    await nilai(`(() => {
      const f = document.querySelector('form[action$="/tugas"]');
      const isi = (nama, v) => {
        const el = f.querySelector('[name="' + nama + '"]');
        el.focus();
        el.value = v;
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
        return el.value;
      };
      return {
        matkul: isi('matkul', ${JSON.stringify(t.matkul)}),
        nama: isi('nama', ${JSON.stringify(t.nama)}),
        deadline: isi('deadline', ${JSON.stringify(t.deadline)}),
        jam: isi('jam', ${JSON.stringify(String(t.jam))}),
      };
    })()`);

    const terisi = await nilai(`(() => {
      const f = document.querySelector('form[action$="/tugas"]');
      const q = (n) => f.querySelector('[name="' + n + '"]').value;
      return { matkul: q('matkul'), nama: q('nama'), deadline: q('deadline'), jam: q('jam') };
    })()`);

    const selesaiMuat = tungguKejadian('Page.loadEventFired');
    await nilai(`document.querySelector('form[action$="/tugas"] button').click()`);
    await selesaiMuat;

    const galat = await nilai("document.querySelector('.galat') ? document.querySelector('.galat').innerText : null");
    const info = await nilai(`(() => {
      const li = [...document.querySelectorAll('ol > li')].find(el => {
        const s = el.querySelector('strong');
        return s && s.textContent.trim() === ${JSON.stringify(t.nama)};
      });
      return li ? { teks: li.innerText, kelas: li.className } : null;
    })()`);
    const sesudah = await nilai("document.querySelectorAll('ol > li').length");
    const potretInfo = await potret(path.join(OUT, `uas-${t.kode}.png`));

    const baris = info && info.teks ? info.teks.split('\n') : [];
    const label = baris.length > 1 ? baris[1] : null;

    hasil.push({
      kode: t.kode,
      masukan: `sisaHari ${t.sisaHari}, jam ${t.jam}`,
      deadline: t.deadline,
      terisi,
      galat,
      sebelum,
      sesudah,
      label,
      kelas: info ? info.kelas : null,
      teksTugas: info ? info.teks : null,
      potret: `bukti/uas/uas-${t.kode}.png`,
      ukuran: potretInfo,
    });
  }

  fs.writeFileSync(path.join(OUT, 'hasil-web.json'), JSON.stringify(hasil, null, 2));
  console.log(JSON.stringify(hasil, null, 2));
  ws.close();
  process.exit(0);
})().catch((e) => {
  console.error('GAGTAL: ' + e.message);
  process.exit(1);
});
