<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: true }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel Flux') }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="h-full bg-gray-100 flex">


    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50 transform transition-transform duration-300 ease-in-out"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-64'">

        {{-- Logo --}}
        <div class="h-16 flex items-center justify-center border-b">
            <span class="text-xl font-bold text-indigo-600">FPWD</span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto p-4 space-y-2">
            <a href="/dashboard" class="flex items-center px-3 py-2 rounded-lg hover:bg-indigo-50 text-gray-700">
                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M13 5v14"></path></svg>
                DASHBOARD
            </a>
            <div>
                <button class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-indigo-50 text-gray-700">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg>
                        PELAPORAN
                    </span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="ml-8 mt-1 space-y-1">
                    <a href="pelaporanbatas/create" class="block px-2 py-1 rounded hover:bg-indigo-100">Monitoring Batas Desa</a>
                    <a href="#" class="block px-2 py-1 rounded hover:bg-indigo-100">Monitoring Penataan Desa</a>
                    <a href="/pelaporannama" class="block px-2 py-1 rounded hover:bg-indigo-100">Monitoring Penamaan dan Kode Desa</a>
                </div>
            </div>
        </nav>

    </aside>

    {{-- Main Content (geser kalau sidebar terbuka) --}}
    <div class="flex-1 flex flex-col min-h-screen transform transition-all duration-300 ease-in-out"
         :class="sidebarOpen ? 'ml-64' : 'ml-0'">

        {{-- Header / Topbar --}}
        <header class="h-16 bg-white shadow flex items-center justify-between px-6">
            <div class="flex items-center space-x-3">
                {{-- Toggle Sidebar --}}
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="relative">
                    <input type="text" placeholder="Search..."
                           class="pl-10 pr-4 py-2 rounded-lg border-gray-300 focus:ring focus:ring-indigo-200"/>
                    <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <button class="p-2 rounded-full hover:bg-gray-100">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path d="M12 8v4l3 3"></path></svg>
                </button>
                <button class="p-2 rounded-full hover:bg-gray-100">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
                <div class="relative">
                    <img src="https://i.pravatar.cc/40" alt="avatar" class="w-10 h-10 rounded-full border"/>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-6 overflow-y-auto">
            {{ $slot ?? '' }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
