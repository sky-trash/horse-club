<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth');
  }

  public function index()
  {
    $user = auth()->user();
    $bookings = $user->bookings()->with(['service', 'event'])->orderBy('created_at', 'desc')->get();

    return view('profile.index', compact('user', 'bookings'));
  }

  public function update(Request $request)
  {
    $user = auth()->user();

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:users,email,' . $user->id,
      'phone' => 'nullable|string|max:20',
    ]);

    $user->update($validated);

    return redirect()->route('profile')->with('success', 'Данные успешно обновлены!');
  }

  public function updatePassword(Request $request)
  {
    $validated = $request->validate([
      'current_password' => 'required|current_password',
      'password' => 'required|string|min:8|confirmed',
    ]);

    auth()->user()->update([
      'password' => Hash::make($validated['password']),
    ]);

    return redirect()->route('profile')->with('success', 'Пароль успешно изменен!');
  }
}
