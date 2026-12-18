<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Detail Reseller - NFM Selling</title>
</head>

<body>
  <h1>Detail Reseller</h1>

  <a href="{{ route('resellers.index') }}">Kembali ke Daftar</a>

  <hr>

  <p><strong>Kode Reseller:</strong> {{ $reseller->kode_reseller }}</p>
  <p><strong>Nama Reseller:</strong> {{ $reseller->nama_reseller }}</p>
  <p><strong>Nama Toko:</strong> {{ $reseller->nama_toko ?? '-' }}</p>
  <p><strong>Tier:</strong> {{ $reseller->resellerTier->nama_tier ?? '-' }}</p>
  <p><strong>Email:</strong> {{ $reseller->email ?? '-' }}</p>
  <p><strong>Nomor HP:</strong> {{ $reseller->no_hp }}</p>
  <p><strong>Alamat:</strong> {{ $reseller->alamat ?? '-' }}</p>
  <p><strong>Tanggal Bergabung:</strong> {{ $reseller->tanggal_bergabung }}</p>
  <p><strong>Status:</strong> {{ $reseller->status ? 'Aktif' : 'Tidak Aktif' }}</p>

  <a href="{{ route('resellers.edit', $reseller->id) }}">Edit Reseller</a>
</body>

</html>