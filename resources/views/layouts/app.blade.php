<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AgroPOS') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    {{-- Tom Select --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">

    {{-- Additional Page Styles --}}
    @stack('styles')

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body
    class="font-sans antialiased bg-slate-50"
    x-data="{ sidebarOpen: false }">

    <div class="min-h-screen bg-slate-50">

        {{-- Mobile Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 lg:hidden">
        </div>

        {{-- Fixed Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 transform bg-gray-900 text-gray-200 shadow-xl transition-transform duration-300 ease-in-out lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="h-screen overflow-y-auto">
                @include('layouts.sidebar')
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex min-h-screen min-w-0 flex-col lg:pl-64">

            {{-- Mobile Header --}}
            <div class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 shadow-sm lg:hidden">

                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white p-2 text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-2">
                    <span class="text-xl">🌱</span>
                    <span class="text-lg font-bold text-green-700">
                        AgroPOS
                    </span>
                </div>

                <div class="h-10 w-10"></div>
            </div>

            {{-- Page Header --}}
            @isset($header)
            <header class="border-b border-slate-200 bg-white shadow-sm">
                <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endisset

            {{-- Main Content --}}
            <main class="flex-1">
                {{ $slot }}
            </main>

        </div>

    </div>

    {{-- Tom Select --}}
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

    {{-- Page Specific Scripts --}}
    @stack('scripts')

</body>

</html>