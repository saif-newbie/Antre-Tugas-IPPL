// Pratinjau tata letak laporan pada lebar kertas A4 (mode cetak).
const fs = require('fs');
const path = require('path');
const { execFileSync, spawn } = require('child_process');

const CHROME = 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
const ROOT = path.join(__dirname, '..');
const PORTO = 9333;
const PROFIL = path.join(ROOT, 'deploy', 'chrome-pratinjau');

const chrome = spawn(CHROME, [
  '--headless=new', '--disable-gpu', '--hide-scrollbars', '--no-first-run',
  `--remote-debugging-port=${PORTO}`, `--user-data-dir=${PROFIL}`, 'about:blank',
], { stdio: 'ignore' });

const tunggu = (ms) => new Promise((r) => setTimeout(r, ms));

(async () => {
  let daftar = null;
  for (let i = 0; i < 40 && !daftar; i++) {
    await tunggu(250);
    try { daftar = await (await fetch(`http://127.0.0.1:${PORTO}/json/list`)).json(); } catch { /* belum siap */ }
  }
  const halaman = daftar.find((t) => t.type === 'page');
  const ws = new WebSocket(halaman.webSocketDebuggerUrl);
  await new Promise((res, rej) => { ws.onopen = res; ws.onerror = rej; });

  let id = 0;
  const tungguBalas = new Map();
  const kejadian = new Map();
  ws.onmessage = (ev) => {
    const m = JSON.parse(ev.data);
    if (m.id && tungguBalas.has(m.id)) {
      const { resolve, reject } = tungguBalas.get(m.id);
      tungguBalas.delete(m.id);
      m.error ? reject(new Error(m.error.message)) : resolve(m.result);
    } else if (m.method && kejadian.has(m.method)) {
      kejadian.get(m.method)();
      kejadian.delete(m.method);
    }
  };
  const kirim = (method, params = {}) => new Promise((resolve, reject) => {
    const pesan = { id: ++id, method, params };
    tungguBalas.set(pesan.id, { resolve, reject });
    ws.send(JSON.stringify(pesan));
  });

  await kirim('Page.enable');
  await kirim('Emulation.setEmulatedMedia', { media: 'print' });
  await kirim('Emulation.setDeviceMetricsOverride', { width: 680, height: 1000, deviceScaleFactor: 1, mobile: false });

  const dimuat = new Promise((res) => { kejadian.set('Page.loadEventFired', res); });
  await kirim('Page.navigate', { url: 'file:///' + path.join(ROOT, 'laporan-uas.html').replace(/\\/g, '/') });
  await dimuat;
  await tunggu(800);

  const m = await kirim('Page.getLayoutMetrics');
  const s = m.cssContentSize;
  const yAwal = Number(process.argv[2] || 0);
  const tinggi = Number(process.argv[3] || Math.ceil(s.height));
  const r = await kirim('Page.captureScreenshot', {
    format: 'png', captureBeyondViewport: true,
    clip: { x: 0, y: yAwal, width: Math.ceil(s.width), height: tinggi, scale: 1 },
  });
  const nama = process.argv[2] ? 'pratinjau-potong.png' : 'pratinjau-laporan.png';
  fs.writeFileSync(path.join(ROOT, 'deploy', nama), Buffer.from(r.data, 'base64'));

  const rusak = await kirim('Runtime.evaluate', {
    expression: "[...document.images].filter(i => !i.complete || i.naturalWidth === 0).map(i => i.getAttribute('src'))",
    returnByValue: true,
  });
  const lebar = await kirim('Runtime.evaluate', {
    expression: "JSON.stringify({scrollWidth: document.documentElement.scrollWidth, clientWidth: document.documentElement.clientWidth, bodyScroll: document.body.scrollWidth})",
    returnByValue: true,
  });
  console.log('lebar dokumen: ' + lebar.result.value);
  console.log('ukuran halaman: ' + s.width + ' x ' + s.height);
  console.log('gambar gagal dimuat: ' + JSON.stringify(rusak.result.value));
  ws.close();
  chrome.kill();
  process.exit(0);
})().catch((e) => { console.error('GAGAL: ' + e.message); chrome.kill(); process.exit(1); });
