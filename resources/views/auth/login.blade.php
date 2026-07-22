<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-8 rounded shadow w-96">
        @csrf
        <h2 class="text-xl font-bold mb-4">Login</h2>

        @if ($errors->any())
            <div class="bg-red-200 p-2 mb-3 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="w-full border p-2 mb-3 rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-3 rounded" required>

        <button type="submit" class="bg-blue-600 text-white w-full p-2 rounded">Login</button>
        <p class="mt-3 text-sm">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600">Register</a></p>
    </form>
</body>
</html>