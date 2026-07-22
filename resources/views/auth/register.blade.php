<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <form method="POST" action="{{ route('register') }}" class="bg-white p-8 rounded shadow w-96">
        @csrf
        <h2 class="text-xl font-bold mb-4">Register</h2>

        @if ($errors->any())
            <div class="bg-red-200 p-2 mb-3 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input type="text" name="name" placeholder="Nama" value="{{ old('name') }}" class="w-full border p-2 mb-3 rounded" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="w-full border p-2 mb-3 rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full border p-2 mb-3 rounded" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full border p-2 mb-3 rounded" required>

        <button type="submit" class="bg-blue-600 text-white w-full p-2 rounded">Daftar</button>
        <p class="mt-3 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600">Login</a></p>
    </form>
</body>
</html>