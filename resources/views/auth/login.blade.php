<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Adhi Jaya Tani</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg,#f4f7f1,#ffffff);
        }

        .login-card {
            width: 380px;
            padding: 42px 36px;
            background: #8faa7a;
            border-radius: 12px;
            box-shadow: 0 18px 38px rgba(0,0,0,0.18);
            animation: fadeIn .6s ease;
        }

        @keyframes fadeIn {
            from {opacity:0; transform: translateY(20px);}
            to {opacity:1; transform: translateY(0);}
        }

        .login-card h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 28px;
            font-size: 30px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            color: #fff;
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 9px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #5a6c4d;
        }

        .forgot-password {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 15px;
        }

        .forgot-password a {
            color: #fff;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            border: none;
            background: #556b4f;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #445a3f;
        }

        .error {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 16px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-card">
    <h1>Adhi Jaya Tani</h1>

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                required>
        </div>

        <div class="form-group">
            <label>Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required>

                <i class="fa-solid fa-eye" id="toggleIcon" onclick="togglePassword()"></i>
            </div>
        </div>

        <div class="forgot-password">
            <a href="{{ route('forgot.password') }}">
                Lupa Password?
            </a>
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>
</div>

<script>
function togglePassword() {
    const pw = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (pw.type === "password") {
        pw.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        pw.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>