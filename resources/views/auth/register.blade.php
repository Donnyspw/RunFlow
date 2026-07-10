@extends('layouts.auth')

@section('title', 'Register Client')
@section('form_width', 'max-w-2xl')

@section('hero_title')
Daftarkan instansi Anda,<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-orange-300">wujudkan event lari.</span>
@endsection

@section('hero_subtitle')
Buat akun Client gratis untuk mengajukan event, memantau progress, dan berkomunikasi langsung dengan Event Organizer.
@endsection

@section('content')
<div>
    <div class="flex items-start justify-between gap-4 mb-7">
        <div>
            <h2 class="text-[1.65rem] font-extrabold text-slate-900 tracking-tight leading-tight">Buat akun Client</h2>
            <p class="text-slate-500 text-sm mt-1.5">Gratis — mulai ajukan event lari pertama Anda.</p>
        </div>
        <a href="{{ route('login') }}" class="text-sm text-primary-600 hover:text-primary-700 font-bold hover:underline underline-offset-2 shrink-0 pt-1">Sudah punya akun?</a>
    </div>

    @if($errors->any())
        <div class="mb-5 flex gap-3 p-3.5 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <x-google-auth-button label="Daftar cepat dengan Google" class="mb-5" />

    <div class="relative mb-5">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
        <div class="relative flex justify-center text-xs"><span class="bg-white px-3 text-slate-400 font-medium">atau isi manual</span></div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Akun <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                    placeholder="Nama pengguna">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                    placeholder="client@example.com">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" required
                    class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                    placeholder="Minimal 8 karakter">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" required
                    class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                    placeholder="Ulangi password">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <p class="text-sm font-bold text-slate-800 mb-3">Profil Client <span class="text-slate-400 font-normal">(opsional)</span></p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Instansi</label>
                    <input type="text" name="nama_instansi" value="{{ old('nama_instansi') }}"
                        class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                        placeholder="PT/Komunitas/Instansi">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama PIC</label>
                    <input type="text" name="nama_pic" value="{{ old('nama_pic') }}"
                        class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                        placeholder="Penanggung jawab">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                        class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                        placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}"
                        class="auth-input w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none transition-all duration-200"
                        placeholder="Alamat instansi">
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold py-3 rounded-xl transition-all duration-300 text-sm shadow-lg shadow-primary-600/25 hover:shadow-xl hover:shadow-primary-600/30 hover:-translate-y-px active:translate-y-0">
            Daftar sebagai Client
        </button>
    </form>
</div>
@endsection
