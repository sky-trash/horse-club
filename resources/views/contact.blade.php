@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
<div class="container my-5">
  <h1 class="text-center mb-4">Контакты</h1>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-body">
          <h4>Наш адрес</h4>
          <p><i class="bi bi-geo-alt"></i> г. Москва, ул. Ленина, д. 1</p>

          <h4>Телефон</h4>
          <p><i class="bi bi-telephone"></i> +7 (999) 123-45-67</p>

          <h4>Email</h4>
          <p><i class="bi bi-envelope"></i> info@horseclub.ru</p>

          <h4>Часы работы</h4>
          <p>Пн-Пт: 9:00 - 21:00<br>Сб-Вс: 10:00 - 20:00</p>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h4>Карта</h4>
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2245.3645!2d37.6176!3d55.7558!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54a5a2e2c1a1b%3A0x5c5c5c5c5c5c5c5c!2z0JzQvtGB0LrQstCw!5e0!3m2!1sru!2sru!4v1234567890"
            width="100%"
            height="300"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
          </iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Форма обратной связи -->
  <div class="row mt-4">
    <div class="col-md-8 mx-auto">
      <div class="card">
        <div class="card-header">
          <h4>Напишите нам</h4>
        </div>
        <div class="card-body">
          @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <form action="{{ route('contact.send') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label>Ваше имя</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Ваш Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Сообщение</label>
              <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Отправить</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection