// Membuat gambar CFG fungsi Prioritas::tentukanPrioritas.
// Skrip ini hanya menggambar; tidak menyentuh kode aplikasi.
const fs = require('fs');
const path = require('path');

const W = 980;
const H = 1215;
const GESER = 70;

const parts = [];

function esc(s) {
  return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function rect(id, x, y, w, h, text, fill, stroke, rx = 10) {
  parts.push(`<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${rx}" fill="${fill}" stroke="${stroke}" stroke-width="2"/>`);
  parts.push(`<text x="${x + w / 2}" y="${y + h / 2}" text-anchor="middle" dominant-baseline="middle" font-family="Segoe UI, Arial, sans-serif" font-size="15" font-weight="600" fill="#1b1b1b">${esc(text)}</text>`);
}

function diamond(cx, cy, hw, hh, text, fill, stroke) {
  const pts = `${cx},${cy - hh} ${cx + hw},${cy} ${cx},${cy + hh} ${cx - hw},${cy}`;
  parts.push(`<polygon points="${pts}" fill="${fill}" stroke="${stroke}" stroke-width="2"/>`);
  parts.push(`<text x="${cx}" y="${cy}" text-anchor="middle" dominant-baseline="middle" font-family="Segoe UI, Arial, sans-serif" font-size="15" font-weight="600" fill="#1b1b1b">${esc(text)}</text>`);
}

function edge(d, label, lx, ly, color) {
  parts.push(`<path d="${d}" fill="none" stroke="${color || '#333'}" stroke-width="2" marker-end="url(#arrow)"/>`);
  if (label) {
    parts.push(`<text x="${lx}" y="${ly}" font-family="Segoe UI, Arial, sans-serif" font-size="14" font-weight="700" fill="${color === '#b3261e' ? '#b3261e' : '#1a7f37'}" text-anchor="middle" style="paint-order:stroke;stroke:#ffffff;stroke-width:5;stroke-linejoin:round">${esc(label)}</text>`);
  }
}

const F_STMT = ['#e8efff', '#34548a'];
const F_DEC = ['#fdf3d0', '#8a6d1f'];
const F_IO = ['#e6f5e6', '#2e6b3a'];

// --- simpul ---
rect('N1', 250, 20, 260, 56, 'N1: mulai (sisaHari, jam)', ...F_IO, 28);
diamond(380, 150, 125, 52, 'N2: sisaHari < 0', ...F_DEC);
rect('N3', 600, 124, 220, 52, "N3: return 'Terlambat'", ...F_STMT);
diamond(380, 360, 125, 52, 'N4: sisaHari <= 2', ...F_DEC);
rect('N5', 600, 334, 220, 52, "N5: return 'Mendesak'", ...F_STMT);
diamond(380, 570, 125, 52, 'N6: sisaHari <= 7', ...F_DEC);
diamond(380, 760, 125, 52, 'N7: jam >= 10', ...F_DEC);
rect('N8', 600, 644, 220, 52, "N8: return 'Segera'", ...F_STMT);
rect('N9', 270, 880, 220, 56, "N9: return 'Santai'", ...F_STMT);
rect('N10', 270, 990, 220, 80, 'N10: keluar', ...F_IO, 28);

// --- sisi ---
edge('M380,76 L380,96', '', 0, 0);
edge('M505,150 L598,150', 'Benar', 552, 138);
edge('M380,202 L380,306', 'Salah', 425, 258, '#b3261e');
edge('M505,360 L598,360', 'Benar', 552, 348);
edge('M380,412 L380,516', 'Salah', 425, 468, '#b3261e');
edge('M505,570 L710,570 L710,642', 'Benar', 585, 558);
edge('M380,622 L380,706', 'Salah', 425, 668, '#b3261e');
edge('M505,760 L710,760 L710,698', 'Benar', 600, 748);
edge('M380,812 L380,878', 'Salah', 425, 848, '#b3261e');
edge('M380,936 L380,988', '', 0, 0);
edge('M820,150 L920,150 L920,1060 L492,1060', '', 0, 0);
edge('M820,360 L890,360 L890,1035 L492,1035', '', 0, 0);
edge('M820,670 L860,670 L860,1010 L492,1010', '', 0, 0);

const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}" viewBox="0 0 ${W} ${H}">
<defs>
<marker id="arrow" markerWidth="11" markerHeight="11" refX="10" refY="5.5" orient="auto" markerUnits="userSpaceOnUse">
<path d="M0,0 L11,5.5 L0,11 z" fill="#333"/>
</marker>
</defs>
<rect x="0" y="0" width="${W}" height="${H}" fill="#ffffff"/>
<text x="30" y="38" font-family="Segoe UI, Arial, sans-serif" font-size="19" font-weight="700" fill="#1b1b1b">CFG Prioritas::tentukanPrioritas(int $sisaHari, int $jam)</text>
<g transform="translate(0,${GESER})">
${parts.join('\n')}
</g>
<g transform="translate(30,${H - 20})" font-family="Segoe UI, Arial, sans-serif" font-size="13" fill="#444">
<text x="0" y="0">Keterangan: kotak hijau = mulai/keluar, kotak biru = pernyataan, belah ketupat kuning = keputusan. Garis BENAR = hijau, SALAH = merah.</text>
</g>
</svg>
`;

const outSvg = path.join(__dirname, 'cfg.svg');
fs.writeFileSync(outSvg, svg);

const html = `<!doctype html><html><head><meta charset="utf-8"><style>html,body{margin:0;padding:0;background:#fff}</style></head><body>${svg}</body></html>`;
fs.writeFileSync(path.join(__dirname, 'cfg.html'), html);

console.log('cfg.svg dan cfg.html dibuat');
