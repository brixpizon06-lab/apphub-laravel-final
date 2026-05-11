<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'App Hub' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/apphub.css') }}">
</head>
<body>
    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    @yield('content')

    <script src="{{ asset('assets/apphub.js') }}"></script>
</body>
</html>
