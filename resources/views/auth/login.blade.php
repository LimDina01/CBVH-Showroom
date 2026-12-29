@extends('layouts.app')

@section('title', 'Sign In — CBVH QuickQuote')

@section('content')
<div class="min-h-[82vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-stone-200 overflow-hidden">
        <div class="bg-stone-900 px-8 py-6 text-center border-b border-gold-600/40">
            <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-gold-200 to-gold-600 flex items-center justify-center text-stone-950 font-bold text-lg shadow mb-3">
                CQ
            </div>
            <h1 class="text-xl font-semibold text-white tracking-wide">CBVH QuickQuote</h1>
            <p class="text-xs text-stone-400 mt-1">Showroom QR Pricing, A4 Quote Sheet &amp; BC Sync</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="p-8 space-y-5">
            @csrf

            @if($errors->any())
                <div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', 'sales@cbvh.local') }}" required autofocus
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-gold-600 focus:ring-2 focus:ring-gold-200 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">Password</label>
                <input id="password" type="password" name="password" value="password" required
                       class="w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-gold-600 focus:ring-2 focus:ring-gold-200 outline-none">
            </div>

            <div class="flex items-center justify-between text-xs text-stone-600">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" checked class="rounded border-stone-300 text-gold-600">
                    Remember me
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-stone-900 hover:bg-stone-800 text-white font-medium text-sm transition shadow">
                Sign In to Showroom
            </button>

            <div class="pt-4 border-t border-stone-100">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-2">Demo Staff Accounts (BC Mapped)</div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('sales@cbvh.local')"
                            class="text-left p-2.5 rounded-lg border border-stone-200 hover:border-gold-500 hover:bg-gold-50/50 transition">
                        <div class="font-semibold text-stone-800">Sales Rep</div>
                        <div class="text-stone-500 font-mono text-[11px]">SAL004 · SPE077</div>
                    </button>
                    <button type="button" onclick="fillDemo('admin@cbvh.local')"
                            class="text-left p-2.5 rounded-lg border border-stone-200 hover:border-gold-500 hover:bg-gold-50/50 transition">
                        <div class="font-semibold text-stone-800">IT Admin</div>
                        <div class="text-stone-500 font-mono text-[11px]">IT0004 · SPE077</div>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
