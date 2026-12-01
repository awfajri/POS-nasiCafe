@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    @php
        $waNumber = preg_replace('/\D/', '', (string) config('nasicafe.cashier_whatsapp'));
        $waTemplate = "Halo Admin/Owner NasiCafe, saya lupa kata sandi dan butuh reset akun:\n\nNama Lengkap: \nEmail: ";
        $waResetUrl = 'https://wa.me/'.$waNumber.'?text='.rawurlencode($waTemplate);
    @endphp

    <div x-data="{ forgotModalOpen: false }" @keydown.escape.window="forgotModalOpen = false" class="rounded-4xl border border-surface-border bg-surface-card p-5">

        <form method="POST" action="{{ route('login.attempt') }}"
            x-data="{ show: false, loading: false }"
            @submit="loading = true"
            @pageshow.window="loading = false">
            @csrf

            <div class="mb-3.5">
                <label for="email" class="block text-[13px] font-medium text-ink-primary mb-1.5">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="masukkan email"
                    class="block w-full h-11 rounded-xl border px-3.5 text-[13px] bg-surface-light text-ink-primary placeholder:text-ink-muted/75 focus:border-brand-500 focus:bg-surface-card focus:outline-none transition {{ $errors->has('email') ? 'border-status-danger' : 'border-surface-border' }}"
                >
                @error('email')
                    <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3.5">
                <label for="password" class="block text-[13px] font-medium text-ink-primary mb-1.5">
                    Password
                </label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        :type="show ? 'text' : 'password'"
                        required
                        autocomplete="current-password"
                        placeholder="masukkan password"
                        class="block w-full h-11 rounded-xl border pl-3.5 pr-10 text-[13px] bg-surface-light text-ink-primary placeholder:text-ink-muted/75 focus:border-brand-500 focus:bg-surface-card focus:outline-none transition {{ $errors->has('password') ? 'border-status-danger' : 'border-surface-border' }}"
                    >
                    <button
                        type="button"
                        @click="show = !show"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-ink-primary hover:text-brand-700 focus:outline-none"
                    >
                        <x-lucide-eye-off x-show="!show" class="h-4 w-4" stroke-width="1.8" />
                        <x-lucide-eye x-show="show" x-cloak class="h-4 w-4" stroke-width="1.8" />
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-4">
                <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-3.5 w-3.5 rounded-[3px] border border-ink-primary/70 bg-surface-card text-brand-700 focus:ring-brand-500"
                    >
                    <span class="text-[12.5px] text-ink-primary">Ingat saya</span>
                </label>

                <button
                    type="button"
                    @click="forgotModalOpen = true"
                    class="text-[12.5px] font-medium text-brand-700 hover:text-brand-900 hover:underline focus:outline-none cursor-pointer"
                >
                    Lupa password?
                </button>
            </div>

            <button
                type="submit"
                :disabled="loading"
                class="w-full h-11 rounded-xl bg-brand-900 px-4 text-[14px] font-medium text-surface-card hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/30 disabled:cursor-not-allowed disabled:opacity-60 transition"
                x-text="loading ? 'Memproses...' : 'Masuk'"
            >
                Masuk
            </button>

            <p class="mt-3.5 text-center text-[12.5px] text-ink-primary">
                Belum Punya Akun?
                <a href="{{ route('register') }}" class="font-medium text-brand-700 hover:text-brand-900 hover:underline">Daftar</a>
            </p>
        </form>

        <!-- Modal Informasi Lupa Password -->
        <div
            x-show="forgotModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            style="display: none;"
            role="dialog"
            aria-modal="true"
            aria-labelledby="forgot-password-modal-title"
        >
            <!-- Backdrop -->
            <div
                x-show="forgotModalOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="forgotModalOpen = false"
                class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs transition-opacity"
            ></div>

            <!-- Modal Card -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="forgotModalOpen"
                    x-transition:enter="ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-md rounded-3xl border border-surface-border bg-surface-card p-6 text-left shadow-xl"
                >
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-brand-900/10 text-brand-900 flex items-center justify-center shrink-0">
                                <x-lucide-key-round class="w-5 h-5" />
                            </span>
                            <h2 id="forgot-password-modal-title" class="text-base font-bold text-ink-primary">
                                Lupa Kata Sandi?
                            </h2>
                        </div>
                        <button
                            type="button"
                            @click="forgotModalOpen = false"
                            aria-label="Tutup modal"
                            class="p-1.5 rounded-xl text-ink-muted hover:text-ink-primary hover:bg-surface-light transition cursor-pointer"
                        >
                            <x-lucide-x class="w-4 h-4" />
                        </button>
                    </div>

                    <p class="text-[13px] leading-relaxed text-ink-primary mb-3">
                        Untuk pemulihan kata sandi akun, silakan hubungi Owner atau Admin operasional NasiCafe untuk dilakukan reset akun.
                    </p>

                    <div class="rounded-2xl bg-surface-light border border-surface-border p-3.5 text-xs text-ink-muted space-y-1 mb-5">
                        <p class="font-semibold text-ink-primary">Format pesan yang disiapkan:</p>
                        <p>Nama Lengkap, dan Email terdaftar.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <a
                            href="{{ $waResetUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full sm:w-auto sm:flex-1 inline-flex items-center justify-center gap-2 h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 text-[13.5px] font-semibold text-white shadow-xs transition"
                        >
                            <x-lucide-message-circle class="w-4 h-4 shrink-0" />
                            <span>Hubungi Admin via WhatsApp</span>
                        </a>
                        <button
                            type="button"
                            @click="forgotModalOpen = false"
                            class="w-full sm:w-auto h-11 rounded-xl border border-surface-border bg-white hover:bg-surface-light px-4 text-[13.5px] font-medium text-ink-primary transition cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection