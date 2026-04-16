<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f3f8eb;
            font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 1.2rem;
            box-shadow: 0 4px 6px rgba(105, 118, 84, 0.304);
            width: 100%;
            max-width: 350px;
        }
        .login-title {
            color: #99AD7A;
            font-size: 1.7rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        label {
            display: block;
            margin-bottom: 0.4rem;
            color: #333;
            font-size: 1rem;
        }
        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 0.7rem 1rem;
            border: 1px solid #e0e4d7;
            border-radius: 0.7rem;
            font-size: 1rem;
            background: #f9faf7;
            transition: border 0.2s;
            box-shadow: inset 0 2px 4px 0 #00000050;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #99AD7A;
            outline: none;
            box-shadow: inset 0 2px 6px 0 #00000055;
        }
        .btn-login {
            width: 100%;
            padding: 0.8rem;
            background: #99AD7A;
            color: #fff;
            border: none;
            border-radius: 0.7rem;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: #7e925f;
        }
        .error {
            color: #d9534f;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-title">Login</div>
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>
