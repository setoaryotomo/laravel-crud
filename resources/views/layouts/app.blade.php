<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow p-4 flex justify-between">
        <div class="font-bold">Laravel CRUD App</div>
        <div>
            @auth
                <span class="mr-4">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <a href="{{ route('produk.index') }}" class="mr-4">Produk</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mr-4">Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-200 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>