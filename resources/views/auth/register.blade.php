<x-layout.app title="Daftar | Batik Ayu Singhasari">
<div class="mx-auto max-w-md px-4 py-12 sm:py-20"><x-ui.breadcrumb :items="['Daftar'=>null]"/><div class="surface-card p-6 sm:p-8"><p class="label-badge mb-3">Paguyuban Wastra Singhasari</p><h1 class="font-display text-3xl text-soga-dark">Buat Akun</h1><p class="mt-2 text-sm text-soga-muted">Simpan pesanan, alamat, dan perjalanan wastra Anda.</p>
<form method="POST" action="{{ route('auth.store') }}" class="mt-6 space-y-5">@csrf
<div><x-ui.input label="Nama lengkap" name="name" :value="old('name')" autocomplete="name" required/>@error('name')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror</div>
<div><x-ui.input label="Email" name="email" type="email" :value="old('email')" autocomplete="email" required/>@error('email')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror</div>
<div><x-ui.input label="Nomor telepon (opsional)" name="phone" type="tel" :value="old('phone')" autocomplete="tel"/></div>
<div><x-ui.input label="Kata sandi" name="password" type="password" autocomplete="new-password" required/>@error('password')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror</div>
<div><x-ui.input label="Ulangi kata sandi" name="password_confirmation" type="password" autocomplete="new-password" required/></div>
<x-ui.button type="submit" class="w-full">Daftar</x-ui.button></form>
<p class="mt-6 text-center text-sm text-soga-muted">Sudah punya akun? <a class="font-semibold text-soga hover:underline" href="{{ route('login') }}">Masuk</a></p></div></div>
</x-layout.app>