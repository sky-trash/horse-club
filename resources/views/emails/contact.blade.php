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
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <h2>Новое сообщение с сайта</h2>
    </div>
    <div class="content">
      <p><strong>Имя:</strong> {{ $data['name'] }}</p>
      <p><strong>Email:</strong> {{ $data['email'] }}</p>
      <p><strong>Сообщение:</strong></p>
      <p>{{ $data['message'] }}</p>
    </div>
  </div>
</body>

</html>