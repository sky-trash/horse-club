<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;

class ContactController extends Controller
{
  public function index()
  {
    return view('contact');
  }

  public function send(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email',
      'message' => 'required|string',
    ]);

    Mail::to('info@horseclub.ru')->send(new ContactMessage($validated));

    return back()->with('success', 'Сообщение отправлено!');
  }
}
