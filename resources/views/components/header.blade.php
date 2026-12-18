<header class="top-header">

  {{-- LEFT SECTION --}}
  <div class="header-left">

    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar" aria-expanded="true"
      title="Toggle sidebar">
      <i data-lucide="panel-left"></i>
    </button>

    <div class="header-page">
      <span class="header-eyebrow">NFM SUPPLY WORKSPACE</span>
      <h3>@yield('page-title', __('ui.dashboard'))</h3>
    </div>

  </div>

  {{-- RIGHT SECTION --}}
  <div class="header-right">

    {{-- LANGUAGE SWITCHER --}}
    <div class="language-switcher">

      <button type="button" class="language-button" id="languageButton" aria-expanded="false"
        aria-controls="languageMenu" aria-haspopup="true">
        <i data-lucide="languages"></i>

        <span>
          {{ app()->getLocale() === 'id' ? 'Indonesia' : 'English' }}
        </span>

        <i data-lucide="chevron-down"></i>
      </button>

      <div class="language-menu" id="languageMenu">

        <form action="{{ route('language.switch', 'id') }}" method="POST">
          @csrf

          <button type="submit" class="language-option {{ app()->getLocale() === 'id' ? 'active' : '' }}">
            🇮🇩 Bahasa Indonesia

            @if(app()->getLocale() === 'id')
              <i data-lucide="check"></i>
            @endif
          </button>
        </form>

        <form action="{{ route('language.switch', 'en') }}" method="POST">
          @csrf

          <button type="submit" class="language-option {{ app()->getLocale() === 'en' ? 'active' : '' }}">
            🇬🇧 English

            @if(app()->getLocale() === 'en')
              <i data-lucide="check"></i>
            @endif
          </button>
        </form>

      </div>

    </div>

    {{-- DATE --}}
    <div class="header-date">
      <i data-lucide="calendar-days"></i>

      <span>
        {{ now()->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
      </span>
    </div>

    {{-- NOTIFICATIONS --}}
    <button type="button" class="header-icon" aria-label="{{ __('ui.notifications') }}"
      title="{{ __('ui.notifications') }}">
      <i data-lucide="bell"></i>
      <span class="notification-indicator"></span>
    </button>

    {{-- PROFILE --}}
    <div class="header-profile">

      <div class="profile-avatar">
        <i data-lucide="user-round"></i>
      </div>

      <div class="profile-info">
        <strong>
          {{ auth()->user()->name ?? 'Administrator' }}
        </strong>

        <span>{{ __('ui.administrator') }}</span>
      </div>

    </div>

  </div>

</header>

{{-- HEADER INTERACTIONS --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {

    const languageButton = document.getElementById('languageButton');
    const languageMenu = document.getElementById('languageMenu');
    const languageSwitcher = document.querySelector('.language-switcher');

    if (!languageButton || !languageMenu || !languageSwitcher) {
      return;
    }

    function closeLanguageMenu() {
      languageMenu.classList.remove('show');
      languageButton.setAttribute('aria-expanded', 'false');
    }

    function toggleLanguageMenu() {
      const isOpen = languageMenu.classList.toggle('show');

      languageButton.setAttribute(
        'aria-expanded',
        String(isOpen)
      );
    }

    languageButton.addEventListener('click', function () {
      toggleLanguageMenu();
    });

    document.addEventListener('click', function (event) {
      if (!languageSwitcher.contains(event.target)) {
        closeLanguageMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeLanguageMenu();
      }
    });

  });
</script>