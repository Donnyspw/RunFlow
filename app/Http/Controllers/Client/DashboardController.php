<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user  = $request->user();
        $events = $user->events()->latest()->take(5)->get();

        $stats = [
            'total'       => $user->events()->count(),
            'pending'     => $user->events()->where('status_event', 'Pending')->count(),
            'in_progress' => $user->events()->where('status_event', 'In Progress')->count(),
            'done'        => $user->events()->where('status_event', 'Done')->count(),
        ];

        return view('client.dashboard', compact('events', 'stats'));
    }
}
