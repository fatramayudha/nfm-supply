<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', __('ui.dashboard')) | NFM Supply</title>

  <meta name="description" content="NFM Supply - Your Trusted Business Partner">
  <meta name="theme-color" content="#45443C">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <script src="https://unpkg.com/lucide@latest" defer></script>

  @stack('styles')
</head>

<body>

  <div class="app-wrapper" id="appWrapper">

    {{-- SIDEBAR --}}
    @include('components.sidebar')

    {{-- MOBILE OVERLAY --}}
    <button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Close navigation menu"
      tabindex="-1"></button>

    {{-- MAIN CONTENT --}}
    <div class="main-wrapper">

      @include('components.header')

      <main class="main-content">

        @hasSection('breadcrumb')
          <div class="breadcrumb">
            @yield('breadcrumb')
          </div>
        @endif

        @include('components.flash-message')

        @yield('content')

      </main>

      {{-- FOOTER --}}
      <footer class="app-footer">
        <p>
          &copy; {{ date('Y') }} NFM Supply.
          {{ __('ui.all_rights_reserved') }}
        </p>

        <span>{{ __('ui.tagline') }}</span>
      </footer>

    </div>
  </div>

  @stack('scripts')

  {{-- GLOBAL INITIALIZATION --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      const appWrapper = document.getElementById('appWrapper');
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebarToggle');
      const sidebarOverlay = document.getElementById('sidebarOverlay');

      const mobileQuery = window.matchMedia('(max-width: 650px)');

      if (window.lucide) {
        window.lucide.createIcons();
      }

      function openMobileSidebar() {
        if (!mobileQuery.matches) return;

        appWrapper.classList.add('mobile-sidebar-open');
        sidebarToggle?.setAttribute('aria-expanded', 'true');
        document.body.classList.add('sidebar-no-scroll');
      }

      function closeMobileSidebar() {
        appWrapper.classList.remove('mobile-sidebar-open');
        sidebarToggle?.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('sidebar-no-scroll');
      }

      if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {

          if (mobileQuery.matches) {
            const isOpen = appWrapper.classList.contains('mobile-sidebar-open');

            if (isOpen) {
              closeMobileSidebar();
            } else {
              openMobileSidebar();
            }

            return;
          }

          const isCollapsed = appWrapper.classList.toggle('sidebar-collapsed');

          sidebarToggle.setAttribute(
            'aria-expanded',
            String(!isCollapsed)
          );
        });
      }

      sidebarOverlay?.addEventListener('click', closeMobileSidebar);

      sidebar?.querySelectorAll('.menu-item:not(.menu-disabled)').forEach(function (link) {
        link.addEventListener('click', function () {
          if (mobileQuery.matches) {
            closeMobileSidebar();
          }
        });
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
          closeMobileSidebar();
        }
      });

      mobileQuery.addEventListener('change', function () {
        closeMobileSidebar();
        appWrapper.classList.remove('sidebar-collapsed');
      });

    });
  </script>

</body>

</html>