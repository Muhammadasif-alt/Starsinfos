<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.analytics')
    @include('partials.adsense')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @include('partials.seo', $seo ?? [])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('schema')
</head>
<body>
    @include('partials.header')

    @yield('hero')

    <main class="wrap">
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="cookie-bar" data-cookie-bar hidden>
        <p>We use cookies to improve your experience and for advertising. See our privacy policy in the footer.</p>
        <button type="button" class="btn" data-cookie-accept>Accept</button>
    </div>
</body>
</html>
