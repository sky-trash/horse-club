@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="container my-5">
  <div class="row">
    <div class="col-md-3">
      <div class="list-group">
        <a href="#profile" class="list-group-item list-group-item-action active" data-bs-toggle="list">Профиль</a>
        <a href="#bookings" class="list-group-item list-group-item-action" data-bs-toggle="list">Мои записи</a>
        <a href="#password" class="list-group-item list-group-item-action" data-bs-toggle="list">Сменить пароль</a>
      </div>
    </div>

    <div class="col-md-9">
      <div class="tab-content">
        <!-- Профиль -->
        <div class="tab-pane fade show active" id="profile">
          <div class="card">
            <div class="card-header">
              <h4>Личные данные</h4>
            </div>
            <div class="card-body">
              <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label>Имя</label>
                  <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>

                <div class="mb-3">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <div class="mb-3">
                  <label>Телефон</label>
                  <input type="text" name="phone" class="form-control" value="{{ $user->phone ?? '' }}">
                </div>

                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Мои записи -->
        <div class="tab-pane fade" id="bookings">
          <div class="card">
            <div class="card-header">
              <h4>История записей</h4>
            </div>
            <div class="card-body">
              @foreach($bookings as $booking)
              <div class="border-bottom mb-3 pb-3">
                <p><strong>Дата:</strong> {{ $booking->booking_date->format('d.m.Y H:i') }}</p>
                <p><strong>Тип:</strong> {{ $booking->service ? 'Услуга' : 'Мероприятие' }}</p>
                <p><strong>Название:</strong> {{ $booking->service->name ?? $booking->event->title ?? '—' }}</p>
                <p><strong>Статус:</strong>
                  <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : 'warning' }}">
                    {{ $booking->status == 'confirmed' ? 'Подтверждено' : 'В обработке' }}
                  </span>
                </p>
              </div>
              @endforeach

              @if($bookings->isEmpty())
              <p class="text-muted">У вас пока нет записей.</p>
              @endif
            </div>
          </div>
        </div>

        <!-- Смена пароля -->
        <div class="tab-pane fade" id="password">
          <div class="card">
            <div class="card-header">
              <h4>Смена пароля</h4>
            </div>
            <div class="card-body">
              <form method="POST" action="{{ route('profile.update-password') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label>Текущий пароль</label>
                  <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label>Новый пароль</label>
                  <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label>Подтверждение пароля</label>
                  <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Сменить пароль</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection