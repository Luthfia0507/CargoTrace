<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CargoTrace</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #eaf7ff, #f5f9ff);
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            padding: 38px;
            background: white;
            border: 1px solid #e2edf5;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(25,61,89,.09);
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand h1 {
            color: #193d59;
            margin-bottom: 8px;
            font-size: 30px;
            font-weight: 900;
        }

        .brand p {
            color: #829db1;
            font-size: 13px;
        }

        label {
            display: block;
            margin: 17px 0 8px;
            color: #31536c;
            font-size: 13px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d7e5ef;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #58bdeb;
            box-shadow: 0 0 0 3px rgba(88,189,235,.13);
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #269ed9;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #168bc6;
        }

        .error {
            padding: 11px 13px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #fff0f0;
            color: #c65e5e;
            font-size: 13px;
        }

        .success {
            padding: 11px 13px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #e5f7ed;
            color: #32845d;
            font-size: 13px;
        }

        .login-note {
            margin-top: 20px;
            color: #829db1;
            font-size: 11px;
            text-align: center;
            line-height: 1.6;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand">
        <h1>CargoTrace</h1>
        <p>International Shipment Tracking System</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label for="login">Username / Email</label>

        <input
            type="text"
            id="login"
            name="login"
            value="{{ old('login') }}"
            placeholder="Masukkan username atau email"
            autocomplete="username"
            required
            autofocus
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >

        <button type="submit">Login</button>
    </form>

    <div class="login-note">
        Gunakan akun CargoTrace yang telah diberikan oleh administrator.
    </div>

</div>

</body>
</html>