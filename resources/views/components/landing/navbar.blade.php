{{-- Top bar --}}
<div class="topbar-gradient text-white py-2.5 relative z-[60]" style="font-size:.75rem;letter-spacing:.01em;">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="opacity-80 font-medium">Diagnosis gratis, tanpa perlu daftar akun</span>
        </div>
        <div class="hidden sm:flex items-center gap-2.5">
            <span class="opacity-60 font-medium">AC · Laptop · Mesin Cuci · HP Android</span>
            <span class="opacity-40">·</span>
            <a href="{{ auth()->check() ? route('diagnosis.create') : route('register') }}" class="font-bold underline underline-offset-2 hover:opacity-80 transition-opacity">Mulai sekarang</a>
        </div>
    </div>
</div>

{{-- Main nav --}}
<nav
    x-data="{ open: false, scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 }, { passive: true })"
    :class="scrolled ? 'nav-blur shadow-sm' : 'bg-white'"
    class="sticky top-0 inset-x-0 z-50 transition-all duration-300"
    aria-label="Navigasi utama"
    style="border-bottom: 1px solid transparent;"
    :style="scrolled ? 'border-bottom-color: rgba(0,0,0,.06)' : 'border-bottom-color: rgba(0,0,0,.04)'"
>
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0" aria-label="FIXMATE beranda">
                <x-logo-mark class="w-9 h-9" />
                <span class="font-extrabold text-fm-dark" style="font-size:1.25rem;letter-spacing:-.04em;">FIX<span class="text-fm-primary">MATE</span></span>
            </a>

            {{-- Desktop nav --}}
            <div class="hidden lg:flex flex-1 justify-center items-center gap-5 xl:gap-8 px-4">
                @foreach([['home','Beranda'],['how-it-works','Cara Kerja'],['technicians.index','Teknisi'],['about','Tentang']] as [$href, $label])
                <a href="{{ route($href) }}" class="{{ request()->routeIs($href) ? 'text-fm-primary' : 'text-fm-muted' }} hover:text-fm-dark transition-colors duration-200 font-medium" style="font-size:.875rem;letter-spacing:-.005em;">{{ $label }}</a>
                @endforeach
            </div>

            {{-- Desktop buttons --}}
            <div class="hidden lg:flex items-center gap-3 shrink-0">
                @auth
                @include('layouts.partials.dashboard-button')
                <a href="{{ route('diagnosis.create') }}" class="btn-primary text-sm py-2.5 px-5">Mulai Diagnosis</a>
                @include('layouts.partials.user-menu')
                @else
                <a href="{{ route('login') }}" class="text-fm-dark hover:text-fm-primary font-semibold transition-colors" style="font-size:.875rem;letter-spacing:-.005em;">
                    Masuk
                </a>
                <a href="{{ route('diagnosis.create') }}" class="btn-primary text-sm py-2.5 px-5">Mulai Diagnosis</a>
                @endauth
            </div>

            {{-- Mobile hamburger --}}
            <button
                @click="open = !open"
                class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-xl text-fm-dark hover:bg-fm-light transition-colors"
                :aria-expanded="open.toString()"
                aria-label="Buka menu navigasi"
            >
                @auth
                <span data-badge="messages" data-badge-dot class="hidden absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white" aria-label="Ada pesan belum dibaca"></span>
                @endauth
                <svg x-show="!open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- Mobile menu --}}
    <div
        x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden bg-white border-t border-black/[.06] px-5 py-5"
    >
        <div class="flex flex-col gap-1 mb-4">
            @foreach([['home','Beranda'],['how-it-works','Cara Kerja'],['technicians.index','Teknisi'],['about','Tentang']] as [$href, $label])
            <a href="{{ route($href) }}" @click="open=false" class="block py-2.5 text-sm text-fm-dark hover:text-fm-primary transition-colors font-medium">{{ $label }}</a>
            @endforeach
        </div>
        <div class="flex flex-col gap-2.5 pt-4 border-t border-black/[.06]">
            @auth
            <p class="text-xs text-fm-muted">Masuk sebagai <span class="font-semibold text-fm-dark">{{ auth()->user()->name }}</span></p>
            <a href="{{ auth()->user()->dashboardUrl() }}" class="btn-outline text-sm text-center">Dashboard</a>
            @unless(auth()->user()->isAdmin())
            <a href="{{ route(auth()->user()->isTechnician() ? 'technician.messages.index' : 'user.messages.index') }}" class="btn-outline text-sm text-center gap-2">
                Pesan
                <span data-badge="messages" class="hidden min-w-[20px] h-5 px-1.5 rounded-full bg-red-500 text-white text-[11px] font-bold leading-none items-center justify-center">0</span>
            </a>
            @endunless
            @else
            <a href="{{ route('login') }}" class="btn-outline text-sm text-center">Masuk</a>
            @endauth
            <a href="{{ route('diagnosis.create') }}" class="btn-primary text-sm text-center">Mulai Diagnosis</a>
            @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 text-sm font-semibold text-red-600 rounded-xl hover:bg-red-50 transition-colors">Keluar</button>
            </form>
            @endauth
        </div>
    </div>
</nav>
