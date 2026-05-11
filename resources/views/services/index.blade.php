@extends('layouts.app')

@section('title', 'Услуги')

@section('content')
<div class="container my-5">
  <h1 class="text-center mb-4">Наши услуги</h1>

  <!-- Фильтры и сортировка -->
  <div class="row mb-4">
    <div class="col-md-6">
      <form method="GET" class="row g-3">
        <div class="col-auto">
          <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">Все категории</option>
            @foreach($categories as $category)
            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
              {{ $category }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="col-auto">
          <select name="sort" class="form-select" onchange="this.form.submit()">
            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>По названию (А-Я)</option>
            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>По названию (Я-А)</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Сначала дешевые</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Сначала дорогие</option>
          </select>
        </div>
      </form>
    </div>
  </div>

  <!-- Список услуг -->
  <div class="row">
    @foreach($services as $service)
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        @if($service->image)
        <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $service->name }}</h5>
          <p class="card-text">{{ $service->description }}</p>
          <p class="text-primary fw-bold">{{ number_format($service->price) }} ₽</p>
          <p><small>Длительность: {{ $service->duration }}</small></p>
          <a href="{{ route('services.show', $service) }}" class="btn btn-primary">Подробнее</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection