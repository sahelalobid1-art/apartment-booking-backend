<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم')</title>
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
</head>
<body>

    <header>
        <nav>...</nav>
    </header>

    <main class="py-4">
        @yield('content') {{-- هذا هو المكان الذي سيتم فيه عرض محتوى الـ dashboard --}}
    </main>

    <footer>
        </footer>

    </body>
</html>
