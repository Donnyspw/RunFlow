@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('nav_users', 'active')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Daftar Pengguna Client</h1>
        <p class="text-gray-400 text-sm mt-1">Kelola status akun seluruh Client terdaftar</p>
    </div>

    <div class="card">
        @if($users->isEmpty())
            <div class="text-center py-20">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-semibold mb-1">Belum ada pengguna Client</p>
                <p class="text-gray-400 text-sm">Client yang mendaftar akan muncul di sini</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 pr-4">Pengguna</th>
                            <th class="pb-3 pr-4">Instansi</th>
                            <th class="pb-3 pr-4">Terdaftar</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="py-3.5 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4 text-gray-500">{{ $user->clientProfile?->nama_instansi ?? '—' }}</td>
                            <td class="py-3.5 pr-4 text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-3.5 pr-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->status_akun === 'Aktif' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $user->status_akun === 'Aktif' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                    {{ $user->status_akun }}
                                </span>
                            </td>
                            <td class="py-3.5">
                                <form method="POST" action="{{ route('eo.users.toggle-status', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors {{ $user->status_akun === 'Aktif' ? 'text-red-600 hover:text-white bg-red-50 hover:bg-red-500 border border-red-200 hover:border-red-500' : 'text-green-600 hover:text-white bg-green-50 hover:bg-green-500 border border-green-200 hover:border-green-500' }}"
                                        onclick="return confirm('Ubah status akun {{ $user->name }}?')">
                                        {{ $user->status_akun === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
