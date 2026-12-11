<x-guest-layout>
    <!-- Panel Kiri: Showcase Fitur & Branding KostHub -->
    <div class="hidden lg:flex lg:w-7/12 relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-indigo-900 text-white p-12 flex-col justify-between">
        <!-- Dekorasi Cahaya Latar -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[28rem] h-[28rem] bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff12_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none"></div>

        <!-- Header Brand -->
        <div class="relative z-10 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center backdrop-blur-xs group-hover:bg-indigo-500/30 transition">
                    <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-white">Kost<span class="text-indigo-400">Hub</span></span>
                    <span class="block text-[11px] text-indigo-300/80 font-medium">Property & Billing Automation</span>
                </div>
            </a>

            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 border border-white/15 text-indigo-200 backdrop-blur-xs">
                v1.0 &bull; Operasional Terpadu
            </span>
        </div>

        <!-- Konten Utama Hero -->
        <div class="relative z-10 max-w-xl space-y-6 my-auto py-8">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Penagihan Otomatis & Pencatatan Meteran Real-Time
            </div>

            <h1 class="text-4xl font-extrabold tracking-tight leading-tight text-white">
                Kelola Hunian Kost Lebih Rapi, Transparan, dan Bebas Salah Hitung.
            </h1>

            <p class="text-sm text-indigo-200/90 leading-relaxed">
                Satu platform terintegrasi untuk memantau okupansi kamar, mencatat meteran listrik & air bulanan, menerbitkan invoice otomatis, hingga menangani laporan perbaikan fasilitas penghuni.
            </p>

            <!-- Kartu Highlight Fitur -->
            <div class="grid grid-cols-2 gap-3.5 pt-2">
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs space-y-1.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-400/20 text-amber-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-white">Meteran Listrik & Air</h3>
                    <p class="text-[11px] text-indigo-200/75 leading-relaxed">Hitung selisih kWh & m³ otomatis langsung terhubung ke tagihan.</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs space-y-1.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-400/20 text-emerald-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-white">Verifikasi Pembayaran</h3>
                    <p class="text-[11px] text-indigo-200/75 leading-relaxed">Unggah bukti transfer nominal pasti & audit laporan laba rugi.</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs space-y-1.5">
                    <div class="w-8 h-8 rounded-lg bg-sky-400/20 text-sky-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-white">Kontrak Check-In / Out</h3>
                    <p class="text-[11px] text-indigo-200/75 leading-relaxed">Arsip KTP terenkripsi, deposit, dan status kamar tersinkronisasi.</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs space-y-1.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-400/20 text-rose-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-white">Tiket Perbaikan Cepat</h3>
                    <p class="text-[11px] text-indigo-200/75 leading-relaxed">Laporan kerusakan kamar dengan prioritas urgensi & bukti foto.</p>
                </div>
            </div>
        </div>

        <!-- Footer Panel Kiri -->
        <div class="relative z-10 flex items-center justify-between text-xs text-indigo-300/70 border-t border-white/10 pt-5">
            <span>&copy; {{ date('Y') }} KostHub Management System</span>
            <span>Role: Owner &bull; Penjaga &bull; Penghuni</span>
        </div>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div
        class="w-full lg:w-5/12 flex items-center justify-center p-6 sm:p-12 bg-white"
        x-data="{
            email: '{{ old('email') }}',
            password: '',
            showPassword: false,
            fillDemo(demoEmail) {
                this.email = demoEmail;
                this.password = 'password';
            }
        }"
    >
        <div class="w-full max-w-md space-y-7">
            <!-- Header Mobile Brand -->
            <div class="flex lg:hidden items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-xs">
                    K
                </div>
                <span class="text-xl font-extrabold text-gray-900">Kost<span class="text-indigo-600">Hub</span></span>
            </div>

            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selamat Datang Kembali</h2>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                    Masuk menggunakan akun pengelola atau penghuni untuk mengakses dashboard operasional kost.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            x-model="email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="role@kost.test"
                            class="block w-full pl-10 pr-3.5 py-2.5 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition"
                        />
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-gray-700">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            x-model="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="block w-full pl-10 pr-10 py-2.5 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 transition"
                            title="Tampilkan / Sembunyikan Sandi"
                        >
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/30">
                        <span class="text-xs text-gray-600 font-medium">Ingat sesi login saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold rounded-xl shadow-md shadow-indigo-600/20 transition flex items-center justify-center gap-2"
                >
                    <span>Masuk ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Quick Fill Akun Demo (Untuk Pengujian Cepat) -->
            <div class="pt-5 border-t border-gray-100 space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Isi Cepat Akun Demo (Password: password)</p>
                <div class="grid grid-cols-3 gap-2">
                    <button
                        type="button"
                        @click="fillDemo('owner@kost.test')"
                        class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-indigo-300 hover:bg-indigo-50/60 text-left transition group"
                    >
                        <span class="block text-xs font-bold text-gray-800 group-hover:text-indigo-700">Owner</span>
                        <span class="block text-[10px] text-gray-400 truncate">Pemilik Kost</span>
                    </button>

                    <button
                        type="button"
                        @click="fillDemo('penjaga@kost.test')"
                        class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-indigo-300 hover:bg-indigo-50/60 text-left transition group"
                    >
                        <span class="block text-xs font-bold text-gray-800 group-hover:text-indigo-700">Penjaga</span>
                        <span class="block text-[10px] text-gray-400 truncate">Operasional</span>
                    </button>

                    <button
                        type="button"
                        @click="fillDemo('penghuni@kost.test')"
                        class="px-2.5 py-2 rounded-xl border border-gray-200 hover:border-indigo-300 hover:bg-indigo-50/60 text-left transition group"
                    >
                        <span class="block text-xs font-bold text-gray-800 group-hover:text-indigo-700">Penghuni</span>
                        <span class="block text-[10px] text-gray-400 truncate">Kamar A-01</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>