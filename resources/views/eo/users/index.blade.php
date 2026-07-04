@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('nav_users', 'active')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Daftar Pengguna Client</h1>

    <div class="card">
        @if($users->isEmpty())
            <p class="text-gray-400 text-center py-12">Belum ada pengguna client.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b">
                            <th class="pb-3 pr-4">Nama</th>
                            <th class="pb-3 pr-4">Email</th>
                            <th class="pb-3 pr-4">Instansi</th>
                            <th class="pb-3 pr-4">Terdaftar</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4 font-medium">{{ $user->name }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $user->email }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $user->clientProfile?->nama_instansi ?? '-' }}</td>
                            <td class="py-3 pr-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-3 pr-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->status_akun === 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $user->status_akun }}
                                </span>
                            </td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('eo.users.toggle-status', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="text-xs {{ $user->status_akun === 'Aktif' ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }} font-medium hover:underline"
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

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
