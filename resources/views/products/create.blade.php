@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Add New Product')

@section('breadcrumb')
  Dashboard / Master Data / Produk / Tambah Produk
@endsection

@section('content')

  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">PRODUCT MANAGEMENT</span>
      <h1>Tambah Produk</h1>
      <p>Masukkan informasi produk baru ke katalog NFM Supply.</p>
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-light">
      <i data-lucide="arrow-left"></i>
      Kembali
    </a>
  </div>

  <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="product-form-layout">

      {{-- PRODUCT INFORMATION --}}
      <section class="content-card product-form-card">

        <div class="form-section-heading">
          <div class="form-section-icon">
            <i data-lucide="package"></i>
          </div>
          <div>
            <h3>Informasi Produk</h3>
            <p>Informasi dasar dan identitas produk.</p>
          </div>
        </div>

        <div class="product-form-grid">

          <div class="form-group">
            <label for="nama_barang">Nama Produk <span>*</span></label>
            <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}"
              placeholder="Contoh: Casual Sneakers" required>
            @error('nama_barang')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="kode_barang">Kode Produk</label>
            <input type="text" id="kode_barang" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}"
              placeholder="Kosongkan untuk kode otomatis">
            <small class="field-hint">
              Sistem akan membuat kode PRD otomatis jika dikosongkan.
            </small>
            @error('kode_barang')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="category_id">Kategori Produk <span>*</span></label>
            <select id="category_id" name="category_id" class="form-control" required>
              <option value="">Pilih kategori</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                  {{ $category->nama_kategori }}
                </option>
              @endforeach
            </select>
            @error('category_id')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="status">Status Produk <span>*</span></label>
            <select id="status" name="status" class="form-control" required>
              <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                Aktif
              </option>
              <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                Nonaktif
              </option>
            </select>
            @error('status')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group full-width">
            <label for="deskripsi">Deskripsi Produk</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
              placeholder="Tuliskan deskripsi produk...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

        </div>

      </section>

      {{-- PRICE AND STOCK --}}
      <section class="content-card product-form-card">

        <div class="form-section-heading">
          <div class="form-section-icon">
            <i data-lucide="wallet"></i>
          </div>
          <div>
            <h3>Harga dan Persediaan</h3>
            <p>Atur harga jual dan jumlah stok produk.</p>
          </div>
        </div>

        <div class="product-form-grid">

          <div class="form-group">
            <label for="harga_retail">Harga Retail (Rp) <span>*</span></label>
            <input type="number" id="harga_retail" name="harga_retail" class="form-control"
              value="{{ old('harga_retail') }}" min="0" step="0.01" placeholder="Contoh: 150000" required>
            @error('harga_retail')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="harga_reseller_default">Harga Reseller Default (Rp)</label>
            <input type="number" id="harga_reseller_default" name="harga_reseller_default" class="form-control"
              value="{{ old('harga_reseller_default') }}" min="0" step="0.01" placeholder="Contoh: 125000">
            <small class="field-hint">
              Harga ini menjadi harga dasar reseller sebelum pengaturan harga tier.
            </small>
            @error('harga_reseller_default')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="stok">Stok Awal <span>*</span></label>
            <input type="number" id="stok" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" step="1"
              required>
            @error('stok')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

          <div class="form-group">
            <label for="stok_minimum">Batas Minimum Stok <span>*</span></label>
            <input type="number" id="stok_minimum" name="stok_minimum" class="form-control"
              value="{{ old('stok_minimum', 5) }}" min="0" step="1" required>
            <small class="field-hint">
              Sistem akan memberikan peringatan saat stok mencapai batas ini.
            </small>
            @error('stok_minimum')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

        </div>

      </section>

      {{-- PRODUCT IMAGE --}}
      <section class="content-card product-form-card">

        <div class="form-section-heading">
          <div class="form-section-icon">
            <i data-lucide="image"></i>
          </div>
          <div>
            <h3>Foto Produk</h3>
            <p>Unggah gambar untuk katalog produk.</p>
          </div>
        </div>

        <div class="product-image-upload">

          <div class="product-image-preview" id="imagePreview">
            <i data-lucide="image-plus"></i>
            <span>Preview foto produk</span>
          </div>

          <div class="product-image-input">
            <label for="gambar">Pilih Gambar Produk</label>

            <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">

            <small class="field-hint">
              Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

            @error('gambar')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </div>

        </div>

      </section>

    </div>

    {{-- FORM ACTIONS --}}
    <div class="product-form-actions">
      <a href="{{ route('products.index') }}" class="btn btn-light">
        Batal
      </a>

      <button type="submit" class="btn btn-primary">
        <i data-lucide="save"></i>
        Simpan Produk
      </button>
    </div>

  </form>

@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      const imageInput = document.getElementById('gambar');
      const preview = document.getElementById('imagePreview');

      if (!imageInput || !preview) {
        return;
      }

      imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
          preview.innerHTML = `
                      <i data-lucide="image-plus"></i>
                      <span>Preview foto produk</span>
                  `;

          if (window.lucide) {
            window.lucide.createIcons();
          }

          return;
        }

        if (!file.type.startsWith('image/')) {
          alert('File yang dipilih harus berupa gambar.');
          this.value = '';
          return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
          preview.innerHTML = `
                      <img src="${event.target.result}" alt="Preview produk">
                  `;
        };

        reader.readAsDataURL(file);
      });

    });
  </script>
@endpush