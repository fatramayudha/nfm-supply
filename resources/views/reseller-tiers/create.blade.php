@extends('layouts.app')

@section('title', 'Tambah Tier Reseller')
@section('page-title', 'Tambah Tier Reseller')

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a> /
  <a href="{{ route('reseller-tiers.index') }}">Tier Reseller</a> /
  <strong>Tambah Tier</strong>
@endsection

@section('content')
  <div class="page-heading">
    <div>
      <h1>Tambah Tier Reseller</h1>
      <p>Buat tingkatan reseller baru untuk NFM Supply.</p>
    </div>

    <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
      ← Kembali
    </a>
  </div>

  <div class="content-card form-card">
    <div class="card-heading">
      <div>
        <h3>Informasi Tier</h3>
        <p class="section-description">Lengkapi ketentuan keanggotaan reseller.</p>
      </div>
    </div>

    <form action="{{ route('reseller-tiers.store') }}" method="POST">
      @csrf

      <div class="form-group">
        <label for="nama_tier">Nama Tier <span class="required">*</span></label>
        <input type="text" name="nama_tier" id="nama_tier" class="form-control" value="{{ old('nama_tier') }}"
          placeholder="Contoh: Bronze, Silver, Gold" required>
        @error('nama_tier')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="deskripsi">Deskripsi Tier</label>
        <textarea name="deskripsi" id="deskripsi" class="form-control"
          placeholder="Jelaskan keuntungan atau ketentuan tier ini...">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label for="minimal_pembelian">Minimal Pembelian (Rp) <span class="required">*</span></label>
          <input type="number" name="minimal_pembelian" id="minimal_pembelian" class="form-control"
            value="{{ old('minimal_pembelian', 0) }}" min="0" step="0.01" required>
          @error('minimal_pembelian')
            <div class="form-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="urutan">Urutan Tier <span class="required">*</span></label>
          <input type="number" name="urutan" id="urutan" class="form-control" value="{{ old('urutan', 1) }}" min="1"
            required>
          @error('urutan')
            <div class="form-error">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="form-group">
        <label for="status">Status Tier</label>
        <select name="status" id="status" class="form-control" required>
          <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
          <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        @error('status')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          Simpan Tier
        </button>
        <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection