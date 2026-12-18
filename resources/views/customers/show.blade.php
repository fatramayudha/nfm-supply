@extends('layouts.app')

@section('title', __('ui.customer_detail'))
@section('page-title', __('ui.customer_detail'))

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">Dashboard</a>
  <span>/</span>
  <a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
  <span>/</span>
  <span>{{ __('ui.customer_detail') }}</span>
@endsection

@section('content')
  <div class="page-container">

    <div class="page-heading">
      <div>
        <span class="page-eyebrow">CUSTOMER MANAGEMENT</span>
        <h1>{{ __('ui.customer_detail') }}</h1>
        <p>{{ __('ui.customer_detail_description') }}</p>
      </div>

      <div class="page-heading-actions">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
          <i data-lucide="arrow-left"></i>
          {{ __('ui.back') }}
        </a>

        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">
          <i data-lucide="pencil"></i>
          {{ __('ui.edit_customer') }}
        </a>
      </div>
    </div>

    <div class="customer-detail-grid">

      <div class="category-form-card customer-profile-card">
        <div class="customer-profile-header">
          <div class="customer-profile-avatar">
            <i data-lucide="user-round"></i>
          </div>

          <div>
            <h2>{{ $customer->nama_pelanggan }}</h2>
            <span class="customer-profile-id">
              {{ __('ui.customer_id') }} #{{ $customer->id }}
            </span>
          </div>
        </div>

        <div class="category-form-body">
          <h3 class="customer-section-title">
            {{ __('ui.customer_information') }}
          </h3>

          <div class="customer-detail-list">
            <div class="customer-detail-item">
              <span>{{ __('ui.customer_name') }}</span>
              <strong>{{ $customer->nama_pelanggan }}</strong>
            </div>

            <div class="customer-detail-item">
              <span>{{ __('ui.email_address') }}</span>
              <strong>{{ $customer->email ?: '-' }}</strong>
            </div>

            <div class="customer-detail-item">
              <span>{{ __('ui.phone_number') }}</span>
              <strong>{{ $customer->no_hp }}</strong>
            </div>

            <div class="customer-detail-item">
              <span>{{ __('ui.whatsapp_number') }}</span>
              <strong>{{ $customer->whatsapp ?: '-' }}</strong>
            </div>

            <div class="customer-detail-item">
              <span>{{ __('ui.registered_date') }}</span>
              <strong>{{ $customer->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>

            <div class="customer-detail-item">
              <span>{{ __('ui.last_updated') }}</span>
              <strong>{{ $customer->updated_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="customer-detail-summary">
        <div class="customer-stat-card">
          <div class="customer-stat-icon">
            <i data-lucide="shopping-bag"></i>
          </div>
          <div class="customer-stat-info">
            <span>{{ __('ui.total_customer_orders') }}</span>
            <h3>{{ $customer->transactions->count() }}</h3>
            <small>{{ __('ui.recorded_customer_orders') }}</small>
          </div>
        </div>

        <div class="customer-stat-card">
          <div class="customer-stat-icon">
            <i data-lucide="calendar-check"></i>
          </div>
          <div class="customer-stat-info">
            <span>{{ __('ui.customer_since') }}</span>
            <h3>{{ $customer->created_at?->format('d M Y') ?? '-' }}</h3>
            <small>NFM Supply</small>
          </div>
        </div>
      </div>
    </div>

    <div class="customer-directory-card customer-history-card">
      <div class="customer-directory-header">
        <div>
          <h2>{{ __('ui.customer_transaction_history') }}</h2>
          <p>{{ __('ui.customer_transaction_history_description') }}</p>
        </div>
        <span class="customer-history-count">
          {{ $customer->transactions->count() }} {{ __('ui.transactions') }}
        </span>
      </div>

      <div class="customer-table-wrapper">
        <table class="customer-table">
          <thead>
            <tr>
              <th>{{ __('ui.number') }}</th>
              <th>{{ __('ui.transaction_code') }}</th>
              <th>{{ __('ui.transaction_type') }}</th>
              <th>{{ __('ui.transaction_date') }}</th>
              <th>{{ __('ui.total_payment') }}</th>
              <th>{{ __('ui.status') }}</th>
            </tr>
          </thead>

          <tbody>
            @forelse($customer->transactions as $transaction)
              <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                  <strong>{{ $transaction->kode_transaksi }}</strong>
                </td>

                <td>
                  {{ ucfirst($transaction->jenis_transaksi) }}
                </td>

                <td>
                  {{ $transaction->created_at?->format('d M Y') ?? '-' }}
                </td>

                <td class="customer-order-count">
                  Rp {{ number_format((float) $transaction->total_bayar, 0, ',', '.') }}
                </td>

                <td>
                  <span class="status-badge status-{{ $transaction->status_transaksi }}">
                    {{ __('ui.transaction_status_' . $transaction->status_transaksi) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6">
                  <div class="customer-empty-state">
                    <div class="customer-empty-icon">
                      <i data-lucide="shopping-bag"></i>
                    </div>
                    <h3>{{ __('ui.no_customer_transactions') }}</h3>
                    <p>{{ __('ui.no_customer_transactions_description') }}</p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
@endsection