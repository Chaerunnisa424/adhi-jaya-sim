<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Adhi Jaya Tani</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *{box-sizing:border-box;font-family:'Poppins',sans-serif;}

        body{
            margin:0;height:100vh;
            display:flex;justify-content:center;align-items:center;
            background:linear-gradient(135deg,#f4f7f1,#ffffff);
        }

        .card{
            width:400px;background:#8faa7a;
            padding:40px;border-radius:12px;
            box-shadow:0 18px 38px rgba(0,0,0,.18);
        }

        h2{text-align:center;color:white;margin-bottom:25px;}

        label{color:white;display:block;margin-bottom:5px;}

        input{
            width:100%;padding:12px;
            border:none;border-radius:8px;
            margin-bottom:15px;
        }

        button{
            width:100%;padding:12px;
            border:none;border-radius:8px;
            background:#556b4f;color:white;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="card">

    <h2>Reset Password</h2>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password Baru</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Simpan Password</button>
    </form>

</div>

</body>
</html>