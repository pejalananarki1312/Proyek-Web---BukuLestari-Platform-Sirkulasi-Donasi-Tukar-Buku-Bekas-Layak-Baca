<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BukuLestari') }}</title>

    <!-- Memuat CSS Tailwind dan JavaScript bawaan Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Sidebar Kiri: Biru Laut Dalam -->
        <aside class="w-full md:w-64 shrink-0 bg-sky-900 text-sky-50 flex flex-col justify-between p-5">
            <div>
                <!-- Identitas Brand -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 pb-6 mb-6 border-b border-sky-800">
                    <div class="w-10 h-10 rounded-xl bg-teal-100 text-sky-900 font-bold text-lg flex items-center justify-center shrink-0">
                        B
                    </div>
                    <div>
                        <div class="font-bold text-lg leading-tight text-white">BukuLestari</div>
                        <div class="text-xs text-sky-200">Berbagi bacaan, jaga bumi.</div>
                    </div>
                </a>

                <!-- Grup Menu Utama -->
                <p class="text-[11px] font-semibold uppercase tracking-wider text-sky-300 px-3 mb-2">
                    Menu Utama
                </p>
                <nav class="space-y-1 mb-6">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-sky-800 text-white border border-sky-700' : 'text-sky-100 hover:bg-sky-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                        </svg>
                        <span>Ringkasan</span>
                    </a>

                    <!-- Menu placeholder sampai modul tabelnya dibuat -->
                    <a href="#" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-sky-200/80 hover:bg-sky-800/50 hover:text-white transition">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.8 5.48 9.25 5 7.5 5S4.2 5.48 3 6.25v13C4.2 18.48 5.75 18 7.5 18s3.3.48 4.5 1.25m0-13C13.2 5.48 14.75 5 16.5 5c1.75 0 3.3.48 4.5 1.25v13C19.8 18.48 18.25 18 16.5 18c-1.75 0-3.3.48-4.5 1.25" />
                            </svg>
                            Katalog Buku
                        </span>
                        <span class="text-[10px] bg-sky-800/80 text-sky-200 px-2 py-0.5 rounded-full">Segera</span>
                    </a>

                    <a href="#" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-sky-200/80 hover:bg-sky-800/50 hover:text-white transition">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                            Permintaan Saya
                        </span>
                        <span class="text-[10px] bg-sky-800/80 text-sky-200 px-2 py-0.5 rounded-full">Segera</span>
                    </a>

                    <a href="#" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-sky-200/80 hover:bg-sky-800/50 hover:text-white transition">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                            Dampak Literasi
                        </span>
                        <span class="text-[10px] bg-sky-800/80 text-sky-200 px-2 py-0.5 rounded-full">Segera</span>
                    </a>
                </nav>

                <!-- Grup Menu Akun -->
                <p class="text-[11px] font-semibold uppercase tracking-wider text-sky-300 px-3 mb-2">
                    Akun
                </p>
                <nav class="space-y-1">
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-sky-800 text-white border border-sky-700' : 'text-sky-100 hover:bg-sky-800/70 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Pengaturan Profil
                    </a>

                    <!-- Tombol Logout (wajib POST + @csrf demi keamanan Laravel) -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-200 hover:bg-rose-400/15 hover:text-white transition text-left">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <!-- Area Konten Kanan: Putih Kabut -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Bar Atas (Breadcrumb & Profil User) -->
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between gap-4">
                <div class="text-sm text-slate-500">
                    BukuLestari / <span class="text-sky-900 font-semibold">{{ request()->routeIs('profile.*') ? 'Pengaturan Profil' : 'Ringkasan' }}</span>
                </div>

                <!-- Avatar beraksen pasir hangat -->
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-bold text-sm flex items-center justify-center">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight text-right sm:text-left">
                        <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-500">{{ ucfirst(Auth::user()->role ?? 'penerima') }}</div>
                    </div>
                </div>
            </header>

            <!-- Isi Halaman Utama -->
            <main class="flex-1 p-6 md:p-8 max-w-6xl w-full mx-auto">
                @isset($header)
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>