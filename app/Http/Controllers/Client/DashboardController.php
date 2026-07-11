<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total'       => $user->events()->count(),
            'pending'     => $user->events()->where('status_event', 'Pending')->count(),
            'in_progress' => $user->events()->where('status_event', 'In Progress')->count(),
            'done'        => $user->events()->where('status_event', 'Done')->count(),
        ];

        $query = $user->events()->latest();

        if ($request->filled('status')) {
            $query->where('status_event', $request->status);
        }

        $events = $query->paginate(10)->withQueryString();

        return view('client.dashboard', compact('events', 'stats'));
    }
}
