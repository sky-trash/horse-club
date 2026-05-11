@extends('layouts.app')

@section('title', 'Мероприятия')

@section('content')
<div class="container my-5">
  <h1 class="text-center mb-4">Предстоящие мероприятия</h1>

  <div class="row">
    @foreach($events as $event)
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        @if($event->image)
        <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $event->title }}</h5>
          <p class="card-text">{{ Str::limit($event->description, 150) }}</p>
          <p><i class="bi bi-calendar"></i> {{ $event->event_date->format('d.m.Y H:i') }}</p>
          <p><i class="bi bi-geo-alt"></i> {{ $event->location }}</p>
          <p><i class="bi bi-people"></i> Свободно мест: {{ $event->available_spots }} из {{ $event->max_participants }}</p>
          <a href="{{ route('events.show', $event) }}" class="btn btn-primary">Подробнее и запись</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  {{ $events->links() }}
</div>
@endsection