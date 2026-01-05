<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <header class="app-header">
            <nav class="navbar navbar-expand-md navbar-dark">
                <div class="container d-flex align-items-center">
                    <a class="navbar-brand me-2" href="{{ url('/') }}"></a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar" aria-controls="appNavbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="appNavbar">
                        @unless(request()->routeIs('dashboard'))
                            @if(request()->is('surat-masuk*'))
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('dashboard') }}"><i class="bi bi-house-door-fill me-1" aria-hidden="true"></i>Dashboard</a></li>
                                    <li class="nav-item"><a class="nav-link text-white {{ request()->is('surat-keluar*') ? 'fw-bold' : '' }}" href="{{ route('surat-keluar.index') }}"><i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Surat Keluar</a></li>
                                </ul>
                            @elseif(request()->is('surat-keluar*'))
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('dashboard') }}"><i class="bi bi-house-door-fill me-1" aria-hidden="true"></i>Dashboard</a></li>
                                    <li class="nav-item"><a class="nav-link text-white {{ request()->is('surat-masuk*') ? 'fw-bold' : '' }}" href="{{ route('surat-masuk.index') }}"><i class="bi bi-inbox-fill me-1" aria-hidden="true"></i>Surat Masuk</a></li>
                                </ul>
                            @else
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'fw-bold' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-house-door-fill me-1" aria-hidden="true"></i>Dashboard</a></li>
                                    <li class="nav-item"><a class="nav-link text-white {{ request()->is('surat-masuk*') ? 'fw-bold' : '' }}" href="{{ route('surat-masuk.index') }}"><i class="bi bi-inbox-fill me-1" aria-hidden="true"></i>Surat Masuk</a></li>
                                    <li class="nav-item"><a class="nav-link text-white {{ request()->is('surat-keluar*') ? 'fw-bold' : '' }}" href="{{ route('surat-keluar.index') }}"><i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Surat Keluar</a></li>
                                </ul>
                            @endif
                        @endunless
                    </div>

                    <div class="d-flex align-items-center ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <a class="text-white me-3" href="{{ route('login') }}">Login</a>
                            @endif

                            @if (Route::has('register'))
                                <a class="text-white" href="{{ route('register') }}">Register</a>
                            @endif
                        @else
                            <span class="me-3 text-white">{{ Auth::user()->name }}</span>
                            <a class="text-white" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @endguest
                    </div>
                </div>
            </nav>
        </header>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
