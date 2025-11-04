<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SumoVacation Tour</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: #fff;
            width: 400px;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card .logo img {
            height: 60px;
            margin-bottom: 10px;
        }

        .card h1 {
            margin: 10px 0 5px;
            font-size: 22px;
            color: #222;
        }

        .card p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        form {
            text-align: left;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            display: block;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        input[type="checkbox"] {
            margin-right: 5px;
        }

        .remember {
            display: flex;
            align-items: center;
            font-size: 13px;
            color: #555;
            margin-bottom: 15px;
        }

        .forgot {
            font-size: 13px;
            color: #e74c3c;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        button {
            width: 100%;
            background: #002366;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.2s;
        }

        button:hover {
            background: #0039a6;
        }

        .register {
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }

        .register a {
            color: #002366;
            text-decoration: none;
            font-weight: 600;
        }

        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <h1>SumoVacation</h1>
        <p>Tour and Travel</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <div class="remember">
                <input type="checkbox" id="remember_me" name="remember">
                <label for="remember_me">Remember me</label>
            </div>

            <button type="submit">Log in</button>
        </form>

        <div class="register">
            Haven’t an account? <a href="/register">Register</a>
        </div>
    </div>

</body>
</html>


