<?php

namespace App\Http\Controllers;

use App\Models\Instructor;

class AboutController extends Controller
{
  public function index()
  {
    $instructors = Instructor::all();
    return view('about', compact('instructors'));
  }
}
