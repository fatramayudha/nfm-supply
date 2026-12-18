
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Reseller - NFM Selling</title>
</head>
<body>
    <h1>Edit Data Reseller</h1>
    <a href="{{ route('resellers.index') }}">Kembali</a>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('resellers.update', $reseller->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>Kode Reseller</p>
        <input type="text" value="{{ $reseller->kode_reseller }}" readonly>

        <p>Nama Reseller</p>
        <input type="text" name="nama_reseller"
               value="{{ old('nama_reseller', $reseller->nama_reseller) }}" required>

        <p>Nama Toko</p>
        <input type="text" name="nama_toko"
               value="{{ old('nama_toko', $reseller->nama_toko) }}">

        <p>Tier Reseller</p>
        <select name="reseller_tier_id" required>
            @foreach($resellerTiers as $tier)
                <option value="{{ $tier->id }}"
                    {{ old('reseller_tier_id', $reseller->reseller_tier_id) == $tier->id ? 'selected' : '' }}>
                    {{ $tier->nama_tier }}
                </option>
            @endforeach
        </select>

        <p>Email</p>
        <input type="email" name="email"
               value="{{ old('email', $reseller->email) }}">

        <p>Nomor HP</p>
        <input type="text" name="no_hp"
               value="{{ old('no_hp', $reseller->no_hp) }}" required>

        <p>Alamat</p>
        <textarea name="alamat">{{ old('alamat', $reseller->alamat) }}</textarea>

        <p>Tanggal Bergabung</p>
        <input type="date" name="tanggal_bergabung"
               value="{{ old('tanggal_bergabung', $reseller->tanggal_bergabung) }}" required>

        <p>Status</p>
        <select name="status" required>
            <option value="1" {{ old('status', $reseller->status) == '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ old('status', $reseller->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <br><br>
        <button type="submit">Perbarui Reseller</button>
    </form>
</body>
</html>