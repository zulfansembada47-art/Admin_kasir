
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fafafa">

    <title>@yield('title', 'KasirKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fafafa] font-sans text-[#171717] antialiased selection:bg-[#b9382c]/15 selection:text-[#171717]">

    <div class="min-h-screen flex">

        {{-- Overlay mobile sidebar --}}
        <div id="sidebar-backdrop"
             class="fixed inset-0 z-30 hidden bg-[#171717]/25 transition-opacity duration-200 lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Konten utama --}}
        <div class="flex flex-1 min-w-0 flex-col">

            {{-- Navbar --}}
            @include('components.navbar')

            {{-- Isi halaman --}}
            <main class="flex-1 px-5 py-6 sm:px-6 lg:px-8 lg:py-8">
                <div class="mx-auto w-full max-w-[1440px]">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');

            if (!sidebar || !backdrop) return;

            function setSidebar(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            if (openBtn) openBtn.addEventListener('click', () => setSidebar(true));
            if (closeBtn) closeBtn.addEventListener('click', () => setSidebar(false));
            backdrop.addEventListener('click', () => setSidebar(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setSidebar(false);
            });
        })();
    </script>

</body>
</html>
