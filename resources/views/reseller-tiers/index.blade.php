@extends('layouts.app')

@section('title', 'Tier Reseller')
@section('page-title', 'Tier Reseller')

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a> /
  <strong>Tier Reseller</strong>
@endsection

@section('content')

  {{-- PAGE HEADING --}}
  <div class="page-heading">
    <div>
      <h1>Tier Reseller</h1>
      <p>Kelola tingkatan keanggotaan dan ketentuan pembelian reseller.</p>
    </div>

    <a href="{{ route('reseller-tiers.create') }}" class="btn btn-primary">
      + Tambah Tier
    </a>
  </div>

  {{-- RINGKASAN --}}
  <div class="tier-summary-grid">

    <div class="tier-summary-card">
      <div class="tier-summary-icon">
        <i data-lucide="layers"></i>
      </div>
      <div>
        <span>Total Tier</span>
        <h3>{{ $totalTiers }}</h3>
      </div>
    </div>

    <div class="tier-summary-card">
      <div class="tier-summary-icon">
        <i data-lucide="badge-check"></i>
      </div>
      <div>
        <span>Tier Aktif</span>
        <h3>{{ $activeTiers }}</h3>
      </div>
    </div>

    <div class="tier-summary-card">
      <div class="tier-summary-icon">
        <i data-lucide="badge-x"></i>
      </div>
      <div>
        <span>Tier Tidak Aktif</span>
        <h3>{{ $inactiveTiers }}</h3>
      </div>
    </div>

  </div>

  {{-- KARTU TIER --}}
  <div class="tier-card-grid">

    @forelse($resellerTiers as $tier)

      @php
        $tierClass = match (strtolower($tier->nama_tier)) {
          'bronze' => 'bronze',
          'silver' => 'silver',
          'gold' => 'gold',
          default => 'default'
        };
      @endphp

      <div class="tier-card tier-{{ $tierClass }}">

        <div class="tier-card-top">
          <div>
            <span class="tier-label">
              RESELLER LEVEL {{ $tier->urutan }}
            </span>

            <h3>{{ $tier->nama_tier }}</h3>
          </div>

          <div class="tier-medal">
            <i data-lucide="award"></i>
          </div>
        </div>

        <p class="tier-description">
          {{ $tier->deskripsi ?: 'Tidak ada deskripsi tier.' }}
        </p>

        <div class="tier-member-count">
          <i data-lucide="users-round"></i>
          <span>{{ $tier->resellers_count }} Reseller terdaftar</span>
        </div>

        <div class="tier-price">
          <span>Minimal Pembelian</span>

          <strong>
            Rp {{ number_format($tier->minimal_pembelian, 0, ',', '.') }}
          </strong>
        </div>

        <div class="tier-card-bottom">

          @if($tier->status)
            <span class="status-badge status-active">Aktif</span>
          @else
            <span class="status-badge status-inactive">Tidak Aktif</span>
          @endif

          <a href="{{ route('reseller-tiers.show', $tier->id) }}" class="tier-detail-link">
            Lihat Detail →
          </a>

        </div>
      </div>

    @empty

      <div class="content-card empty-state">
        <h4>Belum Ada Tier Reseller</h4>
        <p>Tambahkan tier pertama untuk mulai mengelola tingkatan reseller.</p>
      </div>

    @endforelse

  </div>

  {{-- TABEL TIER --}}
  <div class="content-card">

    <div class="card-heading">
      <div>
        <h3>Daftar Tingkatan Reseller</h3>

        <p class="section-description">
          Pengaturan dan informasi setiap tingkatan reseller.
        </p>
      </div>

      {{-- PENCARIAN --}}
      <form action="{{ route('reseller-tiers.index') }}" method="GET" class="search-box">

        <input type="text" name="search" class="form-control" placeholder="Cari nama tier..."
          value="{{ request('search') }}">

        <button type="submit" class="btn btn-primary">
          <i data-lucide="search"></i>
          Cari
        </button>

        @if(request('search'))
          <a href="{{ route('reseller-tiers.index') }}" class="btn btn-secondary">
            Reset
          </a>
        @endif

      </form>
    </div>

    <div class="table-wrapper">

      <table class="data-table">

        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Tier</th>
            <th>Minimal Pembelian</th>
            <th>Urutan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>

          @forelse($resellerTiers as $tier)

            <tr>
              <td>
                {{ $resellerTiers->firstItem() + $loop->index }}
              </td>

              <td>
                <strong>{{ $tier->nama_tier }}</strong>
              </td>

              <td>
                Rp {{ number_format($tier->minimal_pembelian, 0, ',', '.') }}
              </td>

              <td>{{ $tier->urutan }}</td>

              <td>
                @if($tier->status)
                  <span class="status-badge status-active">
                    Aktif
                  </span>
                @else
                  <span class="status-badge status-inactive">
                    Tidak Aktif
                  </span>
                @endif
              </td>

              <td>
                <div class="table-actions">

                  {{-- DETAIL --}}
                  <a href="{{ route('reseller-tiers.show', $tier->id) }}" class="btn btn-secondary btn-sm">
                    Detail
                  </a>

                  {{-- EDIT --}}
                  <a href="{{ route('reseller-tiers.edit', $tier->id) }}" class="btn btn-primary btn-sm">
                    Edit
                  </a>

                  {{-- HAPUS --}}
                  @if($tier->resellers_count > 0)

                    <button type="button" class="btn btn-secondary btn-sm" disabled title="Tier masih digunakan reseller"
                      style="opacity:0.5;cursor:not-allowed;">
                      Terkunci
                    </button>

                  @else

                    <form action="{{ route('reseller-tiers.destroy', $tier->id) }}" method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus tier {{ $tier->nama_tier }}? Data yang dihapus tidak dapat dikembalikan.')">

                      @csrf
                      @method('DELETE')

                      <button type="submit" class="btn btn-danger btn-sm">
                        Hapus
                      </button>

                    </form>

                  @endif

                </div>
              </td>
            </tr>

          @empty

            <tr>
              <td colspan="6">
                <div class="empty-state">
                  <h4>Belum Ada Data</h4>
                  <p>Belum ada tingkatan reseller yang terdaftar.</p>
                </div>
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination">
      {{ $resellerTiers->links() }}
    </div>

  </div>

@endsection

@push('scripts')
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
@endpush