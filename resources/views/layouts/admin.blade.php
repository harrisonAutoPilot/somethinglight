<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Office') — Something Light</title>
    <meta name="theme-color" content="#315331">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Fraunces:opsz,wght@9..144,380;9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=Shantell+Sans:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/light.css') }}?v={{ filemtime(public_path('css/light.css')) }}">
</head>
<body>
<div class="admin">
    <aside class="side">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="mark" aria-hidden="true">SL</span><span class="wordmark">Office</span></a>
        <a href="{{ route('admin.dashboard') }}">Overview</a>
        <a href="{{ route('admin.kitchen') }}">Kitchen today</a>
        <a href="{{ route('admin.orders.index') }}">Orders</a>
        <a href="{{ route('admin.meals.index') }}">Meals</a>
        <a href="{{ route('admin.inventory.index') }}">Inventory</a>
        <a href="{{ route('admin.schedules.index') }}">Schedules & packs</a>
        <a href="{{ route('admin.plans.index') }}">Plans</a>
        <a href="{{ route('admin.subscriptions.index') }}">Subscriptions</a>
        <a href="{{ route('admin.users.index') }}">People</a>
        <a href="{{ route('admin.partners.index') }}">Partners</a>
        <a href="{{ route('admin.discounts.index') }}">Discounts</a>
        <a href="{{ route('admin.locations.index') }}">Delivery areas</a>
        <a href="{{ route('admin.allergens.index') }}">Allergens</a>
        <a href="{{ route('admin.faqs.index') }}">FAQs</a>
        <a href="{{ route('admin.blog.index') }}">Journal</a>
        <a href="{{ route('admin.settings.edit') }}">Shop settings</a>
        <a href="{{ route('home') }}">View shop</a>
        <form action="{{ route('logout') }}" method="post">@csrf<button class="btn small gold" style="margin-top:1rem">Sign out</button></form>
    </aside>
    <section class="main">
        @if (session('status')) <div class="alert">{{ session('status') }}</div> @endif
        @if ($errors->any())
            <div class="errors">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        @yield('content')
    </section>
</div>
<script src="{{ asset('js/lookup.js') }}"></script>
</body>
</html>
