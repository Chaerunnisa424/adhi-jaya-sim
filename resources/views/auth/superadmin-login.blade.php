<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Adhi Jaya Tani</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>

        *{
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#f4f7f1,#ffffff);
        }

        .login-card{
            width:380px;
            padding:42px 36px;
            background:#8faa7a;
            border-radius:12px;
            box-shadow:0 18px 38px rgba(0,0,0,0.18);
            animation:fadeIn .6s ease;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .login-card h1{
            text-align:center;
            color:#fff;
            margin-bottom:28px;
            font-size:30px;
            font-weight:700;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            color:#fff;
            font-size:14px;
            margin-bottom:6px;
            display:block;
        }

        .form-group input{
            width:100%;
            padding:12px 45px 12px 14px;
            border-radius:9px;
            border:none;
            outline:none;
            font-size:14px;

            appearance:none;
            -webkit-appearance:none;
            -moz-appearance:none;
        }

        /* Hilangkan icon password bawaan browser */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear{
            display:none;
        }

        input[type="password"]::-webkit-credentials-auto-fill-button,
        input[type="password"]::-webkit-textfield-decoration-container{
            display:none !important;
        }

        .password-wrapper{
            position:relative;
        }

        .password-wrapper i{
            position:absolute;
            right:14px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            color:#5a6c4d;
            font-size:15px;
        }

        .btn-login{
            margin-top:24px;
            width:100%;
            padding:12px;
            border-radius:9px;
            border:none;
            background:#556b4f;
            color:#fff;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
        }

        .btn-login:hover{
            background:#445a3f;
        }

        .error{
            background:#fff3cd;
            color:#856404;
            padding:10px;
            border-radius:8px;
            text-align:center;
            margin-bottom:16px;
            font-size:14px;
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

    <form method="POST" action="{{ route('superadmin.login.process') }}">
        @csrf

        <div class="form-group">

            <label>Password Superadmin</label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required>

                <i
                    class="fa-solid fa-eye"
                    id="toggleIcon"
                    onclick="togglePassword()">
                </i>

            </div>
        </div>

        <button type="submit" class="btn-login">
            Masuk Superadmin
        </button>

    </form>

</div>

<script>

function togglePassword(){

    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if(password.type === "password"){

        password.type = "text";

        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");

    }else{

        password.type = "password";

        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

</script>

</body>
</html>