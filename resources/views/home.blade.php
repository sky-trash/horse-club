@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4">Добро пожаловать в Конный Клуб</h1>
        <p class="lead">Место, где мечты о лошадях становятся реальностью</p>
        <a href="{{ route('bookings.create') }}" class="btn btn-light btn-lg">Записаться на занятие</a>
    </div>
</div>

<!-- Слайдер мероприятий -->
<div class="container my-5">
    <h2 class="text-center mb-4">Мероприятия и занятия</h2>
    <div class="slider">
        <div><img src="https://via.placeholder.com/800x400?text=Верховая+езда" class="img-fluid rounded" alt="Верховая езда"></div>
        <div><img src="https://via.placeholder.com/800x400?text=Соревнования" class="img-fluid rounded" alt="Соревнования"></div>
        <div><img src="https://via.placeholder.com/800x400?text=Уход+за+лощадьми" class="img-fluid rounded" alt="Уход за лошадьми"></div>
    </div>
</div>

<!-- Услуги -->
<div class="container my-5">
    <h2 class="text-center mb-4">Наши услуги</h2>
    <div class="row">
        @foreach($services as $service)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $service->name }}</h5>
                    <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                    <p class="text-primary fw-bold">{{ number_format($service->price) }} ₽</p>
                    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-primary btn-sm">Подробнее</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Предстоящие события -->
<div class="container my-5">
    <h2 class="text-center mb-4">Предстоящие события</h2>
    <div class="row">
        @foreach($upcomingEvents as $event)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $event->title }}</h5>
                    <p class="card-text">{{ Str::limit($event->description, 100) }}</p>
                    <p><i class="bi bi-calendar"></i> {{ $event->event_date->format('d.m.Y H:i') }}</p>
                    <p><i class="bi bi-people"></i> Свободно мест: {{ $event->available_spots }}</p>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-primary">Подробнее</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.slider').slick({
            dots: true,
            infinite: true,
            speed: 500,
            slidesToShow: 1,
            adaptiveHeight: true,
            autoplay: true,
            autoplaySpeed: 3000
        });
    });
</script>
@endpush