
<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Error</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 flex items-center justify-center min-h-screen">

<div class="text-center px-6">

    <h1 class="text-7xl font-extrabold text-indigo-600">
        @yield('code')
    </h1>

    <h2 class="text-2xl font-semibold mt-4">
        @yield('title')
    </h2>

    <p class="text-gray-600 mt-2 max-w-md mx-auto">
        @yield('message')
    </p>

    <div class="mt-6 flex justify-center gap-3">
        <a href="{{ url('/') }}"
           class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            Kembali Halaman Utama
        </a>

        <a href="javascript:history.back()"
           class="px-5 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition">
            Kembali
        </a>
    </div>

</div>

</body>
</html>
