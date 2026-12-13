<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Antre Tugas</title>
<style>
  body{font-family:"Trebuchet MS",system-ui,sans-serif;background:#eef0f7;color:#1c2140;max-width:36rem;margin:auto;padding:1.5rem 1rem;line-height:1.5}
  h1{margin:0}
  h2{margin-top:1.8rem}
  ol{padding-left:1.5rem}
  li{background:#fff;padding:.6rem .9rem;margin:.5rem 0;border-left:8px solid}
  .Terlambat{border-color:#7a1030}.Mendesak{border-color:#d9362b}.Segera{border-color:#e39a00}.Santai{border-color:#2e8b57}
  label{display:block;margin-top:.6rem}
  input{box-sizing:border-box;width:100%;font:inherit;padding:.5rem}
  button{font:inherit;margin-top:.8rem;padding:.55rem 1rem;cursor:pointer}
  .galat{background:#ffe0dd;padding:.7rem}
  .progres{background:#dde5ff;padding:.7rem;margin:.8rem 0}
  .langkah{display:flex;align-items:flex-start;gap:.4rem;margin:.15rem 0}
  .langkah button{background:none;border:0;padding:.1rem .2rem;margin:0;text-align:left;font:inherit;width:100%}
  .langkah .selesai{text-decoration:line-through;color:#5d6480}
  .langkah-baris{margin-top:.6rem}
  .berikutnya{margin:.35rem 0;font-style:italic}
  .kosong{background:#fff;padding:.7rem}
  .selesai-bagian li{border-color:#7d869c;background:#f4f5f9}
  form.inline{display:inline}
  form.inline button{margin-top:.5rem}
  input.garis{margin-top:.3rem}
</style>
</head>
<body>
<h1>Antre Tugas</h1>
<p>Kerjakan dari nomor 1. Daftar awal hanyalah data contoh.</p>

@if ($errors->any())
  <p class="galat" role="alert">{{ $errors->first() }}</p>
@endif

<p class="progres"><strong>{{ $jumlahSelesai }} dari {{ $jumlahSemua }} tugas selesai</strong></p>

<h2>Antrean</h2>
@if (count($antrean) === 0)
  <p class="kosong">Tidak ada tugas yang tersisa.</p>
@else
<ol>
@foreach ($antrean as $t)
  @php
    $berikutnya = null;
    foreach ($t['langkah'] as $l) {
        if (! $l['selesai']) { $berikutnya = $l['teks']; break; }
    }
  @endphp
  <li class="{{ $t['label'] }}">
    <strong>{{ $t['nama'] }}</strong> ({{ $t['matkul'] }})<br>
    {{ $t['label'] }}: {{ $t['sisa'] < 0 ? 'lewat '.abs($t['sisa']).' hari' : ($t['sisa'] === 0 ? 'hari ini' : $t['sisa'].' hari lagi') }}, perkiraan {{ $t['jam'] }} jam

    <p class="berikutnya">
      @if (count($t['langkah']) === 0)
        Belum ada langkah.
      @elseif ($berikutnya === null)
        Semua langkah sudah dicentang.
      @else
        Langkah berikutnya: {{ $berikutnya }}
      @endif
    </p>

    @foreach ($t['langkah'] as $l)
      <form method="post" action="{{ url('/tugas/'.$t['id'].'/langkah/'.$loop->iteration.'/centang') }}" class="langkah">
        @csrf
        <button type="submit" role="checkbox" aria-checked="{{ $l['selesai'] ? 'true' : 'false' }}">
          <span class="{{ $l['selesai'] ? 'selesai' : '' }}">{{ $l['selesai'] ? '☑' : '☐' }} {{ $l['teks'] }}</span>
        </button>
      </form>
    @endforeach

    <div class="langkah-baris">
      <form method="post" action="{{ url('/tugas/'.$t['id'].'/langkah') }}">
        @csrf
        <input type="text" name="langkah" placeholder="Langkah baru (maksimal 100 karakter)">
        <button>Tambah langkah</button>
      </form>
    </div>

    <form method="post" action="{{ url('/tugas/'.$t['id'].'/selesai') }}" class="inline">
      @csrf
      <button>Selesai</button>
    </form>
  </li>
@endforeach
</ol>
@endif

<h2>Selesai</h2>
@if (count($selesai) === 0)
  <p class="kosong">Belum ada tugas yang selesai.</p>
@else
<ul class="selesai-bagian" style="list-style:none;padding-left:0">
@foreach ($selesai as $t)
  <li class="{{ $t['label'] }}">
    <strong>{{ $t['nama'] }}</strong> ({{ $t['matkul'] }})<br>
    {{ $t['label'] }}: {{ $t['sisa'] < 0 ? 'lewat '.abs($t['sisa']).' hari' : ($t['sisa'] === 0 ? 'hari ini' : $t['sisa'].' hari lagi') }}, perkiraan {{ $t['jam'] }} jam
    <form method="post" action="{{ url('/tugas/'.$t['id'].'/batal') }}">
      @csrf
      <button>Batal selesai</button>
    </form>
  </li>
@endforeach
</ul>
@endif

<h2>Tambah tugas</h2>
<form method="post" action="{{ url('/tugas') }}">
  @csrf
  <label>Mata kuliah <input name="matkul" value="{{ old('matkul') }}" required></label>
  <label>Nama tugas <input name="nama" value="{{ old('nama') }}" required></label>
  <label>Deadline <input type="date" name="deadline" value="{{ old('deadline') }}" required></label>
  <label>Perkiraan jam (1 sampai 40) <input type="text" inputmode="numeric" name="jam" value="{{ old('jam') }}"></label>
  <button>Tambah ke antrean</button>
</form>
<form method="post" action="{{ url('/reset') }}">@csrf<button>Kembalikan data contoh</button></form>
</body>
</html>
