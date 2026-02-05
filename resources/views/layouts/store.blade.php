<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Shop') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|besley:400,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/css/ecommerce.css'])
    </head>
    <body class="ecom-app">
        <div class="ecom-backdrop" aria-hidden="true"></div>
        @include('partials.store-header')
        <main class="relative z-10">
            <div class="container mx-auto px-4">
                @if (session('success'))
                    <div class="mt-6 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
            @yield('content')
        </main>
        @include('partials.store-footer')
    </body>
</html>
