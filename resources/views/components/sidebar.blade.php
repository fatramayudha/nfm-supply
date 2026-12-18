<aside class="sidebar" id="sidebar" aria-label="Main navigation">

  {{-- BRAND --}}
  <div class="sidebar-brand">
    <div class="brand-logo">
      <img src="{{ asset('images/nfm-supply-logo.png') }}" alt="NFM Supply Logo">
    </div>

    <div class="brand-info">
      <h2>NFM SUPPLY</h2>
      <span>{{ __('ui.tagline') }}</span>
    </div>
  </div>

  {{-- NAVIGATION --}}
  <nav class="sidebar-menu">

    {{-- MAIN MENU --}}
    <div class="menu-group">
      <p class="menu-label">{{ __('ui.main_menu') }}</p>

      <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard"></i>
        <span>{{ __('ui.dashboard') }}</span>
      </a>
    </div>

    {{-- MASTER DATA --}}
    <div class="menu-group">
      <p class="menu-label">{{ __('ui.master_data') }}</p>

      <a href="{{ route('categories.index') }}"
        class="menu-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <i data-lucide="folders"></i>
        <span>{{ __('ui.categories') }}</span>
      </a>

      <a href="{{ route('products.index') }}" class="menu-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <i data-lucide="package"></i>
        <span>{{ __('ui.products') }}</span>
      </a>

      <a href="{{ route('reseller-tiers.index') }}"
        class="menu-item {{ request()->routeIs('reseller-tiers.*') ? 'active' : '' }}">
        <i data-lucide="layers"></i>
        <span>{{ __('ui.reseller_tiers') }}</span>
      </a>

      <a href="{{ route('resellers.index') }}"
        class="menu-item {{ request()->routeIs('resellers.*') ? 'active' : '' }}">
        <i data-lucide="users"></i>
        <span>{{ __('ui.resellers') }}</span>
      </a>

      <a href="{{ route('customers.index') }}"
        class="menu-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
        <i data-lucide="user-round"></i>
        <span>{{ __('ui.customers') }}</span>
      </a>
    </div>

    {{-- TRANSACTION --}}
    <div class="menu-group">
      <p class="menu-label">{{ __('ui.transaction') }}</p>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="receipt-text"></i>
        <span>{{ __('ui.transactions') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="credit-card"></i>
        <span>{{ __('ui.payments') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="truck"></i>
        <span>{{ __('ui.shipments') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>
    </div>

    {{-- INVENTORY --}}
    <div class="menu-group">
      <p class="menu-label">{{ __('ui.inventory') }}</p>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="arrow-left-right"></i>
        <span>{{ __('ui.stock_movements') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="package-check"></i>
        <span>{{ __('ui.stock_reservations') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>
    </div>

    {{-- BUSINESS INTELLIGENCE --}}
    <div class="menu-group">
      <p class="menu-label">{{ __('ui.business_intelligence') }}</p>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="chart-no-axes-combined"></i>
        <span>{{ __('ui.reports') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>

      <a href="#" class="menu-item menu-disabled" aria-disabled="true">
        <i data-lucide="sparkles"></i>
        <span>{{ __('ui.recommendations') }}</span>
        <small>{{ __('ui.coming_soon') }}</small>
      </a>
    </div>

  </nav>


  {{-- FOOTER --}}
  <div class="sidebar-footer">

    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
      @csrf

      <button type="submit" class="sidebar-logout-button">
        <i data-lucide="log-out"></i>

        <span>
          {{ app()->getLocale() === 'id' ? 'Keluar' : 'Logout' }}
        </span>
      </button>
    </form>

    <span class="sidebar-version">NFM Supply v1.0</span>

    <span class="sidebar-copyright">
      {{ __('ui.sidebar_description') }}
    </span>

  </div>


</aside>