<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Something Light') — Eat right. Feel light.</title>
    <meta name="theme-color" content="#c05f3d">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Fraunces:opsz,wght@9..144,380;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=Shantell+Sans:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/light.css') }}?v={{ filemtime(public_path('css/light.css')) }}">
</head>
<body class="@yield('body-class')">
    <header class="wrap site-header">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="Something Light"></a>
        <input id="nav-toggle" class="nav-toggle" type="checkbox">
        <label for="nav-toggle" class="menu-btn">Menu</label>
        <nav class="nav">
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('quiz.create') }}">Body quiz</a>
            <div class="nav-drop">
                <button type="button" class="nav-drop-label">About Us</button>
                <div class="nav-drop-panel">
                    {{-- <p>About Us</p> --}}
                    <a href="{{ route('about.show', 'why') }}">Why "Something Light?"</a>
                    <a href="{{ route('about.show', 'founder') }}">About the Founder</a>
                    <a href="{{ route('about.show', 'subscription') }}">I Don't Like Stress Subscription</a>
                    <a href="{{ route('quiz.create') }}">The Calorie Calculator</a>
                </div>
            </div>
            {{-- <a href="{{ route('packs.index') }}">Packs</a> --}}
            {{-- <a href="{{ route('build.index') }}">Build a week</a> --}}
            {{-- <a href="{{ route('plans.index') }}">Plans</a> --}}
            <a href="{{ route('blog.index') }}">Journal</a>
            <a href="{{ route('cart.index') }}">Cart ({{ $cartCount }})</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Office</a>
                @endif
                <a href="{{ route('account.home') }}">Account</a>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="btn small secondary">Sign out</button></form>
            @else
                <a class="btn small zobo" href="{{ route('login') }}">Sign in</a>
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
                <img class="brand-logo footer-logo" src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="Something Light">
                <p>Wholesome Nigerian plates for Abuja. You eat, we count. Same recipe, two sizes, and no lecture with the meal.</p>
            </div>
            <div>
                <a href="{{ route('menu.index') }}">Menu</a><br>
                <a href="{{ route('quiz.create') }}">You eat, we count</a><br>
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
