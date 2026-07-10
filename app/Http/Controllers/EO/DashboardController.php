<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total_events'  => Event::count(),
            'pending'       => Event::where('status_event', 'Pending')->count(),
            'in_progress'   => Event::where('status_event', 'In Progress')->count(),
            'done'          => Event::where('status_event', 'Done')->count(),
            'total_clients' => User::where('role', 'Client')->count(),
        ];

        $query = Event::with('client')->latest();

        if ($request->filled('search')) {
            $query->where('nama_event', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status_event', $request->status);
        }

        $events = $query->paginate(15)->withQueryString();

        return view('eo.dashboard', compact('stats', 'events'));
    }
}
