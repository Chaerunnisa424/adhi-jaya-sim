<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password | Adhi Jaya Tani</title>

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

        .error{background:#fff3cd;color:#856404;padding:10px;border-radius:8px;margin-bottom:15px;}
        .success{background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:15px;}
    </style>
</head>
<body>

<div class="card">

    <h2>Lupa Password</h2>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('forgot.password') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email terdaftar" required>

        <button type="submit">Kirim Link Reset Password</button>
    </form>

</div>

</body>
</html>