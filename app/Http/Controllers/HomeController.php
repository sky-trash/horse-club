<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::where('event_date', '>', now())
            ->orderBy('event_date')
            ->take(3)
            ->get();

        $services = Service::where('is_active', true)->take(4)->get();

        return view('home', compact('upcomingEvents', 'services'));
    }
}
