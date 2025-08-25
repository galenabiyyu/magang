<!-- resources/views/auth/login.blade.php -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login | Diskominfotik Riau</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
   html, body {
    background-color: #ffffff;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    flex-direction: column;
   }

   .login-wrapper {
     display: flex;
     flex: 1;
     justify-content: space-between;
     align-items: center;
     padding: 0 90px;
     box-sizing: border-box;
   }

   .login-left {
     flex: 1;
     display: flex;
     flex-direction: column;
     justify-content: center;
     align-items: flex-start;
   }

   .login-left-text span {
     font-size: 32px;
     font-weight: 700;
     background: linear-gradient(to right, #1e5799, #2989d8, #7db9e8);
     -webkit-background-clip: text;
     -webkit-text-fill-color: transparent;
     display: inline-block;
   }

   .login-right {
     flex: 1;
     display: flex;
     justify-content: center;
   }

   .login-form {
     background-color: #fff;
     border-radius: 16px;
     padding: 40px;
     box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
     width: 100%;
     max-width: 700px;
     height: 550px;
     margin-bottom: 20px;
   }

   .card {
     border: none;
     border-radius: 12px;
   }

   .btn-primary {
     background: linear-gradient(90deg, #1a73e8, #73a5ff);
     border: none;
   }

   p.text-center a {
     text-decoration: none;
   }

   .footer {
     text-align: center;
     padding: 12px 0;
     background-color: #f8f9fa;
     font-size: 14px;
     color: #555;
   }

     .footer {
    text-align: center;
    font-size: 14px;
    color: #666;
    padding: 12px;
    border-top: 1px solid #ddd;
    position: absolute;
    bottom: 0;
    width: 100%;
    background-color: #fff;
  }
  </style>
</head>
<body>
  @include('partials.login')
  <div class="login-wrapper">
    <div class="login-left">
      <div class="login-left-text">
        <span>Internship Bersama Diskominfotik Riau</span>
      </div>
    </div>
    <div class="login-right">
      <div class="login-form">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h3 class="mb-3 text-center">Login</h3>

            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
              <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" autocomplete="on">
              @csrf
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required autofocus inputmode="email" autocomplete="username" value="{{ old('email') }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password">
              </div>
              <button class="btn btn-primary w-100" type="submit">Masuk</button>
            </form>
          </div>
        </div>
        <p class="text-center mt-3"><a href="{{ route('welcome') }}" class="text-muted">Kembali ke Welcome</a></p>
      </div>
    </div>
  </div>

  <div class="footer">
    Magang Kominfo. All rights reserved.
  </div>
</body>
</html>
