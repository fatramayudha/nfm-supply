@extends('layouts.app')

@section('title', 'Edit Tier Reseller')
@section('page-title', 'Edit Tier Reseller')

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a> /
  <a href="{{ route('reseller-tiers.index') }}">Tier Reseller</a> /
  <strong>Edit Tier</strong>
@endsection

@section('content')
  <div class="page-heading">
    <div>
      <h1>Edit Tier Reseller</h1>
      <p>Perbarui ketentuan tingkatan reseller.</p>
    </div>

    <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
      ← Kembali
    </a>
  </div>

  <div class="content-card form-card">
    <div class="card-heading">
      <h3>Perbarui Informasi Tier</h3>
    </div>

    <form action="{{ route('reseller-tiers.update', $resellerTier->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="nama_tier">Nama Tier <span class="required">*</span></label>
        <input type="text" name="nama_tier" id="nama_tier" class="form-control"
          value="{{ old('nama_tier', $resellerTier->nama_tier) }}" required>
        @error('nama_tier')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label for="deskripsi">Deskripsi Tier</label>
        <textarea name="deskripsi" id="deskripsi"
          class="form-control">{{ old('deskripsi', $resellerTier->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label for="minimal_pembelian">Minimal Pembelian (Rp) <span class="required">*</span></label>
          <input type="number" name="minimal_pembelian" id="minimal_pembelian" class="form-control"
            value="{{ old('minimal_pembelian', $resellerTier->minimal_pembelian) }}" min="0" step="0.01" required>
          @error('minimal_pembelian')
            <div class="form-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="urutan">Urutan Tier <span class="required">*</span></label>
          <input type="number" name="urutan" id="urutan" class="form-control"
            value="{{ old('urutan', $resellerTier->urutan) }}" min="1" required>
          @error('urutan')
            <div class="form-error">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="form-group">
        <label for="status">Status Tier</label>
        <select name="status" id="status" class="form-control" required>
          <option value="1" {{ old('status', $resellerTier->status) == '1' ? 'selected' : '' }}>Aktif</option>
          <option value="0" {{ old('status', $resellerTier->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        @error('status')
          <div class="form-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          Simpan Perubahan
        </button>
        <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection