<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ app()->getLocale() === 'id' ? 'Laporan Produk' : 'Product Report' }} - NFM Supply</title>

  <style>
    :root {
      --olive: #45443C;
      --mocha: #76604A;
      --caramel: #A68A64;
      --cream: #E8DDCC;
      --ivory: #F5F0E8;
      --border: #E5DED3;
      --text: #34342F;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 30px;
      background: #F5F0E8;
      color: var(--text);
      font-family: Arial, sans-serif;
      font-size: 12px;
    }

    .report-container {
      max-width: 1150px;
      margin: auto;
      padding: 35px;
      background: white;
      border: 1px solid var(--border);
    }

    .report-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-bottom: 20px;
    }

    .report-actions button,
    .report-actions a {
      padding: 10px 16px;
      border: 0;
      border-radius: 7px;
      background: var(--olive);
      color: white;
      font-size: 12px;
      text-decoration: none;
      cursor: pointer;
    }

    .report-actions .back-button {
      background: var(--ivory);
      color: var(--olive);
      border: 1px solid var(--cream);
    }

    .report-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 20px;
      padding-bottom: 22px;
      border-bottom: 2px solid var(--olive);
    }

    .brand-name {
      color: var(--olive);
      font-size: 23px;
      font-weight: 800;
      letter-spacing: 2px;
    }

    .brand-tagline {
      margin-top: 6px;
      color: var(--mocha);
      font-size: 10px;
    }

    .report-title {
      text-align: right;
    }

    .report-title h1 {
      margin: 0;
      color: var(--olive);
      font-size: 20px;
    }

    .report-title p {
      margin-top: 7px;
      color: #777;
    }

    .report-meta {
      display: flex;
      justify-content: space-between;
      gap: 15px;
      margin: 22px 0;
      color: #666;
      font-size: 11px;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 25px;
    }

    .summary-card {
      padding: 15px;
      border: 1px solid var(--border);
      border-radius: 8px;
      background: #FCFAF7;
    }

    .summary-card span {
      display: block;
      color: #777;
      font-size: 10px;
    }

    .summary-card strong {
      display: block;
      margin-top: 8px;
      color: var(--olive);
      font-size: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      display: table-header-group;
    }

    tr {
      page-break-inside: avoid;
    }

    th {
      padding: 11px 8px;
      background: var(--olive);
      color: white;
      text-align: left;
      font-size: 10px;
    }

    td {
      padding: 10px 8px;
      border-bottom: 1px solid var(--border);
      font-size: 10px;
      vertical-align: middle;
    }

    tbody tr:nth-child(even) {
      background: #FCFAF7;
    }

    .status {
      display: inline-block;
      padding: 4px 7px;
      border-radius: 20px;
      font-size: 9px;
      font-weight: bold;
    }

    .active {
      background: #EAF2E9;
      color: #55785A;
    }

    .inactive {
      background: #F5EAE8;
      color: #B65F55;
    }

    .report-footer {
      display: flex;
      justify-content: space-between;
      gap: 15px;
      margin-top: 30px;
      padding-top: 15px;
      border-top: 1px solid var(--border);
      color: #777;
      font-size: 10px;
    }

    .empty-report {
      padding: 35px;
      text-align: center;
      color: #777;
    }

    @media (max-width: 700px) {
      body {
        padding: 10px;
      }

      .report-container {
        padding: 18px;
        overflow-x: auto;
      }

      .report-header {
        flex-direction: column;
      }

      .report-title {
        text-align: left;
      }

      .summary-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .report-meta {
        flex-direction: column;
      }

      table {
        min-width: 750px;
      }
    }

    @page {
      size: A4 landscape;
      margin: 12mm;
    }

    @media print {
      body {
        padding: 0;
        background: white;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .report-container {
        max-width: none;
        padding: 0;
        border: 0;
      }

      .report-actions {
        display: none !important;
      }

      .summary-card,
      th,
      .active,
      .inactive {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>

<body>

  @php
    $isId = app()->getLocale() === 'id';
  @endphp

  <div class="report-container">

    <div class="report-actions">
      <a href="{{ route('products.index') }}" class="back-button">
        {{ $isId ? 'Kembali' : 'Back' }}
      </a>

      <button type="button" onclick="window.print()">
        {{ $isId ? 'Cetak / Simpan PDF' : 'Print / Save PDF' }}
      </button>
    </div>

    <header class="report-header">
      <div>
        <div class="brand-name">NFM SUPPLY</div>
        <div class="brand-tagline">YOUR TRUSTED BUSINESS PARTNER</div>
      </div>

      <div class="report-title">
        <h1>{{ $isId ? 'LAPORAN DATA PRODUK' : 'PRODUCT DATA REPORT' }}</h1>
        <p>{{ $isId ? 'Laporan Master Data Produk' : 'Product Master Data Report' }}</p>
      </div>
    </header>

    <div class="report-meta">
      <span>
        {{ $isId ? 'Tanggal Cetak' : 'Print Date' }}:
        {{ now()->locale(app()->getLocale())->translatedFormat('d F Y, H:i') }}
      </span>

      <span>
        {{ $isId ? 'Dicetak oleh' : 'Printed by' }}:
        {{ auth()->user()->name }}
      </span>
    </div>

    <section class="summary-grid">

      <div class="summary-card">
        <span>{{ $isId ? 'Total Produk' : 'Total Products' }}</span>
        <strong>{{ number_format($totalProducts) }}</strong>
      </div>

      <div class="summary-card">
        <span>{{ $isId ? 'Produk Aktif' : 'Active Products' }}</span>
        <strong>{{ number_format($activeProducts) }}</strong>
      </div>

      <div class="summary-card">
        <span>{{ $isId ? 'Produk Nonaktif' : 'Inactive Products' }}</span>
        <strong>{{ number_format($inactiveProducts) }}</strong>
      </div>

      <div class="summary-card">
        <span>{{ $isId ? 'Total Stok' : 'Total Stock' }}</span>
        <strong>{{ number_format($totalStock) }}</strong>
      </div>

    </section>

    <table>
      <thead>
        <tr>
          <th>No.</th>
          <th>{{ $isId ? 'Kode Produk' : 'Product Code' }}</th>
          <th>{{ $isId ? 'Nama Produk' : 'Product Name' }}</th>
          <th>{{ $isId ? 'Kategori' : 'Category' }}</th>
          <th>{{ $isId ? 'Harga Retail' : 'Retail Price' }}</th>
          <th>{{ $isId ? 'Harga Reseller' : 'Reseller Price' }}</th>
          <th>{{ $isId ? 'Stok' : 'Stock' }}</th>
          <th>{{ $isId ? 'Stok Minimum' : 'Minimum Stock' }}</th>
          <th>{{ $isId ? 'Status' : 'Status' }}</th>
        </tr>
      </thead>

      <tbody>
        @forelse($products as $product)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->kode_barang }}</td>
                <td>{{ $product->nama_barang }}</td>
                <td>{{ $product->category?->nama_kategori ?? '-' }}</td>
                <td>Rp{{ number_format($product->harga_retail, 0, ',', '.') }}</td>
                <td>
                  {{ $product->harga_reseller_default !== null
          ? 'Rp' . number_format($product->harga_reseller_default, 0, ',', '.')
          : '-' }}
                </td>
                <td>{{ number_format($product->stok) }}</td>
                <td>{{ number_format($product->stok_minimum) }}</td>
                <td>
                  <span class="status {{ $product->status ? 'active' : 'inactive' }}">
                    {{ $product->status
          ? ($isId ? 'Aktif' : 'Active')
          : ($isId ? 'Nonaktif' : 'Inactive') }}
                  </span>
                </td>
              </tr>
        @empty
          <tr>
            <td colspan="9" class="empty-report">
              {{ $isId ? 'Belum ada data produk.' : 'No product data available.' }}
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <footer class="report-footer">
      <span>NFM Supply — Your Trusted Business Partner</span>
      <span>{{ $isId ? 'Dokumen Laporan Produk' : 'Product Report Document' }}</span>
    </footer>

  </div>

</body>

</html>