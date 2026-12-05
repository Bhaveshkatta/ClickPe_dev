<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="shortcut icon" type="image/png" href="{{$fav}}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../../assets/dist/libs/owl.carousel/dist/assets/owl.carousel.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
        text-decoration: none;
        list-style: none;
    }

    /* body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        min-width: 100vw;
        perspective: 1400px;
        background: linear-gradient(135deg, #4684f5, #243b55);
        overflow: hidden;
    } */

    body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        min-width: 100vw;
        perspective: 1400px;
        overflow: hidden;

        background:
            radial-gradient(circle at 20% 15%, rgba(56, 189, 248, 0.24), transparent 40%),
            radial-gradient(circle at 80% 85%, rgba(37, 99, 235, 0.28), transparent 45%),
            linear-gradient(140deg, #041226 0%, #0b1f44 45%, #050d1b 100%);
    }

    .authentication-login {
        width: 100%;
        max-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 0;
        perspective: 2200px;
    }

    .laptop-scene {
        width: 100%;
        max-width: 920px;
        max-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .laptop {
        position: relative;
        width: 100%;
        max-width: 850px;
        transform-style: preserve-3d;
        transform-origin: center center;
        animation: laptopEntrance 1s ease-out .25s forwards;
        opacity: 0;
        backface-visibility: hidden;
    }

    .laptop::after {
        content: '';
        position: absolute;
        left: 12%;
        right: 12%;
        bottom: -8px;
        height: 12px;
        background: rgba(0, 0, 0, .08);
        border-radius: 999px;
        filter: blur(6px);
    }

    .laptop-screen {
        position: relative;
        width: 100%;
        max-width: 850px;
        transform-origin: bottom center;
        transform: rotateX(87deg);
        animation: screenOpen .8s ease-out .8s forwards;
        box-shadow: 0 25px 80px rgba(0, 0, 0, .24);
        border-radius: 26px 26px 10px 10px;
        border: 2px solid rgba(255, 255, 255, .12);
        background: linear-gradient(180deg, #0c1730 0%, #121e3c 100%);
        padding: 18px;
        overflow: hidden;
    }

    .laptop-screen::before {
        content: '';
        position: absolute;
        top: 12px;
        left: 50%;
        transform: translateX(-50%);
        width: 90px;
        height: 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .08);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .08);
    }

    .laptop-base {
        position: absolute;
        left: 50%;
        bottom: -20px;
        transform: translateX(-50%);
        width: 94%;
        max-width: 830px;
        height: 32px;
        border-radius: 18px;
        background: linear-gradient(135deg, #151f34, #283455);
        box-shadow: 0 22px 50px rgba(0, 0, 0, .4);
        z-index: -1;
    }

    /* .container {
        position: relative;
        width: 100%;
        max-width: 850px;
        min-height: 550px;
        max-height: 100vh;
        background: #fff;
        margin: 0px;
        border-radius: 30px;
        box-shadow: 0 0 30px rgba(0, 0, 0, .2);
        overflow: hidden;
        opacity: 0;
        transform: translateY(24px);
        animation: cardReveal .7s ease-out 1.4s forwards;
    } */

    .container {
        position: relative;
        width: 100%;
        max-width: 850px;
        min-height: 550px;

        border-radius: 30px;

        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(14px);

        border: 1px solid rgba(191, 219, 254, 0.2);

        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);

        overflow: hidden;

        opacity: 0;
        transform: translateY(24px);
        animation: cardReveal .7s ease-out 1.4s forwards;
    }

    .container::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, rgba(255, 255, 255, .35), transparent 40%),
            radial-gradient(circle at bottom right, rgba(255, 255, 255, .18), transparent 25%);
        pointer-events: none;
    }

    .container h1 {
        font-size: 36px;
        margin: -10px 0;
    }

    @keyframes laptopEntrance {
        from {
            transform: translateY(120px) translateX(-180px) rotateY(-100deg) rotateX(18deg) scale(.68);
            opacity: 0;
        }

        60% {
            transform: translateY(60px) translateX(-90px) rotateY(-40deg) rotateX(14deg) scale(.82);
            opacity: .85;
        }

        to {
            transform: translateY(0) translateX(0) rotateY(0deg) rotateX(8deg) scale(1);
            opacity: 1;
        }
    }

    @keyframes screenOpen {
        from {
            transform: rotateX(87deg);
        }

        to {
            transform: rotateX(0deg);
        }
    }

    @keyframes cardReveal {
        from {
            opacity: 0;
            transform: translateY(24px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .container p {
        font-size: 14.5px;
        margin: 15px 0;
    }

    form {
        width: 100%;
    }

    .form-box {
        position: absolute;
        right: 0;
        width: 50%;
        height: 100%;
        background: #fff;
        display: flex;
        align-items: center;
        color: #333;
        text-align: center;
        padding: 40px;
        z-index: 1;
        transition: .6s ease-in-out 1.2s, visibility 0s 1s;
    }

    .container.active .form-box {
        right: 50%;
    }

    .form-box.register {
        visibility: hidden;
    }

    .container.active .form-box.register {
        visibility: visible;
    }

    .input-box {
        position: relative;
        margin: 30px 0;
    }

    /* .input-box input {
        width: 100%;
        padding: 13px 50px 13px 20px;
        background: #eee;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 16px;
        color: #333;
        font-weight: 500;
    } */

    .input-box input {
        width: 100%;
        padding: 13px 20px;
        border-radius: 12px;

        border: 1px solid rgba(147, 197, 253, 0.3);

        /* background: rgba(15, 23, 42, 0.85); */
        background: rgb(226 236 255 / 85%);
        /* color: #f8fafc; */
        color: #000000;

        transition: 0.3s;
    }

    .input-box input:focus {
        border-color: rgba(125, 211, 252, 0.8);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }

    .input-box input::placeholder {
        color: #888;
        font-weight: 400;
    }

    .input-box i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
    }

    .forgot-link {
        margin: -15px 0 15px;
    }

    .forgot-link a {
        font-size: 14.5px;
        color: #333;
    }

    /* .btn {
        width: 100%;
        height: 48px;
        background:  #00aff0;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .1);
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: #fff;
        font-weight: 600;
    } */

    .btn {
        width: 100%;
        height: 48px;
        border-radius: 12px;

        border: none;
        cursor: pointer;

        font-weight: 600;
        color: white;

        background: linear-gradient(130deg, #7d7bf8, #2563eb, #1f03bf);

        box-shadow: 0 10px 22px rgba(37, 99, 235, 0.45);

        transition: 0.2s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(14, 116, 244, 0.6);
    }


    .social-icons {
        display: flex;
        justify-content: center;
    }

    .social-icons a {
        display: inline-flex;
        padding: 10px;
        border: 2px solid #ccc;
        border-radius: 8px;
        font-size: 24px;
        color: #333;
        margin: 0 8px;
    }

    .toggle-box {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .toggle-box::before {
        content: '';
        position: absolute;
        left: -250%;
        width: 300%;
        height: 100%;
        background: #1f03bf;
        /* border: 2px solid red; */
        border-radius: 0px;
        z-index: 2;
        transition: 1.8s ease-in-out;
    }

    .container.active .toggle-box::before {
        left: 50%;
    }

    .toggle-panel {
        position: absolute;
        width: 50%;
        height: 100%;
        /* background: seagreen; */
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 2;
        transition: .6s ease-in-out;
        padding: 10px;
    }

    .toggle-panel.toggle-left {
        left: 0;
        transition-delay: 1.2s;
    }

    .container.active .toggle-panel.toggle-left {
        left: -50%;
        transition-delay: .6s;
    }

    .toggle-panel.toggle-right {
        right: -50%;
        transition-delay: .6s;
    }

    .container.active .toggle-panel.toggle-right {
        right: 0;
        transition-delay: 1.2s;
    }

    .toggle-panel p {
        margin-bottom: 20px;
    }

    .toggle-panel .btn {
        width: 160px;
        height: 46px;
        background: transparent;
        border: 2px solid #fff;
        box-shadow: none;
        text-align: center;
        padding: 11px;
    }

    @media screen and (max-width: 650px) {
        .container {
            height: calc(100vh - 40px);
            max-height: calc(100vh - 40px);
        }

        .form-box {
            bottom: 0;
            width: 100%;
            height: 70%;
            justify-content: flex-start;
            align-items: flex-start;
            padding-top: 30px;
        }

        .form-box form {
            margin-top: 0;
        }


        .container.active .form-box {
            right: 0;
            bottom: 30%;
        }

        .toggle-box::before {
            left: 0;
            top: -270%;
            width: 100%;
            height: 300%;
            border-radius: 20vw;
        }

        .container.active .toggle-box::before {
            left: 0;
            top: 70%;
        }

        .container.active .toggle-panel.toggle-left {
            left: 0;
            top: -30%;
        }

        .toggle-panel {
            width: 100%;
            height: 30%;
        }

        .toggle-panel.toggle-left {
            top: 0;
        }

        .toggle-panel.toggle-right {
            right: 0;
            bottom: -30%;
        }

        .container.active .toggle-panel.toggle-right {
            bottom: 0;
        }
    }

    @media screen and (max-width: 400px) {
        .form-box {
            padding: 20px;
        }

        .toggle-panel h1 {
            font-size: 20px;
        }
    }

    .particles {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        background: rgba(125, 211, 252, 0.9);
        box-shadow: 0 0 16px rgba(59, 130, 246, 0.75);
        opacity: 0.6;
        animation: float 6s infinite ease-in-out;
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    .login-header {
        margin-bottom: 35px;
    }

    .login-logo {
        width: 70px;
        height: 70px;
        object-fit: contain;
        margin-bottom: 15px;
    }

    .login-header h2 {
        font-size: 30px;
        color: #111827;
        margin-bottom: 8px;
    }

    .login-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .input-box {
        position: relative;
        margin-bottom: 20px;
    }

    .input-box {
        position: relative;
    }

    .input-box input {
        width: 100%;
        height: 58px;
        padding: 0 55px 0 20px;
        /* right side icon ke liye space */
        border-radius: 14px;
        border: 1px solid #cbdcf8;
        background: #eef4ff;
        font-size: 17px;
        font-weight: 500;
        color: #1f2937;
    }

    .input-box i {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 24px;
        color: #3b82f6;
        pointer-events: none;
    }

    .forgot-row {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 22px;
    }

    .forget-pass {
        color: #2563eb;
        cursor: pointer;
        font-size: 14px;
        transition: .3s;
    }

    .forget-pass:hover {
        color: #1d4ed8;
    }

    .btn i {
        margin-right: 8px;
        font-size: 18px;
        vertical-align: middle;
    }

    .welcome-logo {
        width: 90px;
        margin-bottom: 20px;
    }

    .toggle-panel h2 {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .toggle-panel p {
        max-width: 280px;
        line-height: 1.7;
        opacity: .9;
    }
</style>

<body>
    <div class="particles"></div>
    <div class="authentication-login">
        <div class="laptop-scene">
            <div class="laptop">
                <div class="">
                    <div class="container">
                        <div class="form-box change-for-pin">
                            <form id="signin">

                                <div class="login-header">
                                    <!-- <img src="{{$logo}}" class="login-logo" alt="Logo"> -->

                                    <h2>Welcome Back</h2>

                                    <p>Sign in to continue to <strong>{{$title}}</strong></p>
                                </div>

                                <div class="input-box">
                                    <i class='bx bx-phone'></i>
                                    <input type="text" id="phoneInput" name="phone" placeholder="Mobile Number">
                                </div>

                                <div class="input-box">
                                    <i class='bx bx-lock-alt'></i>
                                    <input type="password" id="passwordInput" name="password" placeholder="Password">
                                </div>

                                <div class="forgot-row">
                                    <span class="forget-pass">Forgot Password?</span>
                                </div>

                                <button class="btn" type="submit">
                                    <i class='bx bx-log-in-circle'></i>
                                    Sign In
                                </button>

                            </form>

                        </div>

                        <div class="toggle-box">

                            <div class="toggle-panel toggle-left">

                                <!-- <img src="{{$logo}}" class="welcome-logo"> -->

                                <h2>{{$title}}</h2>

                                <p style="margin-bottom:0; text-align:center;">
                                    Empowering Your Business with Smart
                                </p>

                                <p style="margin-top:0; text-align:center;">
                                    Digital Payment Solutions.
                                </p>
                                <a href="{{route('newUserRegister')}}" class="btn register-btn">
                                    Create Account
                                </a>

                            </div>

                            <div class="toggle-panel toggle-right"></div>

                        </div>

                    </div>
                </div>
                <div class=""></div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $("#signin").on('submit', function (e) {
                e.preventDefault();
                var phone = $("#phoneInput").val();  // Use phone instead of username
                var password = $("#passwordInput").val();
                if (phone == "" || password == "") {
                    error('Please fill in all fields!');
                    return;
                }
                $.ajax({
                    url: "/login",
                    method: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "phone": phone,  // Send phone number
                        "password": password
                    },
                    success: function (data, status) {
                        var n = data.includes("Sign");
                        if (n) {
                            $(".change-for-pin").html(data);
                        }
                        if (!n) {
                            error(data);
                        }
                    }
                });
            });

            $(".forget-pass").click(function () {
                $.ajax({
                    url: '/forgot-pass/password',
                    success: function (data) {
                        $("errormsg").hide();
                        data = JSON.parse(data);
                        if (data.status == 'SUCCESS') {
                            $(".head-title").hide();
                            $(".change-for-pin").html(data.view);
                        }
                        else {
                            error(data.msg);
                        }
                    }
                })
            });

        })
        function verify() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                alert("GeoLocation is not supported by your browser.");
            }
        }

        function showPosition(position) {
            var lat = position.coords.latitude;
            var log = position.coords.longitude;
            gotforlogin(lat, log);
        }

        function showError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert("Please Allow Location. Please Try again Later");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Location Error. Please Try again Later");
                    break;
                case error.TIMEOUT:
                    alert("Location Timeout Error. Please Try again Later");
                    break;
                case error.UNKNOWN_ERROR:
                    alert("Error in Location. Please try again later");
                    break;
            }
        }
        function gotforlogin(lat, log) {
            var pin = $("#pin").val();

            $.ajax({

                url: "/loginverify",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "pin": pin,
                    "lat": lat,
                    "log": log

                },
                success: function (data, status) {
                    if (data == 1) {
                        success('Login Successfully');
                        location.href = "{{route('home')}}";
                    }

                    if (data != 1) {
                        error(data);
                    }
                }
            });
        }
        function error(text) {
            Swal.fire({
                title: 'Error!',
                text: text,
                icon: 'error',
                confirmButtonText: 'OK',
                customClass: {
                    icon: 'swal2-icon swal2-error swal2-animate-error-icon',
                }
            });
        }
        function success(text) {
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'success',
                text: text,
                confirmButtonText: 'OK',
                /*timer: 1500*/
            });
        }
        function successReload(text) {
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'success',
                text: text,
                confirmButtonText: 'OK',
                /*timer: 1500*/
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
    <!--  Import Js Files -->
    <script src="../../assets/dist/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/dist/libs/simplebar/dist/simplebar.min.js"></script>
    <script src="../../assets/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!--  core files -->
    <script src="../../assets/dist/js/app.min.js"></script>
    <script src="../../assets/dist/js/app.init.js"></script>
    <script src="../../assets/dist/js/app-style-switcher.js"></script>
    <script src="../../assets/dist/js/sidebarmenu.js"></script>

    <script src="../../assets/dist/js/custom.js"></script>
    <script src="main.js"></script>

    <script>
        const container = document.querySelector('.particles');

        for (let i = 0; i < 30; i++) {
            let p = document.createElement('div');
            p.classList.add('particle');

            let size = Math.random() * 5 + 3;

            p.style.width = size + 'px';
            p.style.height = size + 'px';
            p.style.left = Math.random() * 100 + '%';
            p.style.top = Math.random() * 100 + '%';
            p.style.animationDuration = (3 + Math.random() * 4) + 's';

            container.appendChild(p);
        }
    </script>
</body>

</html>