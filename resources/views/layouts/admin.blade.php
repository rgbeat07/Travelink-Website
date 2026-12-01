<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mydesign/admin.css') }}">
</head>
<body class="@yield('body-class')">

    <div class="admin-wrapper">
        @include('components.admin-sidepanel')

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    @yield('modals')
    @stack('scripts')
</body>
</html>
