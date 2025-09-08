<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title', config('app.name', 'Tukang Listrik Bandung')) - Jasa Instalasi & Perbaikan Listrik Profesional</title>
    <meta name="description" content="@yield('meta_description', 'Layanan profesional instalasi, perbaikan, dan perawatan listrik di Bandung. Tukang listrik berpengalaman, bergaransi, dan harga terjangkau.')">
    <meta name="keywords" content="@yield('meta_keywords', 'tukang listrik bandung, jasa listrik bandung, instalasi listrik, perbaikan listrik, perawatan listrik, teknisi listrik bandung')">
    <meta name="author" content="Tukang Listrik Bandung">
    <meta name="google-site-verification" content="YOUR_VERIFICATION_CODE" />
    <meta name="msvalidate.01" content="YOUR_BING_VERIFICATION_CODE" />
    <meta name="yandex-verification" content="YOUR_YANDEX_VERIFICATION_CODE" />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', config('app.name', 'Tukang Listrik Bandung')) - Jasa Instalasi & Perbaikan Listrik Profesional">
    <meta property="og:description" content="@yield('meta_description', 'Layanan profesional instalasi, perbaikan, dan perawatan listrik di Bandung. Tukang listrik berpengalaman, bergaransi, dan harga terjangkau.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/logo.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', config('app.name', 'Tukang Listrik Bandung')) - Jasa Instalasi & Perbaikan Listrik Profesional">
    <meta property="twitter:description" content="@yield('meta_description', 'Layanan profesional instalasi, perbaikan, dan perawatan listrik di Bandung. Tukang listrik berpengalaman, bergaransi, dan harga terjangkau.')">
    <meta property="twitter:image" content="@yield('og_image', asset('assets/images/logo.png'))">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}" />
    
    <!-- Hreflang Tags -->
    <link rel="alternate" href="{{ url()->current() }}" hreflang="id-id" />
    <link rel="alternate" href="{{ url()->current() }}" hreflang="x-default" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
