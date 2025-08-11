<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/fontawesome/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/pages/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/iconly/bold.css') }}">
</head>
<style>
    body {
        height: 100vh;
        zoom: 80%;
    }

    .container {
        height: 100%;
    }

    .login-card-body {
        position: absolute;
        top: -94px;
        border-radius: 73px;
        left: 35%;
        height: 27%;
        padding: 25px;
        border: 6px solid #435ebf;
    }

    .form-control-icon-eye{
        position: relative;
        bottom: 40px;
        float: right;
        right: 20px;
        font-size: 26px;
        color: #b1b3b5;
    }

    .fontawesome-icons {
        text-align: center;
    }

    article dl {
        background-color: rgba(0, 0, 0, .02);
        padding: 20px;
    }

    .fontawesome-icons .the-icon svg {
        font-size: 24px;
    }

    .login-card {
        width: 40%;
        margin-bottom: -6.8rem !important;
    }

    @media screen and (max-width:768px) {

        .login-card {
            width: 90%;
            margin-bottom: -6.8rem !important;
        }

    }

</style>

<body class="bg-primary">
    <div class="container d-flex align-items-center justify-content-center">
        <div class="card p-4 bg-white mt-4 login-card">
            <div class="card-body p-4">
                <div class="text-center mb-4 mx-auto">
                    <img src="{{ asset('public/assets/images/logo/logo_01.png') }}" alt="Logo" srcset=""
                        style="height: 6.2rem;" class="mx-auto">
                </div>
                <div class="text-center mb-2">
                    <h1 class="auth-title">Login</h1>
                    <p class="auth-subtitle mb-3">PETROKIMIA FISHING CLUB</p>
                </div>
                @include('component.session_flash.session_flash')
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="text" class="form-control form-control-xl" placeholder="Username"
                            name="username" id="username" required>
                        <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="password" class="form-control form-control-xl" placeholder="Password"
                            name="password" id="password">
                        <div class="form-control-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div class="form-control-icon-eye" style="cursor: pointer">
                            <i id="password-icon" class="bi bi-eye-fill"></i>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg shadow-lg">Log in</button>
                </form>
            </div>
        </div>
    </div>
</body>
<script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/fontawesome/all.min.js') }}"></script>
<script src="{{ asset('public/assets/js/main.js') }}"></script>
<script>
    var idShowIcon = document.querySelector('.form-control-icon-eye');
    var isClick = true;
    idShowIcon.addEventListener('click', function(e){
        e.preventDefault();
        var iconEye = document.querySelector('#password-icon');
        const passwordInput = document.getElementById("password");
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
        if (iconEye.classList.contains('bi-eye-fill')) {
            iconEye.classList.remove('bi-eye-fill');
            iconEye.classList.add('bi-eye-slash-fill');
        }else{
            iconEye.classList.remove('bi-eye-slash-fill');
            iconEye.classList.add('bi-eye-fill');
        }
    })
    
</script>

</html>
