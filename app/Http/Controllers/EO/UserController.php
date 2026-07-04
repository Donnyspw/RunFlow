<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::where('role', 'Client')
            ->with('clientProfile')
            ->latest()
            ->paginate(20);

        return view('eo.users.index', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $newStatus = $user->status_akun === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $user->update(['status_akun' => $newStatus]);

        return back()->with('success', "Status akun {$user->name} diubah menjadi {$newStatus}.");
    }
}
