<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - AZHARI STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #050505;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: 
                radial-gradient(at 0% 0%, rgba(13, 110, 253, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(13, 110, 253, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #121212;
            border: 1px solid #2c2c2c;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            position: relative;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
        }
        .login-header {
            padding: 40px 30px 20px;
            text-align: center;
        }
        .login-header h3 {
            color: #fff;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .login-body {
            padding: 20px 40px 50px;
        }
        .form-control, .input-group-text {
            background-color: #1a1a1a;
            border-color: #333;
            color: #eee;
            padding: 12px 15px;
        }
        .form-control:focus {
            background-color: #1a1a1a;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: none;
        }
        .input-group-text {
            border-right: none;
            color: #666;
        }
        .form-control {
            border-left: none;
            padding-left: 0;
        }
        .input-group:focus-within .input-group-text {
            border-color: #0d6efd;
            color: #0d6efd;
        }
        .input-group:focus-within .form-control {
            border-color: #0d6efd;
        }
        .btn-primary {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
            border: none;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .form-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            margin-bottom: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="mb-3">
                <i class="bi bi-bag-check-fill text-primary fs-1"></i>
            </div>
            <h3>AZHARI STORE</h3>
            <p class="text-secondary small">Selamat datang kembali! Silakan login.</p>
        </div>
        <div class="login-body">
            
            @if ($errors->any())
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 py-2">
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary rounded-pill">LOGIN</button>
                </div>
            </form>
            
            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="text-decoration-none text-secondary small">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
