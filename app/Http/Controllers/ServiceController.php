<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
  public function index(Request $request)
  {
    $query = Service::where('is_active', true);

    // Фильтрация по категории
    if ($request->has('category') && $request->category != '') {
      $query->where('category', $request->category);
    }

    // Сортировка
    $sort = $request->get('sort', 'name_asc');
    switch ($sort) {
      case 'price_asc':
        $query->orderBy('price', 'asc');
        break;
      case 'price_desc':
        $query->orderBy('price', 'desc');
        break;
      case 'name_desc':
        $query->orderBy('name', 'desc');
        break;
      default:
        $query->orderBy('name', 'asc');
    }

    $services = $query->get();
    $categories = Service::where('is_active', true)->distinct()->pluck('category');

    return view('services.index', compact('services', 'categories'));
  }

  public function show($id)
  {
    $service = Service::findOrFail($id);
    return view('services.show', compact('service'));
  }
}
