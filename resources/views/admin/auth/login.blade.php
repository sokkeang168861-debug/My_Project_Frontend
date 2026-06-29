<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }
        .login-box{
            background:white;
            padding:30px;
            width:320px;
            border:1px solid #ddd;
            border-radius:6px;
        }
        .login-box h2{
            margin-top:0;
            text-align:center;
        }
        .login-box input{
            width:100%;
            padding:10px;
            margin:8px 0;
            box-sizing:border-box;
        }
        .login-box button{
            width:100%;
            padding:10px;
            background:#333;
            color:white;
            border:none;
            cursor:pointer;
        }
        .error{
            color:red;
            font-size:13px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>E-Commerce Admin</h2>

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login') }}" method="POST">
        @csrf

        <input type="email" name="email" placeholder="Email"
            value="{{ old('email') }}" required>

        <input type="password" name="password" placeholder="Password" required>

        <label>
            <input type="checkbox" name="remember" style="width:auto;"> Remember me
        </label>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
