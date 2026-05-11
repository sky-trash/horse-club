@extends('layouts.app')

@section('title', $service->name)

@section('content')
<div class="container my-5">
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        @if($service->image)
        <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
        @endif
        <div class="card-body">
          <h1>{{ $service->name }}</h1>
          <h3 class="text-primary">{{ number_format($service->price) }} ₽</h3>
          <p><strong>Длительность:</strong> {{ $service->duration }}</p>
          <p><strong>Категория:</strong> {{ $service->category }}</p>
          <h4>Описание</h4>
          <p>{{ $service->description }}</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <h4>Запись на услугу</h4>
        </div>
        <div class="card-body">
          @if(auth()->check())
          <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="booking_type" value="service">
            <input type="hidden" name="service_id" value="{{ $service->id }}">

            <div class="mb-3">
              <label>Дата и время</label>
              <input type="datetime-local" name="booking_date" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Ваши пожелания</label>
              <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Записаться</button>
          </form>
          @else
          <p>Для записи необходимо <a href="{{ route('login') }}">войти</a> или <a href="{{ route('register') }}">зарегистрироваться</a></p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection