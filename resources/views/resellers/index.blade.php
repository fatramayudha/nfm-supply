@extends('layouts.app')

@section('title', 'Manajemen Reseller')
@section('page-title', 'Manajemen Reseller')

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a> /
  <strong>Manajemen Reseller</strong>
@endsection

@section('content')

  {{-- PAGE HEADING --}}
  <div class="page-heading">
    <div>
      <h1>Manajemen Reseller</h1>
      <p>Kelola profil, keanggotaan, dan informasi mitra reseller NFM Supply.</p>
    </div>

    <a href="{{ route('resellers.create') }}" class="btn btn-primary">
      <i data-lucide="user-plus"></i>
      Tambah Reseller
    </a>
  </div>

  {{-- STATISTIK --}}
  <div class="reseller-summary-grid">

    <div class="reseller-summary-card">
      <div class="reseller-summary-icon">
        <i data-lucide="users-round"></i>
      </div>
      <div>
        <span>Total Reseller</span>
        <h3>{{ $totalResellers }}</h3>
        <small>Seluruh reseller terdaftar</small>
      </div>
    </div>

    <div class="reseller-summary-card">
      <div class="reseller-summary-icon active">
        <i data-lucide="user-check"></i>
      </div>
      <div>
        <span>Reseller Aktif</span>
        <h3>{{ $activeResellers }}</h3>
        <small>Keanggotaan aktif</small>
      </div>
    </div>

    <div class="reseller-summary-card">
      <div class="reseller-summary-icon inactive">
        <i data-lucide="user-x"></i>
      </div>
      <div>
        <span>Reseller Tidak Aktif</span>
        <h3>{{ $inactiveResellers }}</h3>
        <small>Keanggotaan tidak aktif</small>
      </div>
    </div>

  </div>

  {{-- TABEL RESELLER --}}
  <div class="content-card">

    <div class="card-heading reseller-card-heading">
      <div>
        <h3>Daftar Reseller</h3>
        <p class="section-description">
          Informasi seluruh mitra reseller NFM Supply.
        </p>
      </div>

      <span class="reseller-total-label">
        {{ $resellers->total() }} Data
      </span>
    </div>

    {{-- SEARCH DAN FILTER --}}
    <form action="{{ route('resellers.index') }}" method="GET" class="reseller-filter-form">

      <div class="reseller-search">
        <i data-lucide="search"></i>

        <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, toko, email, atau nomor HP..."
          value="{{ $search }}">
      </div>

      <select name="tier" class="form-control reseller-filter-select">
        <option value="">Semua Tier</option>

        @foreach($resellerTiers as $tier)
          <option value="{{ $tier->id }}" {{ (string) $tierFilter === (string) $tier->id ? 'selected' : '' }}>
            {{ $tier->nama_tier }}
          </option>
        @endforeach
      </select>

      <select name="status" class="form-control reseller-filter-select">
        <option value="">Semua Status</option>
        <option value="1" {{ $statusFilter === '1' ? 'selected' : '' }}>
          Aktif
        </option>
        <option value="0" {{ $statusFilter === '0' ? 'selected' : '' }}>
          Tidak Aktif
        </option>
      </select>

      <button type="submit" class="btn btn-primary">
        <i data-lucide="filter"></i>
        Filter
      </button>

      @if($search !== '' || $tierFilter !== null && $tierFilter !== '' || $statusFilter !== null && $statusFilter !== '')
        <a href="{{ route('resellers.index') }}" class="btn btn-secondary">
          Reset
        </a>
      @endif

    </form>

    {{-- TABEL --}}
    <div class="table-wrapper">

      <table class="data-table reseller-table">

        <thead>
          <tr>
            <th>No.</th>
            <th>Reseller</th>
            <th>Kode Reseller</th>
            <th>Tier</th>
            <th>No. HP</th>
            <th>Tanggal Bergabung</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>

          @forelse($resellers as $reseller)

            @php
              $initial = strtoupper(
                collect(explode(' ', trim($reseller->nama_reseller)))
                  ->filter()
                  ->take(2)
                  ->map(fn($word) => substr($word, 0, 1))
                  ->implode('')
              );

              $tierName = strtolower(
                $reseller->resellerTier->nama_tier ?? ''
              );

              $tierClass = match ($tierName) {
                'bronze' => 'tier-badge-bronze',
                'silver' => 'tier-badge-silver',
                'gold' => 'tier-badge-gold',
                default => 'tier-badge-default'
              };
            @endphp

            <tr>

              <td>
                {{ $resellers->firstItem() + $loop->index }}
              </td>

              {{-- IDENTITAS RESELLER --}}
              <td>
                <div class="reseller-identity">

                  <div class="reseller-avatar">
                    {{ $initial }}
                  </div>

                  <div class="reseller-identity-info">
                    <strong>{{ $reseller->nama_reseller }}</strong>
                    <span>{{ $reseller->nama_toko ?: 'Nama toko belum tersedia' }}</span>
                  </div>

                </div>
              </td>

              {{-- KODE --}}
              <td>
                <span class="reseller-code">
                  {{ $reseller->kode_reseller }}
                </span>
              </td>

              {{-- TIER --}}
              <td>
                @if($reseller->resellerTier)
                  <span class="tier-badge {{ $tierClass }}">
                    {{ $reseller->resellerTier->nama_tier }}
                  </span>
                @else
                  <span class="tier-badge tier-badge-default">
                    Belum ditentukan
                  </span>
                @endif
              </td>

              {{-- KONTAK --}}
              <td>{{ $reseller->no_hp }}</td>

              {{-- TANGGAL --}}
              <td>
                {{ \Carbon\Carbon::parse($reseller->tanggal_bergabung)->format('d M Y') }}
              </td>

              {{-- STATUS --}}
              <td>
                @if($reseller->status)
                  <span class="status-badge status-active">
                    Aktif
                  </span>
                @else
                  <span class="status-badge status-inactive">
                    Tidak Aktif
                  </span>
                @endif
              </td>

              {{-- AKSI --}}
              <td>
                <div class="table-actions">

                  <a href="{{ route('resellers.show', $reseller->id) }}" class="btn btn-secondary btn-sm"
                    title="Lihat detail">
                    <i data-lucide="eye"></i>
                  </a>

                  <a href="{{ route('resellers.edit', $reseller->id) }}" class="btn btn-primary btn-sm"
                    title="Edit reseller">
                    <i data-lucide="pencil"></i>
                  </a>

                  @if($reseller->transactions()->exists())

                    <button type="button" class="btn btn-secondary btn-sm" disabled
                      title="Reseller memiliki riwayat transaksi" style="opacity:0.5;cursor:not-allowed;">
                      <i data-lucide="lock"></i>
                    </button>

                  @else

                    <form action="{{ route('resellers.destroy', $reseller->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus reseller {{ $reseller->nama_reseller }}?')">
                      @csrf
                      @method('DELETE')

                      <button type="submit" class="btn btn-danger btn-sm" title="Hapus reseller">
                        <i data-lucide="trash-2"></i>
                      </button>
                    </form>

                  @endif

                </div>
              </td>

            </tr>

          @empty

            <tr>
              <td colspan="8">
                <div class="empty-state">
                  <i data-lucide="users-round"></i>
                  <h4>Belum Ada Data Reseller</h4>
                  <p>
                    @if($search !== '' || $tierFilter !== null && $tierFilter !== '' || $statusFilter !== null && $statusFilter !== '')
                      Tidak ditemukan reseller sesuai pencarian atau filter.
                    @else
                      Silakan tambahkan reseller pertama NFM Supply.
                    @endif
                  </p>
                </div>
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

    {{-- PAGINATION --}}
    <div class="reseller-pagination">
      <div class="pagination-info">
        Menampilkan {{ $resellers->firstItem() ?? 0 }}
        sampai {{ $resellers->lastItem() ?? 0 }}
        dari {{ $resellers->total() }} reseller
      </div>

      {{ $resellers->links() }}
    </div>

  </div>

@endsection

@push('scripts')
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    lucide.createIcons();
  </script>
@endpush