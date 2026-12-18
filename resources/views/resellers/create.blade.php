<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Reseller - NFM Selling</title>
</head>

<body>
  <h1>Tambah Reseller</h1>
  <a href="{{ route('resellers.index') }}">Kembali</a>

  @if($errors->any())
    <ul style="color:red">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form action="{{ route('resellers.store') }}" method="POST">
    @csrf

    <p>Nama Reseller</p>
    <input type="text" name="nama_reseller" value="{{ old('nama_reseller') }}" required>

    <p>Nama Toko</p>
    <input type="text" name="nama_toko" value="{{ old('nama_toko') }}">

    <p>Tier Reseller</p>
    <select name="reseller_tier_id" required>
      <option value="">-- Pilih Tier --</option>
      @foreach($resellerTiers as $tier)
        <option value="{{ $tier->id }}" {{ old('reseller_tier_id') == $tier->id ? 'selected' : '' }}>
          {{ $tier->nama_tier }}
        </option>
      @endforeach
    </select>

    <p>Email</p>
    <input type="email" name="email" value="{{ old('email') }}">

    <p>Nomor HP</p>
    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required>

    <p>Alamat</p>
    <textarea name="alamat">{{ old('alamat') }}</textarea>

    <p>Tanggal Bergabung</p>
    <input type="date" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', date('Y-m-d')) }}" required>

    <p>Status</p>
    <select name="status" required>
      <option value="1" selected>Aktif</option>
      <option value="0">Tidak Aktif</option>
    </select>

    <br><br>
    <button type="submit">Simpan Reseller</button>
  </form>
</body>

</html>