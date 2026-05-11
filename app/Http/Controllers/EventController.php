<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
  public function index()
  {
    $events = Event::where('event_date', '>', now())
      ->orderBy('event_date')
      ->paginate(9);

    return view('events.index', compact('events'));
  }

  public function show($id)
  {
    $event = Event::findOrFail($id);
    return view('events.show', compact('event'));
  }
}
