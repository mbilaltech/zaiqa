<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Zaiqa Markaz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --zaiqa-dark: #0a0a0a;
            --zaiqa-sidebar: #111111;
            --zaiqa-orange: #ff6600;
            --zaiqa-silver: #c0c0c0;
            --zaiqa-accent: #222222;
        }
        body {
            background-color: var(--zaiqa-dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--zaiqa-silver);
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .card {
            background-color: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .logo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, #1a1a1a 0%, #000 100%);
            border: 2px solid #555;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 0 0 5px #111, 0 0 0 7px #444, 0 0 40px rgba(255, 102, 0, 0.25);
            position: relative;
            overflow: hidden;
        }
        .logo-placeholder::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        .form-control {
            background-color: #222;
            border: 1px solid #333;
            color: white;
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
        }
        .form-control:focus {
            background-color: #2a2a2a;
            border-color: var(--zaiqa-orange);
            box-shadow: 0 0 0 4px rgba(255, 102, 0, 0.1);
            color: white;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--zaiqa-orange), #ff8533);
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px rgba(255, 102, 0, 0.2);
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 102, 0, 0.3);
        }
        h2 { color: white; font-weight: 800; letter-spacing: -0.02em; }
        .text-muted { color: #888 !important; }
        .form-label.text-muted { color: #aaa !important; }
        p.text-muted { color: #666 !important; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="card shadow-lg">
            <div class="card-body p-5 text-center">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid mb-4" style="max-height: 150px; filter: drop-shadow(0 0 20px rgba(255,102,0,0.4));">
                @else
                    <div class="logo-placeholder">
                        <i class="bi bi-fire text-warning" style="font-size: 4rem;"></i>
                    </div>
                @endif
                <h2 class="mb-2">{{ \App\Models\Setting::get('restaurant_name', 'Zaiqa Markaz') }}</h2>
                <p class="text-muted mb-5">RESTAURANT MANAGEMENT SYSTEM</p>

                <form action="{{ url('/login') }}" method="POST">
                    @csrf
                    <div class="mb-4 text-start">
                        <label class="form-label small fw-bold text-uppercase text-muted" style="letter-spacing: 1px;">Email Address</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="admin@zaiqa.com" required autofocus>
                    </div>
                    <div class="mb-5 text-start">
                        <label class="form-label small fw-bold text-uppercase text-muted" style="letter-spacing: 1px;">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Access System</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
