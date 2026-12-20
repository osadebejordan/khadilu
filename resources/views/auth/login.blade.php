<!DOCTYPE html>
<html lang="en">
<head>
  <script>
    (() => {
      const themes = ['theme-business-light', 'theme-corporate-dark', 'theme-cyber-original'];
      const savedTheme = localStorage.getItem('khadilu-theme');
      document.documentElement.className = themes.includes(savedTheme) ? savedTheme : themes[0];
    })();
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Khadilu Phone Hub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="auth-body">

  <div class="auth-bg-grid"></div>

  <!-- Floating Theme Selector -->
  <div class="theme-toggle-login" style="position: absolute; top: 20px; right: 20px; z-index: 100;">
    <select id="loginThemeSelector" class="theme-select" style="width: auto; height: 34px !important; padding: 4px 10px !important; font-size: 0.8rem !important;">
      <option value="theme-business-light">Emerald Prestige</option>
      <option value="theme-corporate-dark">Midnight Amber</option>
      <option value="theme-cyber-original">Cyber Command</option>
    </select>
  </div>

  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="hub-brand-mark auth-brand-mark">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg>
        </div>
        <h1 class="logo-title">Khadilu Phone Hub</h1>
        <p class="logo-sub">Workspace · Inventory Management</p>
      </div>

      @if(session('error'))
        <div class="hub-flash error" role="alert">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="hub-flash error" role="alert">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
          <span>{{ $errors->first() }}</span>
        </div>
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
            <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="hub-primary-button btn-full" style="margin-top: 12px; min-height: 44px; font-size: 0.9rem;">
          Sign in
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

    const eyeIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
    const eyeOffIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.8 10.8 0 0 1-1.444 2.49"></path><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"></path><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"></path><path d="m2 2 20 20"></path></svg>`;

    if (togglePassword && passwordInput) {
      togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.innerHTML = type === 'password' ? eyeIcon : eyeOffIcon;
      });
    }

    const themes = ['theme-business-light', 'theme-corporate-dark', 'theme-cyber-original'];
    const loginThemeSelector = document.getElementById('loginThemeSelector');
    if (loginThemeSelector) {
      const savedTheme = localStorage.getItem('khadilu-theme');
      const activeTheme = themes.includes(savedTheme) ? savedTheme : themes[0];
      loginThemeSelector.value = activeTheme;
      document.documentElement.className = activeTheme;
      loginThemeSelector.addEventListener('change', function() {
        const selectedTheme = themes.includes(this.value) ? this.value : themes[0];
        localStorage.setItem('khadilu-theme', selectedTheme);
        document.documentElement.className = selectedTheme;
      });
    }
  </script>
</body>
</html>
