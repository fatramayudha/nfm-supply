<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login | NFM Supply</title>
  <meta name="theme-color" content="#45443C">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>

<body class="login-page">

  <main class="login-wrapper">

    <section class="login-brand-panel">
      <div class="login-brand-content">

        <div class="login-logo">
          <img src="{{ asset('images/nfm-supply-logo.png') }}" alt="NFM Supply">
        </div>

        <p class="login-eyebrow">YOUR TRUSTED BUSINESS PARTNER</p>

        <h1>NFM SUPPLY</h1>

        <p class="login-brand-description">
          {{ app()->getLocale() === 'id'
  ? 'Satu ruang kerja untuk mengelola produk, pelanggan, reseller, dan operasional bisnis.'
  : 'One workspace to manage products, customers, resellers, and business operations.' }}
        </p>

        <div class="login-brand-footer">
          BUSINESS MANAGEMENT SYSTEM
        </div>

      </div>
    </section>

    <section class="login-form-panel">

      <div class="login-form-container">

        <div class="login-heading">
          <span class="login-small-label">
            NFM SUPPLY WORKSPACE
          </span>

          <h2>
            {{ app()->getLocale() === 'id'
  ? 'Selamat Datang'
  : 'Welcome Back' }}
          </h2>

          <p>
            {{ app()->getLocale() === 'id'
  ? 'Silakan masuk untuk melanjutkan ke dashboard.'
  : 'Please sign in to continue to your dashboard.' }}
          </p>
        </div>

        @if(session('success'))
          <div class="login-success">
            {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div class="login-error">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
          @csrf

          <div class="login-field">
            <label for="email">
              {{ app()->getLocale() === 'id'
  ? 'Alamat Email'
  : 'Email Address' }}
            </label>

            <div class="login-input-wrapper">
              <i data-lucide="mail"></i>

              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@nfmsupply.com"
                autocomplete="username" required autofocus>
            </div>
          </div>

          <div class="login-field">
            <label for="password">
              {{ app()->getLocale() === 'id'
  ? 'Kata Sandi'
  : 'Password' }}
            </label>

            <div class="login-input-wrapper">
              <i data-lucide="lock-keyhole"></i>

              <input type="password" id="password" name="password" placeholder="••••••••"
                autocomplete="current-password" required>
            </div>
          </div>

          <label class="login-remember">
            <input type="checkbox" name="remember" value="1">
            <span>
              {{ app()->getLocale() === 'id'
  ? 'Ingat saya'
  : 'Remember me' }}
            </span>
          </label>

          <button type="submit" class="login-submit">
            {{ app()->getLocale() === 'id'
  ? 'Masuk ke Dashboard'
  : 'Sign In to Dashboard' }}

            <i data-lucide="arrow-right"></i>
          </button>

        </form>

        <div class="login-bottom">
          <span>NFM Supply &copy; {{ date('Y') }}</span>
          <span>Your Trusted Business Partner</span>
        </div>

      </div>

    </section>

  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.lucide) {
        window.lucide.createIcons();
      }
    });
  </script>

</body>

</html>