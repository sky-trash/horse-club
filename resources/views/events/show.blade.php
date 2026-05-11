@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="container my-5">
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        @if($event->image)
        <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}">
        @endif
        <div class="card-body">
          <h1>{{ $event->title }}</h1>
          <p class="text-muted">
            <i class="bi bi-calendar"></i> {{ $event->event_date->format('d.m.Y H:i') }}<br>
            <i class="bi bi-geo-alt"></i> {{ $event->location }}
          </p>
          <h4>Описание</h4>
          <p>{{ $event->description }}</p>

          <h4>Количество участников</h4>
          <p>Всего мест: {{ $event->max_participants }}<br>
            Свободно: {{ $event->available_spots }}</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <h4>Запись на мероприятие</h4>
        </div>
        <div class="card-body">
          @if(auth()->check())
          @if($event->available_spots > 0)
          <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="booking_type" value="event">
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <input type="hidden" name="booking_date" value="{{ $event->event_date }}">

            <div class="mb-3">
              <label>Ваши пожелания</label>
              <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Записаться</button>
          </form>
          @else
          <div class="alert alert-warning">Мест нет</div>
          @endif
          @else
          <p>Для записи необходимо <a href="{{ route('login') }}">войти</a> или <a href="{{ route('register') }}">зарегистрироваться</a></p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection