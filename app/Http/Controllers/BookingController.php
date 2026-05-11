<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Event;
use App\Mail\BookingConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
  }

  public function create(Request $request)
  {
    $type = $request->get('type', 'service');
    $services = Service::where('is_active', true)->get();
    $events = Event::where('event_date', '>', now())->get();

    return view('bookings.create', compact('services', 'events', 'type'));
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'booking_type' => 'required|in:service,event',
      'service_id' => 'required_if:booking_type,service|nullable|exists:services,id',
      'event_id' => 'required_if:booking_type,event|nullable|exists:events,id',
      'booking_date' => 'required|date|after:now',
    ]);

    $booking = Booking::create([
      'user_id' => auth()->id(),
      'service_id' => $request->service_id,
      'event_id' => $request->event_id,
      'booking_date' => $request->booking_date,
      'status' => 'confirmed',
      'notes' => $request->notes,
    ]);

    // Отправка подтверждения по email
    Mail::to(auth()->user()->email)->send(new BookingConfirmation($booking));

    return redirect()->route('profile')->with('success', 'Запись успешно создана! Подтверждение отправлено на email.');
  }
}
