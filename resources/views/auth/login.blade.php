<!DOCTYPE html>
<html lang="en">
<head>
  <script>
    (function() {
      const savedTheme = localStorage.getItem('khadilu-theme') || 'theme-business-light';
      document.documentElement.className = savedTheme;
    })();
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Khadilu Phone Hub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Syne:wght@700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="auth-body">

  <div class="auth-bg-grid"></div>

  <!-- Floating Theme Selector -->
  <div class="theme-toggle-login" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
    <select id="loginThemeSelector" class="theme-select" style="width: auto; height: 34px !important; padding: 4px 10px !important; font-size: 0.8rem !important;">
      <option value="theme-business-light">💼 Emerald Prestige</option>
      <option value="theme-corporate-dark">🛠️ Midnight Amber</option>
      <option value="theme-cyber-original">👾 Cyber Command</option>
    </select>
  </div>

  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="logo-badge">📱</div>
        <h1 class="logo-title">Khadilu Phone Hub</h1>
        <p class="logo-sub">Inventory Management System</p>
      </div>

      @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter username" autocomplete="username" required autofocus>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="current-password" required>
            <span class="toggle-password" id="togglePassword">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </span>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full" style="margin-top: 12px; height: 44px; font-weight: 800;">
          Sign In
        </button>
      </form>
    </div>

    <div class="auth-tagline">
      <span>Track every phone.</span>
      <span>Every naira.</span>
      <span>Every time.</span>
    </div>
  </div>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    const eyeIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
    const eyeOffIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

    if (togglePassword && passwordInput) {
      togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.innerHTML = type === 'password' ? eyeIcon : eyeOffIcon;
      });
    }

    const loginThemeSelector = document.getElementById('loginThemeSelector');
    if (loginThemeSelector) {
      loginThemeSelector.value = localStorage.getItem('khadilu-theme') || 'theme-business-light';
      loginThemeSelector.addEventListener('change', function() {
        const selectedTheme = this.value;
        localStorage.setItem('khadilu-theme', selectedTheme);
        document.documentElement.className = selectedTheme;
      });
    }
  </script>
</body>
</html>
