@extends('layouts.app')

@section('title', 'Produk')
@section('page-title', 'Product Management')

@section('breadcrumb')
  Dashboard / Master Data / Produk
@endsection

@section('content')

  {{-- PAGE HEADING --}}
  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">PRODUCT MANAGEMENT</span>
      <h1>Daftar Produk</h1>
      <p>Kelola katalog, harga, dan persediaan produk NFM Supply.</p>
    </div>

    <div class="product-heading-actions">

      <a href="{{ route('products.report') }}" target="_blank" class="btn btn-light product-report-button">
        <i data-lucide="file-text"></i>
        Cetak Laporan
      </a>

      <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i>
        Tambah Produk
      </a>

    </div>
  </div>

  {{-- SUMMARY --}}
  <div class="product-summary-grid">

    <div class="product-summary-card">
      <div class="product-summary-icon">
        <i data-lucide="package"></i>
      </div>
      <div>
        <span>Total Produk</span>
        <h3>{{ number_format($totalProducts) }}</h3>
        <small>Produk terdaftar</small>
      </div>
    </div>

    <div class="product-summary-card">
      <div class="product-summary-icon active">
        <i data-lucide="package-check"></i>
      </div>
      <div>
        <span>Produk Aktif</span>
        <h3>{{ number_format($activeProducts) }}</h3>
        <small>Siap ditawarkan</small>
      </div>
    </div>

    <div class="product-summary-card">
      <div class="product-summary-icon inactive">
        <i data-lucide="package-x"></i>
      </div>
      <div>
        <span>Produk Nonaktif</span>
        <h3>{{ number_format($inactiveProducts) }}</h3>
        <small>Tidak ditampilkan</small>
      </div>
    </div>

    <div class="product-summary-card">
      <div class="product-summary-icon warning">
        <i data-lucide="alert-triangle"></i>
      </div>
      <div>
        <span>Stok Menipis</span>
        <h3>{{ number_format($lowStockCount) }}</h3>
        <small>Perlu pemeriksaan</small>
      </div>
    </div>

  </div>

  {{-- PRODUCT TABLE --}}
  <section class="content-card product-list-card">

    <div class="card-heading">
      <div>
        <h3>Product Catalog</h3>
        <p>Daftar seluruh produk yang tercatat dalam sistem.</p>
      </div>

      <span class="card-tag">
        {{ $products->total() }} Produk
      </span>
    </div>

    {{-- FILTER --}}
    <form action="{{ route('products.index') }}" method="GET" class="product-filter-form">

      <div class="product-search">
        <i data-lucide="search"></i>

        <input type="text" name="search" class="form-control" value="{{ $search }}"
          placeholder="Cari nama atau kode produk...">
      </div>

      <select name="category" class="form-control product-filter-select">
        <option value="">Semua Kategori</option>

        @foreach ($categories as $category)
          <option value="{{ $category->id }}" {{ (string) $categoryFilter === (string) $category->id ? 'selected' : '' }}>
            {{ $category->nama_kategori }}
          </option>
        @endforeach
      </select>

      <select name="status" class="form-control product-filter-select">
        <option value="">Semua Status</option>

        <option value="1" {{ $statusFilter === '1' ? 'selected' : '' }}>
          Aktif
        </option>

        <option value="0" {{ $statusFilter === '0' ? 'selected' : '' }}>
          Nonaktif
        </option>
      </select>

      <button type="submit" class="btn btn-primary">
        <i data-lucide="filter"></i>
        Filter
      </button>

      @if ($search !== '' || ($categoryFilter !== null && $categoryFilter !== '') || ($statusFilter !== null && $statusFilter !== ''))
        <a href="{{ route('products.index') }}" class="btn btn-light">
          Reset
        </a>
      @endif

    </form>

    {{-- TABLE --}}
    <div class="table-wrapper">
      <table class="modern-table product-table">

        <thead>
          <tr>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga Retail</th>
            <th>Harga Reseller</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>

          @forelse ($products as $product)

            <tr>

              <td>
                <div class="product-identity">

                  <div class="product-thumbnail">
                    @if ($product->gambar)
                      <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_barang }}">
                    @else
                      <i data-lucide="image"></i>
                    @endif
                  </div>

                  <div class="product-identity-info">
                    <strong>{{ $product->nama_barang }}</strong>
                    <span>{{ $product->kode_barang }}</span>
                  </div>

                </div>
              </td>

              <td>
                <span class="product-category-label">
                  {{ $product->category->nama_kategori ?? '-' }}
                </span>
              </td>

              <td class="product-price">
                Rp {{ number_format($product->harga_retail, 0, ',', '.') }}
              </td>

              <td class="product-price">
                @if ($product->harga_reseller_default !== null)
                  Rp {{ number_format($product->harga_reseller_default, 0, ',', '.') }}
                @else
                  <span class="text-muted">Belum diatur</span>
                @endif
              </td>

              <td>
                <div class="product-stock">
                  <strong>{{ number_format($product->stok) }}</strong>
                  <small>Min. {{ number_format($product->stok_minimum) }}</small>
                </div>
              </td>

              <td>
                @if ($product->status)
                  <span class="product-status status-active">Aktif</span>
                @else
                  <span class="product-status status-inactive">Nonaktif</span>
                @endif
              </td>

              <td>
                <div class="table-actions">

                  <a href="{{ route('products.show', $product->id) }}" class="btn btn-light btn-icon" title="Detail">
                    <i data-lucide="eye"></i>
                  </a>

                  <a href="{{ route('products.edit', $product->id) }}" class="btn btn-light btn-icon" title="Edit">
                    <i data-lucide="pencil"></i>
                  </a>

                  <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-light btn-icon btn-delete" title="Hapus">
                      <i data-lucide="trash-2"></i>
                    </button>

                  </form>

                </div>
              </td>

            </tr>

          @empty

            <tr>
              <td colspan="7">

                <div class="product-empty-state">
                  <i data-lucide="package-search"></i>

                  <h4>Belum Ada Produk</h4>

                  <p>
                    Produk yang ditambahkan akan muncul di halaman ini.
                  </p>

                  <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i data-lucide="plus"></i>
                    Tambah Produk Pertama
                  </a>
                </div>

              </td>
            </tr>

          @endforelse

        </tbody>

      </table>
    </div>

    {{-- PAGINATION --}}
    @if ($products->hasPages())

      <div class="product-pagination">

        <span class="pagination-info">
          Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
          dari {{ $products->total() }} produk
        </span>

        {{ $products->links() }}

      </div>

    @endif

  </section>

@endsection