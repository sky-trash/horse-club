<!DOCTYPE html>
<html>

<head>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
    }

    .header {
      background-color: #0d6efd;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .content {
      padding: 20px;
      border: 1px solid #ddd;
    }

    .footer {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <h2>Конный Клуб</h2>
    </div>
    <div class="content">
      <h3>Уважаемый(ая) {{ $booking->user->name }}!</h3>
      <p>Ваша запись успешно подтверждена.</p>
      <p><strong>Дата и время:</strong> {{ $booking->booking_date->format('d.m.Y H:i') }}</p>
      <p><strong>Услуга/Мероприятие:</strong> {{ $booking->service->name ?? $booking->event->title }}</p>
      <p><strong>Статус:</strong> Подтверждено</p>
      <p>Ждем вас в нашем клубе!</p>
    </div>
    <div class="footer">
      <p>© 2024 Конный Клуб. Все права защищены.</p>
    </div>
  </div>
</body>

</html>