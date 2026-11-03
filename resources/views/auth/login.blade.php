<x-layout.app title="Masuk | Batik Ayu Singhasari">
<div class="mx-auto max-w-md px-4 py-12 sm:py-20"><x-ui.breadcrumb :items="['Masuk'=>null]"/><div class="surface-card p-6 sm:p-8"><p class="label-badge mb-3">Selamat datang kembali</p><h1 class="font-display text-3xl text-soga-dark">Masuk ke Akun</h1><p class="mt-2 text-sm text-soga-muted">Lanjutkan perjalanan Anda bersama wastra Nusantara.</p>
<form method="POST" action="{{ route('auth.login') }}" class="mt-6 space-y-5">@csrf
<div><x-ui.input label="Email" name="email" type="email" :value="old('email')" autocomplete="email" required/>@error('email')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror</div>
<div><x-ui.input label="Kata sandi" name="password" type="password" autocomplete="current-password" required/>@error('password')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror</div>
<x-ui.checkbox label="Ingat saya" name="remember" value="1" :checked="old('remember')"/><x-ui.button type="submit" class="w-full">Masuk</x-ui.button></form>
<p class="mt-6 text-center text-sm text-soga-muted">Belum punya akun? <a class="font-semibold text-soga hover:underline" href="{{ route('auth.register') }}">Daftar sekarang</a></p></div></div>
</x-layout.app>