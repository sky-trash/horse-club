@extends('layouts.app')

@section('title', 'Запись на занятие')

@section('content')
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <h4>Онлайн-запись</h4>
        </div>
        <div class="card-body">
          @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label>Тип записи</label>
              <select name="booking_type" id="booking_type" class="form-control" required>
                <option value="service">Услуга</option>
                <option value="event">Мероприятие</option>
              </select>
            </div>

            <div id="service_block" class="mb-3">
              <label>Выберите услугу</label>
              <select name="service_id" class="form-control">
                <option value="">Выберите услугу</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }} - {{ number_format($service->price) }} ₽</option>
                @endforeach
              </select>
            </div>

            <div id="event_block" class="mb-3" style="display: none;">
              <label>Выберите мероприятие</label>
              <select name="event_id" class="form-control">
                <option value="">Выберите мероприятие</option>
                @foreach($events as $event)
                <option value="{{ $event->id }}">{{ $event->title }} - {{ $event->event_date->format('d.m.Y H:i') }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label>Дата и время</label>
              <input type="datetime-local" name="booking_date" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Комментарий</label>
              <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Записаться</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.getElementById('booking_type').addEventListener('change', function() {
    if (this.value === 'service') {
      document.getElementById('service_block').style.display = 'block';
      document.getElementById('event_block').style.display = 'none';
    } else {
      document.getElementById('service_block').style.display = 'none';
      document.getElementById('event_block').style.display = 'block';
    }
  });
</script>
@endpush
@endsection