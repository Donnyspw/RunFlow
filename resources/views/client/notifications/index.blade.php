@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
            <p class="text-gray-500 text-sm">Pembaruan status pengajuan dan event Anda</p>
        </div>
        <form method="POST" action="{{ route('client.notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn-secondary text-sm">Tandai semua dibaca</button>
        </form>
    </div>

    <div class="card p-0 overflow-hidden">
        @forelse($notifications as $notification)
            <a href="{{ route('client.notifications.read', $notification) }}"
               class="flex items-start gap-3 px-5 py-4 border-b border-gray-100 hover:bg-slate-50 transition {{ $notification->isUnread() ? 'bg-primary-50/40' : '' }}">
                <div class="w-9 h-9 rounded-xl {{ $notification->isUnread() ? 'bg-primary-100 text-primary-600' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-gray-900 {{ $notification->isUnread() ? '' : 'font-medium text-gray-700' }}">{{ $notification->pesan }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @if($notification->isUnread())
                    <span class="w-2 h-2 rounded-full bg-primary-500 mt-2 flex-shrink-0"></span>
                @endif
            </a>
        @empty
            <div class="text-center py-16">
                <p class="text-gray-500 font-semibold">Belum ada notifikasi</p>
            </div>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>
@endsection
