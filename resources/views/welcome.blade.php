<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: url('/images/1stbg.jpg') no-repeat center center/cover;
            font-family: 'Poppins', sans-serif;
        }
        /* Navbar */
       
        .navbar-brand {
            font-weight: bold;
            font-size: 1.7rem;
            color: #3c1502 !important; /* brown */
        }
        .btn-login {
            border: 2px solid #a0522d;
            color: #692d11;
            font-weight: 600;
        }
        .btn-login:hover {
            background: #a0522d;
            color: white;
        }
        .btn-register {
            background: #ffd700; /* yellow */
            border: none;
            font-weight: 600;
        }
        .btn-register:hover {
            background: #e6c200;
            color: #fff;
        }

        /* Quote */
        .quote {
            position: absolute;
            top: 55%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: rgb(36, 9, 9);
            font-size: 2rem;
            font-weight: 600;
            font-style: italic;
            line-height: 1.8;
        }
        .quote span {
            display: inline-block;
            margin: 0 6px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">ToDo App</a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-login me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-register">Register</a>
            </div>
        </div>
    </nav>

    <!-- Stylish Quote -->
    <div class="quote">
    "Organize your
        life,<br> one task
        at a time."
    </div>
</body>
</html>
