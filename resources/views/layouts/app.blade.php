<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Teste') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite('resources/css/app.css')
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <nav class="bg-white shadow-subtle p-4 mb-6">
        <div class="container mx-auto flex items-center justify-between">

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('home') }}" class="py-2 px-4 rounded-full border border-blue-500 text-blue-500 hover:bg-blue-50 transition-colors duration-200">
                        Feed
                    </a>
                    <a href="{{ route('profile.edit') }}" class="py-2 px-4 rounded-full border border-blue-500 text-blue-500 hover:bg-blue-50 transition-colors duration-200">
                        Meu Perfil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button type="submit" class="py-2 px-4 rounded-full border border-red-500 text-red-500 hover:bg-red-50 transition-colors duration-200">
                            Sair
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>