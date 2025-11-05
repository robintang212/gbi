<x-guest-layout>

    {{-- NAVBAR --}}
    <header class="bg-white/90 backdrop-blur sticky top-0 z-40 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg bg-blue-900 text-white grid place-items-center font-bold">GBI</div>
                <span class="font-semibold text-lg text-slate-900">GBI Grace of God</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}" class="hover:text-blue-900">Beranda</a>
                <a href="{{ route('profil') }}" class="hover:text-blue-900">Profil</a>
                <a href="{{ route('kegiatan') }}" class="hover:text-blue-900">Kegiatan</a>
                <a href="{{ route('renungan') }}" class="hover:text-blue-900">Renungan</a>
                <a href="{{ route('pelayanan') }}" class="hover:text-blue-900">Pelayanan</a>
                <a href="{{ route('donasi') }}" class="hover:text-blue-900">Donasi</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/admin/dashboard') }}" class="text-sm font-medium hover:text-blue-900">Admin</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-blue-900">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium hover:text-blue-900">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold text-white bg-blue-900 hover:bg-blue-950">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- HERO SECTION --}}
    <section class="relative">
        <img src="{{ asset('images/hero.jpg') }}" class="w-full h-[420px] md:h-[520px] object-cover">

        <div class="absolute inset-0 bg-gradient-to-t from-blue-950/70 via-blue-900/30 to-transparent"></div>

        <div class="absolute inset-0 flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl text-white">
                    <p class="text-sm tracking-widest uppercase mb-2 text-amber-300">Selamat datang</p>

                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">
                        GBI Grace of God — <span class="text-amber-300">Sembahe Baru</span>
                    </h1>

                    <p class="mt-4 text-slate-100/90">
                        Mari bersekutu, bertumbuh, dan melayani bersama. Tuhan Yesus Memberkati.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('kegiatan') }}" class="px-5 py-2.5 font-semibold bg-amber-400 text-blue-950 rounded-xl hover:bg-amber-300">
                            Lihat Jadwal Ibadah
                        </a>

                        <a href="{{ route('donasi') }}" class="px-5 py-2.5 font-semibold text-white border border-white/60 rounded-xl hover:bg-white/10">
                            Donasi & Persembahan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-guest-layout>
