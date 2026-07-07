<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ambatugrow ERP')</title>

    {{-- In a production Laravel app, replace this CDN tag with your compiled
         Vite/Tailwind build: @vite(['resources/css/app.css','resources/js/app.js']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        forest: {
                            950: '#122317',
                            900: '#173321',
                            800: '#1d3f29',
                            700: '#22492f',
                        },
                        leaf: {
                            600: '#2f8f5b',
                            500: '#3aa76d',
                            400: '#5bbd85',
                        },
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f4f6f5] text-slate-800 antialiased">

    <div class="flex h-screen w-full overflow-hidden">

        {{-- Sidebar --}}
        <x-warehouse.sidebar />

        {{-- Main column --}}
        <div class="flex-1 flex flex-col min-w-0 bg-[#f4f6f5]">

            {{-- Topbar --}}
            @yield('topbar')

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
