<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Khadilu Phone Hub</title>
    <script>
        (() => {
            const themes = ['theme-business-light', 'theme-corporate-dark', 'theme-cyber-original'];
            const savedTheme = localStorage.getItem('khadilu-theme');
            document.documentElement.className = themes.includes(savedTheme) ? savedTheme : themes[0];
        })();
    </script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
