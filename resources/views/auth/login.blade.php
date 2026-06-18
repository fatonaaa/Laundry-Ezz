<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laundry Easy - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;

            /* SOFT PASTEL GRADIENT */
            background: linear-gradient(135deg, #cfe8ff, #ffd6e7);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container-login {
            width: 900px;
            max-width: 95%;
            display: flex;
            border-radius: 22px;
            overflow: hidden;

            /* clean soft shadow */
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
            background: white;
        }

        /* LEFT SIDE */
        .left {
            flex: 1;
            padding: 45px;
            background: linear-gradient(135deg, #d9ecff, #ffe0ef);
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        .left h1 {
            font-size: 32px;
            font-weight: 600;
            color: #333;
        }

        .left p {
            font-size: 13px;
            color: #666;
            margin-top: 10px;
        }

                .left img {
            width: 320px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 35px auto 0;
            opacity: 1;

        }

        /* RIGHT SIDE */
        .right {
            flex: 1;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .right h2 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-size: 13px;
            color: #555;
            margin-top: 10px;
        }

        .form-control {
            border-radius: 10px;
            padding: 11px;
            border: 1px solid #e5e5e5;
            background: #fafafa;
        }

        .form-control:focus {
            border-color: #c7dcff;
            box-shadow: 0 0 0 3px rgba(199,220,255,0.4);
            background: white;
        }

        .btn-login {
            margin-top: 15px;
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 10px;

            /* soft gradient button */
            background: linear-gradient(135deg, #c7dcff, #ffd1e8);
            color: #333;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .small-text {
            font-size: 12px;
            color: #777;
        }

        a {
            color: #6aa9ff;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .container-login {
                flex-direction: column;
            }

            .left, .right {
                padding: 30px;
            }
        }
    </style>
</head>

<body>

<div class="container-login">

    <!-- LEFT -->
    <div class="left">
        <h1>Laundry Easy</h1>
        <p>Sistem laundry sederhana untuk transaksi, pelanggan, dan laporan.</p>

        <img src="{{ asset('asset/img/login.png') }}" alt="Laundry Easy">
    </div>

    <!-- RIGHT -->
    <div class="right">

        <h2>Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>

            @error('email')
                <div class="small-text text-danger">{{ $message }}</div>
            @enderror

            <label>Password</label>
            <input type="password" name="password" class="form-control" required>

            @error('password')
                <div class="small-text text-danger">{{ $message }}</div>
            @enderror

            <div class="small-text mt-2">
                <input type="checkbox" name="remember"> Remember me
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>

            @if (Route::has('password.request'))
                <p class="small-text text-center mt-3">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </p>
            @endif

        </form>

    </div>

</div>

</body>
</html>