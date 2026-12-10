<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Antre Tugas</title>
<style>
  body{font-family:"Trebuchet MS",system-ui,sans-serif;background:#eef0f7;color:#1c2140;max-width:36rem;margin:auto;padding:1.5rem 1rem;line-height:1.5}
  h1{margin:0}
  ol{padding-left:1.5rem}
  li{background:#fff;padding:.6rem .9rem;margin:.5rem 0;border-left:8px solid}
  .Terlambat{border-color:#7a1030}.Mendesak{border-color:#d9362b}.Segera{border-color:#e39a00}.Santai{border-color:#2e8b57}
  label{display:block;margin-top:.6rem}
  input{box-sizing:border-box;width:100%;font:inherit;padding:.5rem}
  button{font:inherit;margin-top:.8rem;padding:.55rem 1rem;cursor:pointer}
  .galat{background:#ffe0dd;padding:.7rem}
</style>
</head>
<body>
<h1>Antre Tugas</h1>
<p>Kerjakan dari nomor 1. Daftar awal hanyalah data contoh.</p>

<ol>
@foreach ($daftar as $t)
  <li class="{{ $t['label'] }}">
    <strong>{{ $t['nama'] }}</strong> ({{ $t['matkul'] }})<br>
    {{ $t['label'] }}: {{ $t['sisa'] < 0 ? 'lewat '.abs($t['sisa']).' hari' : ($t['sisa'] === 0 ? 'hari ini' : $t['sisa'].' hari lagi') }}, perkiraan {{ $t['jam'] }} jam
  </li>
@endforeach
</ol>

<h2>Tambah tugas</h2>
@if ($errors->any())<p class="galat" role="alert">{{ $errors->first() }}</p>@endif
<form method="post" action="{{ url('/tugas') }}">
  @csrf
  <label>Mata kuliah <input name="matkul" value="{{ old('matkul') }}" required></label>
  <label>Nama tugas <input name="nama" value="{{ old('nama') }}" required></label>
  <label>Deadline <input type="date" name="deadline" value="{{ old('deadline') }}" required></label>
  <label>Perkiraan jam (1 sampai 40) <input type="number" name="jam" min="1" max="40" value="{{ old('jam') }}" required></label>
  <button>Tambah ke antrean</button>
</form>
<form method="post" action="{{ url('/reset') }}">@csrf<button>Kembalikan data contoh</button></form>
</body>
</html>
