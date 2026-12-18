@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('breadcrumb')
  Dashboard / Overview
@endsection

@section('content')

  {{-- PAGE HEADING --}}
  <div class="page-heading dashboard-heading">
    <div>
      <span class="dashboard-eyebrow">NFM SUPPLY WORKSPACE</span>
      <h1>Business Overview</h1>
      <p>Welcome back. Here's what's happening with your business today.</p>
    </div>

    <div class="dashboard-date">
      <i data-lucide="calendar-days"></i>
      {{ now()->translatedFormat('d F Y') }}
    </div>
  </div>

  {{-- STATISTICS --}}
  <div class="stats-grid">

    <div class="stat-card">
      <div class="stat-icon">
        <i data-lucide="package"></i>
      </div>
      <div class="stat-info">
        <span>Total Produk</span>
        <h2>{{ number_format($totalProducts) }}</h2>
        <small>Produk terdaftar</small>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i data-lucide="users"></i>
      </div>
      <div class="stat-info">
        <span>Total Reseller</span>
        <h2>{{ number_format($totalResellers) }}</h2>
        <small>Partner terdaftar</small>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i data-lucide="receipt-text"></i>
      </div>
      <div class="stat-info">
        <span>Total Transaksi</span>
        <h2>{{ number_format($totalTransactions) }}</h2>
        <small>Seluruh transaksi</small>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">
        <i data-lucide="wallet"></i>
      </div>
      <div class="stat-info">
        <span>Total Pendapatan</span>
        <h2>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        <small>Transaksi diproses, dikirim, dan selesai</small>
      </div>
    </div>

  </div>

  {{-- SALES AND INVENTORY --}}
  <div class="dashboard-grid">

    {{-- SALES OVERVIEW --}}
    <section class="content-card sales-card">

      <div class="card-heading">
        <div>
          <h3>Sales Overview</h3>
          <p>Ringkasan penjualan tujuh hari terakhir</p>
        </div>

        <span class="card-tag">Last 7 Days</span>
      </div>

      @if ((float) $salesChart->sum('total') > 0)

        <div class="chart-container">
          <canvas id="salesChart"></canvas>
        </div>

      @else

        <div class="sales-empty-state">
          <div class="sales-empty-icon">
            <i data-lucide="chart-no-axes-combined"></i>
          </div>

          <h4>No Sales Data Yet</h4>

          <p>
            Data penjualan akan ditampilkan setelah
            transaksi pertama tercatat.
          </p>

          <span class="sales-empty-note">
            Your business performance will appear here.
          </span>
        </div>

      @endif

    </section>

    {{-- INVENTORY ALERT --}}
    <section class="content-card inventory-card">

      <div class="card-heading">
        <div>
          <h3>Inventory Alert</h3>
          <p>Produk dengan stok menipis</p>
        </div>

        <span class="card-tag warning-tag">
          {{ $lowStockProducts->count() }} Produk
        </span>
      </div>

      <div class="inventory-list">

        @forelse ($lowStockProducts as $product)

          <div class="inventory-item">

            <div class="inventory-product">
              <div class="inventory-product-icon">
                <i data-lucide="package"></i>
              </div>

              <div>
                <strong>{{ $product->nama_barang }}</strong>
                <small>{{ $product->kode_barang }}</small>
              </div>
            </div>

            <span class="stock-warning">
              {{ number_format($product->stok) }} unit
            </span>

          </div>

        @empty

          <div class="dashboard-empty">
            <i data-lucide="package-check"></i>
            <h4>All Stock Looks Good</h4>
            <p>Tidak ada produk dengan stok menipis.</p>
          </div>

        @endforelse

      </div>

    </section>

  </div>

  {{-- RECENT TRANSACTIONS --}}
  <section class="content-card transaction-card">

    <div class="card-heading">
      <div>
        <h3>Recent Transactions</h3>
        <p>Aktivitas transaksi terbaru NFM Supply</p>
      </div>

      <span class="card-tag">Latest Activity</span>
    </div>

    <div class="table-wrapper">

      <table class="modern-table">

        <thead>
          <tr>
            <th>Kode Transaksi</th>
            <th>Pelanggan</th>
            <th>Jenis</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>

        <tbody>

          @forelse ($recentTransactions as $transaction)

                <tr>

                  <td>
                    <span class="transaction-code">
                      {{ $transaction->kode_transaksi }}
                    </span>
                  </td>

                  <td>
                    {{ $transaction->jenis_transaksi === 'reseller'
            ? ($transaction->reseller->nama_reseller ?? '-')
            : ($transaction->customer->nama_pelanggan ?? 'Guest') }}
                  </td>

                  <td>
                    <span class="transaction-type">
                      {{ ucfirst($transaction->jenis_transaksi) }}
                    </span>
                  </td>

                  <td class="transaction-amount">
                    Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                  </td>

                  <td>

                    @php
                      $statusClass = match ($transaction->status_transaksi) {
                        'pending' => 'status-pending',
                        'diproses' => 'status-processing',
                        'dikirim' => 'status-shipping',
                        'selesai' => 'status-completed',
                        'dibatalkan' => 'status-cancelled',
                        default => 'status-pending',
                      };
                    @endphp

                    <span class="status-badge {{ $statusClass }}">
                      {{ ucfirst($transaction->status_transaksi) }}
                    </span>

                  </td>

                </tr>

          @empty

            <tr>
              <td colspan="5">
                <div class="dashboard-empty transaction-empty">
                  <i data-lucide="receipt-text"></i>
                  <h4>No Transactions Yet</h4>
                  <p>Transaksi yang tercatat akan muncul di sini.</p>
                </div>
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

  </section>

@endsection

@push('scripts')

  @if ((float) $salesChart->sum('total') > 0)

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {

        const canvas = document.getElementById('salesChart');

        if (!canvas || typeof Chart === 'undefined') {
          return;
        }

        const salesData = @json($salesChart);

        const salesMap = {};

        salesData.forEach(item => {
          salesMap[item.tanggal] = Number(item.total);
        });

        const labels = [];
        const values = [];

        for (let i = 6; i >= 0; i--) {

          const date = new Date();
          date.setHours(0, 0, 0, 0);
          date.setDate(date.getDate() - i);

          const year = date.getFullYear();
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const day = String(date.getDate()).padStart(2, '0');

          const dateKey = `${year}-${month}-${day}`;

          labels.push(
            date.toLocaleDateString('id-ID', {
              day: '2-digit',
              month: 'short'
            })
          );

          values.push(salesMap[dateKey] || 0);
        }

        new Chart(canvas, {

          type: 'line',

          data: {
            labels: labels,

            datasets: [{
              label: 'Penjualan',
              data: values,
              borderColor: '#A68A64',
              backgroundColor: 'rgba(166, 138, 100, 0.12)',
              fill: true,
              tension: 0.38,
              borderWidth: 2.5,
              pointRadius: 4,
              pointHoverRadius: 6,
              pointBackgroundColor: '#A68A64',
              pointBorderColor: '#FFFFFF',
              pointBorderWidth: 2
            }]
          },

          options: {

            responsive: true,
            maintainAspectRatio: false,

            interaction: {
              intersect: false,
              mode: 'index'
            },

            plugins: {

              legend: {
                display: false
              },

              tooltip: {

                backgroundColor: '#45443C',
                padding: 12,
                displayColors: false,

                callbacks: {
                  label: function (context) {
                    return 'Rp ' + Number(context.raw)
                      .toLocaleString('id-ID');
                  }
                }

              }

            },

            scales: {

              x: {
                grid: {
                  display: false
                },
                border: {
                  display: false
                },
                ticks: {
                  color: '#99958D',
                  font: {
                    size: 10
                  }
                }
              },

              y: {

                beginAtZero: true,

                border: {
                  display: false
                },

                grid: {
                  color: 'rgba(118, 96, 74, 0.08)'
                },

                ticks: {

                  precision: 0,
                  maxTicksLimit: 6,
                  color: '#99958D',

                  callback: function (value) {
                    return 'Rp ' + Number(value)
                      .toLocaleString('id-ID');
                  }

                }

              }

            }

          }

        });

      });
    </script>

  @endif

@endpush