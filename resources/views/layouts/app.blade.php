
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KasirKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Konten utama --}}
        <div class="flex-1 min-w-0">

            {{-- Navbar --}}
            @include('components.navbar')

            {{-- Isi halaman --}}
            <main class="p-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
