@extends('layouts.app')

@section('title', 'Detail Tier Reseller')
@section('page-title', 'Detail Tier Reseller')

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a> /
  <a href="{{ route('reseller-tiers.index') }}">Tier Reseller</a> /
  <strong>Detail</strong>
@endsection

@section('content')
  <div class="page-heading">
    <div>
      <h1>Detail Tier Reseller</h1>
      <p>Informasi lengkap tingkatan reseller.</p>
    </div>

    <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
      ← Kembali
    </a>
  </div>

  @php
    $tierClass = match (strtolower($resellerTier->nama_tier)) {
      'bronze' => 'bronze',
      'silver' => 'silver',
      'gold' => 'gold',
      default => 'default'
    };
  @endphp

  <div class="content-card tier-detail-card tier-{{ $tierClass }}">
    <div class="tier-detail-top">
      <div class="tier-medal large">
        <i data-lucide="award"></i>
      </div>
      <div>
        <span class="tier-label">RESELLER LEVEL {{ $resellerTier->urutan }}</span>
        <h2>{{ $resellerTier->nama_tier }}</h2>

        @if($resellerTier->status)
          <span class="status-badge status-active">Aktif</span>
        @else
          <span class="status-badge status-inactive">Tidak Aktif</span>
        @endif
      </div>
    </div>

    <div class="tier-detail-price">
      <span>Minimal Pembelian</span>
      <strong>
        Rp {{ number_format($resellerTier->minimal_pembelian, 0, ',', '.') }}
      </strong>
    </div>

    <div class="form-group">
      <label>Deskripsi</label>
      <div class="detail-description">
        {{ $resellerTier->deskripsi ?: 'Tidak ada deskripsi untuk tier ini.' }}
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label>Dibuat Pada</label>
        <div class="detail-value">
          {{ $resellerTier->created_at?->format('d F Y, H:i') ?? '-' }}
        </div>
      </div>

      <div class="form-group">
        <label>Terakhir Diperbarui</label>
        <div class="detail-value">
          {{ $resellerTier->updated_at?->format('d F Y, H:i') ?? '-' }}
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('reseller-tiers.edit', $resellerTier->id) }}" class="btn btn-primary">
        Edit Tier
      </a>
      <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
        Kembali ke Daftar
      </a>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
@endpush