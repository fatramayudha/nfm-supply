@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Product Details')

@section('breadcrumb')
  Dashboard / Master Data / Produk / Detail
@endsection

@section('content')

  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">PRODUCT MANAGEMENT</span>
      <h1>Detail Produk</h1>
      <p>Informasi lengkap produk dan pengaturan harga reseller.</p>
    </div>

    <div class="product-detail-heading-actions">
      <a href="{{ route('products.index') }}" class="btn btn-light">
        <i data-lucide="arrow-left"></i>
        Kembali
      </a>

      <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
        <i data-lucide="pencil"></i>
        Edit Produk
      </a>
    </div>
  </div>

  {{-- PRODUCT PROFILE --}}
  <div class="product-detail-layout">

    <section class="content-card product-detail-main">

      <div class="product-detail-image">

        @if ($product->gambar)
          <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_barang }}">
        @else
          <i data-lucide="image"></i>
          <span>Belum ada foto produk</span>
        @endif

      </div>

      <div class="product-detail-information">

        <div class="product-detail-labels">

          @if ($product->status)
            <span class="product-status status-active">Aktif</span>
          @else
            <span class="product-status status-inactive">Nonaktif</span>
          @endif

          <span class="product-category-label">
            {{ $product->category->nama_kategori ?? 'Tanpa Kategori' }}
          </span>

        </div>

        <h2>{{ $product->nama_barang }}</h2>

        <p class="product-detail-code">
          Kode Produk: {{ $product->kode_barang }}
        </p>

        <div class="product-detail-description">
          <h4>Deskripsi Produk</h4>

          <p>
            {{ $product->deskripsi ?: 'Belum ada deskripsi produk.' }}
          </p>
        </div>

        <div class="product-detail-meta">
          <div>
            <span>Terdaftar Sejak</span>
            <strong>{{ $product->created_at?->translatedFormat('d F Y') ?? '-' }}</strong>
          </div>

          <div>
            <span>Pembaruan Terakhir</span>
            <strong>{{ $product->updated_at?->translatedFormat('d F Y') ?? '-' }}</strong>
          </div>
        </div>

      </div>

    </section>

    {{-- STOCK SUMMARY --}}
    <section class="content-card product-stock-detail">

      <div class="form-section-heading">
        <div class="form-section-icon">
          <i data-lucide="boxes"></i>
        </div>

        <div>
          <h3>Informasi Persediaan</h3>
          <p>Ringkasan stok produk saat ini.</p>
        </div>
      </div>

      <div class="stock-detail-main">
        <span>Stok Tersedia</span>
        <h2>{{ number_format($product->stok) }}</h2>
        <small>Unit</small>
      </div>

      <div class="stock-detail-row">
        <span>Batas Minimum</span>
        <strong>{{ number_format($product->stok_minimum) }} unit</strong>
      </div>

      <div class="stock-detail-row">
        <span>Status Stok</span>

        @if ($product->stok <= $product->stok_minimum)
          <span class="product-status status-inactive">Stok Menipis</span>
        @else
          <span class="product-status status-active">Stok Aman</span>
        @endif
      </div>

    </section>

  </div>

  {{-- PRODUCT PRICING --}}
  <section class="content-card product-detail-section">

    <div class="card-heading">
      <div>
        <h3>Product Pricing</h3>
        <p>Informasi harga retail dan harga reseller.</p>
      </div>

      <span class="card-tag">Pricing Information</span>
    </div>

    <div class="product-price-detail-grid">

      <div class="product-price-detail-card">
        <span>Harga Retail</span>
        <h3>
          Rp {{ number_format($product->harga_retail, 0, ',', '.') }}
        </h3>
        <small>Harga jual pelanggan retail</small>
      </div>

      <div class="product-price-detail-card">
        <span>Harga Reseller Default</span>

        <h3>
          @if ($product->harga_reseller_default !== null)
            Rp {{ number_format($product->harga_reseller_default, 0, ',', '.') }}
          @else
            Belum diatur
          @endif
        </h3>

        <small>Harga dasar reseller</small>
      </div>

    </div>

    <div class="tier-pricing-heading">
      <h4>Harga Berdasarkan Reseller Tier</h4>
      <p>Harga khusus yang sudah dikonfigurasi untuk setiap tingkatan reseller.</p>
    </div>

    <div class="table-wrapper">

      <table class="modern-table">

        <thead>
          <tr>
            <th>Reseller Tier</th>
            <th>Harga Reseller</th>
            <th>Keterangan</th>
          </tr>
        </thead>

        <tbody>

          @forelse ($product->tierProductPrices as $tierPrice)

            <tr>
              <td>
                <strong>{{ $tierPrice->resellerTier->nama_tier ?? '-' }}</strong>
              </td>

              <td class="product-price">
                Rp {{ number_format($tierPrice->harga_reseller, 0, ',', '.') }}
              </td>

              <td>
                <span class="product-category-label">
                  Harga khusus tier
                </span>
              </td>
            </tr>

          @empty

            <tr>
              <td colspan="3">
                <div class="dashboard-empty product-tier-empty">
                  <i data-lucide="layers"></i>
                  <h4>Belum Ada Harga Tier</h4>
                  <p>
                    Harga khusus reseller belum dikonfigurasi untuk produk ini.
                  </p>
                </div>
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

  </section>

@endsection