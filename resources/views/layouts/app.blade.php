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
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Overview' }} — Khadilu Phone Hub</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

  <!-- Third Party Stacks -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  @stack('styles')
</head>
<body>
  <div class="hub-shell">
    @php
      $currentUser = auth()->user();
      $isAdmin = $currentUser->isAdmin();
      $canViewManagement = in_array($currentUser->role, ['admin', 'sub-admin'], true);
    @endphp
    <aside class="hub-sidebar" id="hubSidebar">
      <a class="hub-brand" href="{{ route('dashboard') }}">
        <span class="hub-brand-mark">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg>
        </span>
        <span>
          <span class="hub-brand-name">Khadilu</span>
          <span class="hub-brand-caption">PHONE HUB · WORKSPACE</span>
        </span>
      </a>

      <nav class="hub-nav" aria-label="Main navigation">
        <div class="hub-nav-group">
          <div class="hub-nav-label">Workspace</div>
          <a href="{{ route('dashboard') }}" class="hub-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('inventory.index') }}" class="hub-nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3z"></path><path d="m7 16.5-4.74-2.85"></path><path d="m7 16.5 5-3"></path><path d="M7 16.5v5.17"></path><path d="M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5z"></path><path d="m17 16.5-5-3"></path><path d="m17 16.5 4.74-2.85"></path><path d="M17 16.5v5.17"></path><path d="M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0z"></path><path d="M12 8 7.26 5.15"></path><path d="m12 8 4.74-2.85"></path><path d="M12 13.5V8"></path></svg>
            <span>Inventory</span>
          </a>
          <a href="{{ route('inventory.bulk_stock') }}" class="hub-nav-link {{ request()->routeIs('inventory.bulk_stock') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22V12"></path><path d="M16 17h6"></path><path d="M19 14v6"></path><path d="M21 10.535V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.729l7 4a2 2 0 0 0 2 .001l1.675-.955"></path><path d="M3.29 7 12 12l8.71-5"></path><path d="m7.5 4.27 8.997 5.148"></path></svg>
            <span>Stock entry</span>
          </a>
          @if($isAdmin)
            <a href="{{ route('inventory.bulk_prices') }}" class="hub-nav-link {{ request()->routeIs('inventory.bulk_prices') ? 'active' : '' }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
              <span>Bulk pricing</span>
            </a>
          @endif
        </div>

        <div class="hub-nav-group">
          <div class="hub-nav-label">Operations</div>
          <a href="{{ route('sales.pos') }}" class="hub-nav-link {{ request()->routeIs('sales.pos') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
            <span>Point of sale</span>
          </a>
          <a href="{{ route('repairs.index') }}" class="hub-nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.106-3.105c.32-.322.863-.22.983.218a6 6 0 0 1-8.259 7.057l-7.91 7.91a1 1 0 0 1-2.999-3l7.91-7.91a6 6 0 0 1 7.057-8.259c.438.12.54.662.219.984z"></path></svg>
            <span>Repairs</span>
          </a>
          @if($canViewManagement)
            <a href="{{ route('returns.index') }}" class="hub-nav-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 17V3"></path><path d="m6 11 6 6 6-6"></path><path d="M19 21H5"></path></svg>
              <span>Returns</span>
            </a>
            <a href="{{ route('customers.index') }}" class="hub-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 21a8 8 0 0 0-16 0"></path><circle cx="10" cy="8" r="5"></circle><path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3"></path></svg>
              <span>Customers &amp; debts</span>
            </a>
          @endif
        </div>

        @if($canViewManagement)
          <div class="hub-nav-group">
            <div class="hub-nav-label">Insights</div>
            <a href="{{ route('sales.history') }}" class="hub-nav-link {{ request()->routeIs('sales.history') ? 'active' : '' }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>
              <span>Sales history</span>
            </a>
          </div>
        @endif

        @if($canViewManagement)
        <div class="hub-nav-group">
          <div class="hub-nav-label">{{ $isAdmin ? 'Administration' : 'Management' }}</div>
          @if($isAdmin)
          <a href="{{ route('inventory.low_stock') }}" class="hub-nav-link {{ request()->routeIs('inventory.low_stock') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path><path d="M12 22V12"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><path d="m7.5 4.27 9 5.15"></path></svg>
            <span>Low stock</span>
          </a>
          <a href="{{ route('inventory.analyze') }}" class="hub-nav-link {{ request()->routeIs('inventory.analyze') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16v5"></path><path d="M16 14.639V21"></path><path d="M20 10.656V21"></path><path d="m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15"></path><path d="M4 18.463V21"></path><path d="M8 14.656V21"></path></svg>
            <span>Stock analysis</span>
          </a>
          @endif
          <a href="{{ route('reports.closing') }}" class="hub-nav-link {{ request()->routeIs('reports.closing') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v3"></path><path d="M16 2v3"></path><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M8 13h.01"></path><path d="M12 13h.01"></path><path d="M16 13h.01"></path><path d="M8 17h.01"></path><path d="M12 17h.01"></path><path d="M16 17h.01"></path></svg>
            <span>Daily closing</span>
          </a>
          <a href="{{ route('reports.income_statement') }}" class="hub-nav-link {{ request()->routeIs('reports.income_statement') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path><path d="M12 18V6"></path></svg>
            <span>Income statement</span>
          </a>
          <a href="{{ route('expenses.index') }}" class="hub-nav-link {{ request()->routeIs('expenses.index') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="2"></rect><line x1="2" x2="22" y1="10" y2="10"></line><path d="M6 14h2"></path></svg>
            <span>Expenses</span>
          </a>
          @if($isAdmin)
          <a href="{{ route('attributes.index') }}" class="hub-nav-link {{ request()->routeIs('attributes.index') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
            <span>Product attributes</span>
          </a>
          <a href="{{ route('audit.index') }}" class="hub-nav-link {{ request()->routeIs('audit.index') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
            <span>Audit log</span>
          </a>
          <a href="{{ route('users.index') }}" class="hub-nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
            <span>Manage users</span>
          </a>
          @endif
        </div>
        @endif
      </nav>

      <div class="hub-sidebar-bottom">
        <label class="hub-theme-control">
          <span class="hub-theme-label">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z"></path><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle></svg>
            Appearance
          </span>
          <select id="sidebarThemeSelector" class="hub-theme-select">
            <option value="theme-business-light">Emerald Prestige</option>
            <option value="theme-corporate-dark">Midnight Amber</option>
            <option value="theme-cyber-original">Cyber Command</option>
          </select>
        </label>

        <a href="{{ route('profile') }}" class="hub-user-card" title="My Profile">
          <span class="hub-avatar">{{ strtoupper(substr(trim(auth()->user()->full_name ?: 'K'), 0, 1)) }}</span>
          <span class="hub-user-copy">
            <span class="hub-user-name">{{ auth()->user()->full_name }}</span>
            <span class="hub-user-role">{{ auth()->user()->role }} account</span>
          </span>
        </a>

        <form action="{{ route('logout') }}" method="POST" id="logout-form">
          @csrf
          <button type="submit" class="hub-nav-link hub-logout" title="Sign out" onclick="return confirm('Are you sure you want to logout?')">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 17 5-5-5-5"></path><path d="M21 12H9"></path><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path></svg>
            <span>Sign out</span>
          </button>
        </form>
      </div>
    </aside>

    <button type="button" id="sidebarOverlay" aria-label="Close navigation" class="hub-mobile-overlay"></button>

    <main class="hub-main">
      <header class="hub-topbar">
        <div class="hub-topbar-left">
          <button type="button" id="mobileToggle" class="hub-mobile-menu" aria-label="Open menu" aria-expanded="false">
            <svg id="menuIconOpen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16"></path><path d="M4 12h16"></path><path d="M4 19h16"></path></svg>
            <svg id="menuIconClose" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
          </button>
          <span class="hub-breadcrumb">Workspace <span aria-hidden="true">/</span> <strong>{{ $title ?? 'Overview' }}</strong></span>
        </div>
        <div class="hub-topbar-right">
          <span class="hub-date">{{ date('D, j M Y') }}</span>
          <a class="hub-primary-button" href="{{ route('sales.pos') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
            New sale
          </a>
        </div>
      </header>

      <div class="hub-content">
        @if(session('success'))
          <div class="hub-flash" role="status">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if(session('error'))
          <div class="hub-flash error" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        @if(!empty($title))
          <div class="hub-page-heading">
            <div>
              <div class="hub-eyebrow"><span class="hub-eyebrow-dot"></span> Khadilu Phone Hub</div>
              <h1>{{ $title }}</h1>
            </div>
          </div>
        @endif

        @yield('content')
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const themes = ['theme-business-light', 'theme-corporate-dark', 'theme-cyber-original'];
      const themeSelector = document.getElementById('sidebarThemeSelector');
      if (themeSelector) {
        const savedTheme = localStorage.getItem('khadilu-theme');
        const activeTheme = themes.includes(savedTheme) ? savedTheme : themes[0];
        document.documentElement.className = activeTheme;
        themeSelector.value = activeTheme;
        themeSelector.addEventListener('change', (e) => {
          const newTheme = themes.includes(e.target.value) ? e.target.value : themes[0];
          document.documentElement.className = newTheme;
          localStorage.setItem('khadilu-theme', newTheme);
        });
      }

      const mobileToggle = document.getElementById('mobileToggle');
      const sidebar = document.getElementById('hubSidebar');
      const overlay = document.getElementById('sidebarOverlay');
      const iconOpen = document.getElementById('menuIconOpen');
      const iconClose = document.getElementById('menuIconClose');

      const setSidebarOpen = (open) => {
        if (!sidebar || !overlay || !mobileToggle) return;
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('visible', open);
        mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        mobileToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        if (iconOpen && iconClose) {
          iconOpen.style.display = open ? 'none' : '';
          iconClose.style.display = open ? '' : 'none';
        }
      };

      if (mobileToggle && sidebar && overlay) {
        mobileToggle.addEventListener('click', () => {
          setSidebarOpen(!sidebar.classList.contains('open'));
        });
        overlay.addEventListener('click', () => setSidebarOpen(false));
        sidebar.querySelectorAll('a').forEach((link) => {
          link.addEventListener('click', () => setSidebarOpen(false));
        });
      }

      if (window.jQuery && jQuery.fn.select2) {
        const $ = window.jQuery;

        window.initSearchableSelects = (root = document) => {
          $(root).find('select.select2-search, select.select2-filter').each(function () {
            const $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
              return;
            }

            const isFilter = $select.hasClass('select2-filter');
            const $modal = $select.closest('.modal');
            const hasEmptyOption = $select.find('option[value=""]').length > 0;
            const placeholder = $select.data('placeholder') || (hasEmptyOption ? $select.find('option[value=""]').first().text().trim() : undefined);
            const allowClear = $select.data('allow-clear') === true || $select.data('allow-clear') === 'true' || (isFilter && hasEmptyOption);

            const config = {
              width: isFilter ? 'resolve' : '100%',
              minimumResultsForSearch: 0,
              allowClear: Boolean(allowClear && hasEmptyOption),
              placeholder: allowClear && hasEmptyOption ? placeholder : undefined,
            };

            if ($modal.length) {
              config.dropdownParent = $modal;
            }

            $select.select2(config);

            $select.on('select2:select select2:clear', () => {
              this.dispatchEvent(new Event('change', { bubbles: true }));
            });
          });
        };

        $(document).on('select2:open', () => {
          const searchField = document.querySelector('.select2-container--open .select2-search__field');
          if (searchField) {
            searchField.focus();
          }
        });

        window.initSearchableSelects(document);
      }
    });
  </script>

  @stack('scripts')
</body>
</html>
