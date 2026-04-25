<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan Mobil</title>

    <!-- Font -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans">

<!-- NAVBAR -->
<nav class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center shadow-md">

    <h1 class="font-bold text-lg tracking-wide">🚗 Penjualan Mobil</h1>

    <div class="flex items-center gap-3">

        @auth
            <span class="font-medium">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button 
                    class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" 
               class="bg-white text-blue-600 px-3 py-1 rounded hover:bg-gray-100 transition">
                Login
            </a>

            <a href="{{ route('register') }}" 
               class="bg-green-500 px-3 py-1 rounded hover:bg-green-600 transition">
                Register
            </a>
        @endguest

    </div>

</nav>

<!-- CONTENT WRAPPER -->
<div class="min-h-screen py-8 px-4">
    <div class="max-w-6xl mx-auto">
        @yield('content')
    </div>
</div>

</body>
</html>