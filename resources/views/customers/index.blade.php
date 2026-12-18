@extends('layouts.app')

@section('title', __('ui.customer_management'))
@section('page-title', __('ui.customer_management'))

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
  / {{ __('ui.master_data') }}
  / {{ __('ui.customers') }}
@endsection

@section('content')

  {{-- PAGE HEADING --}}
  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">{{ __('ui.customer_overview') }}</span>
      <h1>{{ __('ui.customer_management') }}</h1>
      <p>{{ __('ui.customer_description') }}</p>
    </div>

    <a href="{{ route('customers.create') }}" class="btn btn-primary">
      <i data-lucide="user-plus"></i>
      {{ __('ui.add_customer') }}
    </a>
  </div>

  {{-- CUSTOMER STATISTICS --}}
  <div class="customer-stats-grid">

    <div class="customer-stat-card">
      <div class="customer-stat-icon">
        <i data-lucide="users"></i>
      </div>

      <div class="customer-stat-info">
        <span>{{ __('ui.total_customers') }}</span>
        <h3>{{ number_format($totalCustomers) }}</h3>
        <small>{{ __('ui.registered_customers') }}</small>
      </div>
    </div>

    <div class="customer-stat-card">
      <div class="customer-stat-icon">
        <i data-lucide="shopping-bag"></i>
      </div>

      <div class="customer-stat-info">
        <span>{{ __('ui.customers_with_transactions') }}</span>
        <h3>{{ number_format($customersWithTransactions) }}</h3>
        <small>{{ __('ui.customers_who_have_orders') }}</small>
      </div>
    </div>

    <div class="customer-stat-card">
      <div class="customer-stat-icon">
        <i data-lucide="receipt-text"></i>
      </div>

      <div class="customer-stat-info">
        <span>{{ __('ui.total_customer_orders') }}</span>
        <h3>{{ number_format($totalOrders) }}</h3>
        <small>{{ __('ui.recorded_customer_orders') }}</small>
      </div>
    </div>

  </div>

  {{-- CUSTOMER DIRECTORY --}}
  <section class="content-card customer-directory-card">

    <div class="card-heading">
      <div>
        <h3>{{ __('ui.customer_directory') }}</h3>
        <p>{{ __('ui.customer_directory_description') }}</p>
      </div>

      <span class="card-tag">
        {{ number_format($customers->total()) }}
        {{ __('ui.customers') }}
      </span>
    </div>

    {{-- SEARCH --}}
    <div class="customer-search-section">

      <form action="{{ route('customers.index') }}" method="GET" class="customer-search-form">

        <div class="customer-search-input">
          <i data-lucide="search"></i>

          <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('ui.search_customer') }}">
        </div>

        <button type="submit" class="btn btn-primary">
          {{ __('ui.search') }}
        </button>

        @if(request()->filled('search'))
          <a href="{{ route('customers.index') }}" class="btn btn-light">
            <i data-lucide="rotate-ccw"></i>
            {{ __('ui.reset') }}
          </a>
        @endif

      </form>

    </div>

    {{-- TABLE --}}
    <div class="customer-table-wrapper">

      <table class="modern-table customer-table">

        <thead>
          <tr>
            <th>{{ __('ui.number') }}</th>
            <th>{{ __('ui.customer_name') }}</th>
            <th>{{ __('ui.contact_information') }}</th>
            <th>{{ __('ui.total_customer_orders') }}</th>
            <th>{{ __('ui.actions') }}</th>
          </tr>
        </thead>

        <tbody>

          @forelse($customers as $customer)

            <tr>

              <td>
                <span class="customer-number">
                  {{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}
                </span>
              </td>

              <td>
                <div class="customer-identity">

                  <div class="customer-avatar">
                    {{ strtoupper(substr($customer->nama_pelanggan, 0, 1)) }}
                  </div>

                  <div class="customer-identity-info">
                    <strong>{{ $customer->nama_pelanggan }}</strong>
                    <small>
                      {{ __('ui.customer_id') }} #{{ $customer->id }}
                    </small>
                  </div>

                </div>
              </td>

              <td>
                <div class="customer-contact">

                  @if($customer->email)
                    <span>
                      <i data-lucide="mail"></i>
                      {{ $customer->email }}
                    </span>
                  @endif

                  <span>
                    <i data-lucide="phone"></i>
                    {{ $customer->no_hp }}
                  </span>

                  @if($customer->whatsapp)
                    <span>
                      <i data-lucide="message-circle"></i>
                      {{ $customer->whatsapp }}
                    </span>
                  @endif

                </div>
              </td>

              <td>
                <span class="customer-order-count">
                  {{ number_format($customer->transactions_count) }}
                  {{ __('ui.orders') }}
                </span>
              </td>

              <td>
                <div class="table-actions">

                  <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-light btn-icon"
                    title="{{ __('ui.detail') }}">
                    <i data-lucide="eye"></i>
                  </a>

                  <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-light btn-icon"
                    title="{{ __('ui.edit') }}">
                    <i data-lucide="pencil"></i>
                  </a>

                  <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                    onsubmit="return confirm('{{ __('ui.confirm_delete_customer') }}')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-light btn-icon customer-delete-button"
                      title="{{ __('ui.delete') }}">
                      <i data-lucide="trash-2"></i>
                    </button>

                  </form>

                </div>
              </td>

            </tr>

          @empty

                <tr>
                  <td colspan="5">

                    <div class="customer-empty-state">

                      <div class="customer-empty-icon">
                        <i data-lucide="users"></i>
                      </div>

                      <h4>
                        {{ request()->filled('search')
            ? __('ui.customer_search_empty')
            : __('ui.no_customers') }}
                      </h4>

                      <p>
                        {{ request()->filled('search')
            ? __('ui.customer_search_empty_description')
            : __('ui.no_customers_description') }}
                      </p>

                      @if(request()->filled('search'))

                        <a href="{{ route('customers.index') }}" class="btn btn-light">
                          {{ __('ui.reset') }}
                        </a>

                      @else

                        <a href="{{ route('customers.create') }}" class="btn btn-primary">
                          <i data-lucide="user-plus"></i>
                          {{ __('ui.add_customer') }}
                        </a>

                      @endif

                    </div>

                  </td>
                </tr>

          @endforelse

        </tbody>

      </table>

    </div>

    {{-- PAGINATION --}}
    @if($customers->hasPages())

      <div class="customer-pagination">

        <span class="pagination-info">
          {{ __('ui.showing') }}
          {{ $customers->firstItem() }}–{{ $customers->lastItem() }}
          {{ __('ui.of') }}
          {{ $customers->total() }}
          {{ __('ui.customers') }}
        </span>

        {{ $customers->links() }}

      </div>

    @endif

  </section>

@endsection