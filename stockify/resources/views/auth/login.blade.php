<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Stockify</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-10 bg-white rounded-2xl shadow-sm border border-gray-200">
        <!-- Judul -->
        <h1 class="text-center text-sm font-medium tracking-wide text-gray-800">STOCKIFY</h1>
        <p class="text-center text-gray-600 mt-1 mb-8">Login to your account</p>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" required autofocus
                   class="mt-1 mb-6 w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-md
                          focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">

            <!-- Password -->
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" type="password" name="password" required
                   class="mt-1 mb-8 w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-md
                          focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400">

            <!-- Tombol Login -->
            <button type="submit"
                class="w-full py-3 text-black bg-blue-500 hover:bg-blue-600
                       font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                Login
            </button>
        </form>
    </div>
</body>
</html>
