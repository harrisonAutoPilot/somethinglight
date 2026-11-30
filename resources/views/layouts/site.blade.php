<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Something Light') — meals portioned to the day</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,620&family=Outfit:wght@380;520;650&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/light.css') }}?v={{ filemtime(public_path('css/light.css')) }}">
</head>
<body>
    @if ($sameDayOpen)
        <div class="banner">{{ $banner }}</div>
    @else
        <div class="banner">Same-day pass is closed. Preorder is still open for the next delivery day.</div>
    @endif
    <header class="wrap site-header">
        <a class="brand" href="{{ route('home') }}"><span class="mark">sl</span> Something Light</a>
        <input id="nav-toggle" class="nav-toggle" type="checkbox">
        <label for="nav-toggle" class="menu-btn">Menu</label>
        <nav class="nav">
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('quiz.create') }}">Body quiz</a>
            <a href="{{ route('packs.index') }}">Packs</a>
            <a href="{{ route('build.index') }}">Build a week</a>
            <a href="{{ route('plans.index') }}">Plans</a>
            <a href="{{ route('blog.index') }}">Journal</a>
            <a href="{{ route('cart.index') }}">Tray ({{ $cartCount }})</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Office</a>
                @endif
                <a href="{{ route('account.home') }}">Account</a>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="btn small secondary">Sign out</button></form>
            @else
                <a class="btn small leaf" href="{{ route('login') }}">Sign in</a>
            @endauth
        </nav>
    </header>
    <main class="wrap">
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="wrap cols">
            <div>
                <strong>Something Light</strong>
                <p>Prepared plates for Abuja, sized as cut, maintain, or bulk. Same recipe. Different amount. A price you can see.</p>
            </div>
            <div>
                <a href="{{ route('menu.index') }}">Menu</a><br>
                <a href="{{ route('quiz.create') }}">Calorie quiz</a><br>
                <a href="{{ route('faq') }}">FAQs</a>
            </div>
            <div>
                <a href="{{ route('partners') }}">Creators</a><br>
                <a href="{{ route('professionals') }}">Clinics & coaches</a><br>
                <a href="{{ route('blog.index') }}">Journal</a>
            </div>
            <div>
                <a href="{{ route('legal', 'terms') }}">Terms</a><br>
                <a href="{{ route('legal', 'privacy') }}">Privacy</a><br>
                <a href="{{ route('legal', 'refunds') }}">Refunds</a><br>
                <a href="{{ route('legal', 'cookies') }}">Cookies</a>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/lookup.js') }}"></script>
</body>
</html>
