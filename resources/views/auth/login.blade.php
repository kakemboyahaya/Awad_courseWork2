<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Pulse Point Hospital</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f5f9ff; display:flex; justify-content:center; align-items:center; height:100vh; }
    .login-card { background:white; padding:40px; border-radius:12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align:center; }
    h1 { margin-bottom: 20px; color:#1e88e5; }
    a { display:block; margin: 15px 0; padding:12px; border-radius:8px; text-decoration:none; color:white; font-weight:500; transition:0.3s; }
    .admin { background:#1565c0; }
    .admin:hover { background:#0d3c70; }
    .doctor { background:#059669; }
    .doctor:hover { background:#04603c; }
  </style>
</head>
<body>
  <div class="login-card">
    <h1>Select Login</h1>
    <a href="{{ route('admin.login') }}" class="admin">Admin Login</a>
    <a href="{{ route('doctor.setupPassword') }}" class="doctor">Doctor Login</a>
  </div>
</body>
</html>
