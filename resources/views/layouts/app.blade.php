<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CBVH QuickQuote')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#fbf8f1',
                            100: '#f5edd9',
                            200: '#e9d8b0',
                            500: '#b8893c',
                            600: '#9c6f2a',
                            700: '#7d5620',
                        }
                    }
                }
            }
        }
    </script>
    @stack('head')
</head>
<body class="bg-stone-50 text-stone-900 min-h-screen antialiased">
    @auth
    @if(!request()->boolean('kiosk'))
    <header class="bg-stone-900 text-stone-100 border-b border-gold-600/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('quotes.index') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gold-200 to-gold-600 flex items-center justify-center text-stone-950 font-bold text-sm shadow">
                        CQ
                    </div>
                    <div>
                        <div class="font-semibold tracking-wide text-sm leading-tight text-white">CBVH QuickQuote</div>
                        <div class="text-[11px] text-stone-400 leading-tight">Showroom Inquiry & BC Sync</div>
                    </div>
                </a>
                <nav class="flex items-center gap-1 overflow-x-auto">
                    <a href="{{ route('catalog.index') }}"
                       class="shrink-0 px-3 py-1.5 rounded-md text-xs sm:text-sm font-medium transition {{ request()->routeIs('catalog.*') ? 'bg-stone-800 text-gold-200' : 'text-stone-300 hover:text-white hover:bg-stone-800/60' }}">
                        Showroom Catalog
                    </a>
                    <a href="{{ route('quotes.index') }}"
                       class="shrink-0 px-3 py-1.5 rounded-md text-xs sm:text-sm font-medium transition {{ request()->routeIs('quotes.index') ? 'bg-stone-800 text-gold-200' : 'text-stone-300 hover:text-white hover:bg-stone-800/60' }}">
                        Drafts & Quotes
                    </a>
                    <a href="{{ route('quotes.create') }}"
                       class="shrink-0 px-3 py-1.5 rounded-md text-xs sm:text-sm font-medium transition {{ request()->routeIs('quotes.create') ? 'bg-gold-600 text-white' : 'bg-gold-600/90 text-white hover:bg-gold-500' }}">
                        + New QuickQuote
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden md:flex flex-col items-end text-xs">
                    <span class="font-medium text-stone-100">{{ auth()->user()->name }}</span>
                    <span class="text-stone-400">
                        BC User: <span class="text-gold-200 font-mono">{{ auth()->user()->bc_user_id ?: 'N/A' }}</span>
                        · Rep: <span class="text-gold-200 font-mono">{{ auth()->user()->bc_salesperson_code ?: 'N/A' }}</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-md text-xs font-medium bg-stone-800 hover:bg-stone-700 text-stone-200 border border-stone-700 transition">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </header>
    @endif
    @endauth

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
