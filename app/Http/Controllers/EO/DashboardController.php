<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_events'    => Event::count(),
            'pending'         => Event::where('status_event', 'Pending')->count(),
            'in_progress'     => Event::where('status_event', 'In Progress')->count(),
            'done'            => Event::where('status_event', 'Done')->count(),
            'total_clients'   => User::where('role', 'Client')->count(),
        ];

        $recentEvents = Event::with('client')->latest()->take(5)->get();

        return view('eo.dashboard', compact('stats', 'recentEvents'));
    }
}
