@extends('layouts.app')

@section('title', 'О клубе')

@section('content')
<div class="container my-5">
  <h1 class="text-center mb-4">О нашем клубе</h1>

  <!-- История клуба -->
  <div class="row mb-5">
    <div class="col-md-6">
      <img src="https://via.placeholder.com/500x300?text=История+клуба" class="img-fluid rounded" alt="История клуба">
    </div>
    <div class="col-md-6">
      <h3>Наша история</h3>
      <p>Конный клуб был основан в 2010 году с целью популяризации конного спорта и здорового образа жизни. За годы работы мы обучили более 1000 учеников, воспитали чемпионов и создали дружное сообщество любителей лошадей.</p>
      <p>Наш клуб - это не просто место для занятий, это настоящая конная семья, где каждый найдет себе занятие по душе.</p>
    </div>
  </div>

  <!-- Команда -->
  <h2 class="text-center mb-4">Наша команда</h2>
  <div class="row">
    @foreach($instructors as $instructor)
    <div class="col-md-4 mb-4">
      <div class="card h-100 text-center">
        @if($instructor->photo)
        <img src="{{ asset('storage/' . $instructor->photo) }}" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="{{ $instructor->name }}">
        @else
        <img src="https://via.placeholder.com/150" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px;" alt="{{ $instructor->name }}">
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $instructor->name }}</h5>
          <h6 class="text-muted">{{ $instructor->position }}</h6>
          <p class="card-text">{{ $instructor->bio }}</p>
          <p><small>Опыт: {{ $instructor->experience_years }} лет</small></p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection