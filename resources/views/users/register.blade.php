<!DOCTYPE html>
<html lang="en">

<head>
    <!--  Title -->
    <title>{{$title}}</title>
    <!--  Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="Paydotin" />
    <meta name="author" content="" />
    <meta name="keywords" content="Paydotin" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!--  Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{$logo}}" />
    <!-- Core Css -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../../assets/dist/libs/owl.carousel/dist/assets/owl.carousel.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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

        .transparent-card {
            background-color: rgba(255, 255, 255, 0.5);
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
            min-height: 100vh;
            background: linear-gradient(90deg, #e2e2e2, #c9d6ff);
        }

        .container {
            position: relative;
            width: 850px;
            height: 550px;
            background: #fff;
            margin: 20px;
            border-radius: 30px;
            box-shadow: 0 0 30px rgba(0, 0, 0, .2);
            overflow: hidden;
        }

        .container h1 {
            font-size: 25px;
            margin: -10px 0;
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

        .input-box input {
            width: 100%;
            padding: 13px 50px 13px 20px;
            background: #eee;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 16px;
            color: #333;
            font-weight: 500;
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

        .btn {
            width: 100%;
            height: 48px;
            background: #00aff0;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 600;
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
            background: #00aff0;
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

        @media screen and (max-width: 768px) {

            body {
                padding: 15px;
                align-items: center;
            }

            .container {
                width: 100%;
                max-width: 100%;
                height: auto;
                min-height: 650px;
                border-radius: 20px;
                margin: 0;
            }

            .form-box {
                position: relative;
                width: 100%;
                height: auto;
                right: 0;
                padding: 30px 20px;
            }

            .container.active .form-box {
                right: 0;
            }

            .toggle-box {
                display: none;
            }

            .input-box {
                margin: 18px 0;
            }

            .input-box input,
            .input-select .form-control {
                font-size: 14px;
                padding: 12px 15px;
            }

            .btn {
                height: 45px;
                font-size: 15px;
            }

            .container h1 {
                font-size: 22px;
            }

            .container p {
                font-size: 13px;
            }

            .mobile-back-btn {
                display: block !important;
            }
        }

        @media screen and (max-width: 480px) {

            .form-box {
                padding: 20px 15px;
            }

            .container h1 {
                font-size: 20px;
            }

            .input-box input,
            .input-select .form-control {
                font-size: 13px;
            }

            .btn {
                font-size: 14px;
            }
        }

        .input-select .form-control {
            width: 100%;
            padding: 13px 50px 13px 20px;
            background: #eee;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            color: #888895;
            border: none;
            margin-bottom: 15px;
        }

        .mobile-back-btn {
            display: none;
            text-align: left;
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-block;
            color: #00aff0;
            font-weight: 600;
            text-decoration: none;
        }

        .back-btn:hover {
            color: #008cc0;
        }
    </style>
</head>

<body>
    <!-- Preloader -->

    <!--  Body Wrapper -->
    <div class="authentication-login">
        <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full"
            data-sidebar-position="fixed" data-header-position="fixed">
            <div class="container">
                <div class="form-box change-for-pin">
                    <form id="signup">
                        <div class="mobile-back-btn">
                            <a href="{{ route('home') }}" class="back-btn">
                                ← Back to Login
                            </a>
                        </div>
                        @csrf
                        <div class="input-box">
                            <input type="text" class="form-control" id="usernameInput" aria-describedby="emailHelp"
                                name="firstName" placeholder="First Name">
                        </div>

                        <div class="input-box">
                            <input type="text" class="form-control" id="passwordInput" name="lastName"
                                placeholder="Last Name">
                        </div>
                        <div class="input-box">
                            <input type="text" class="form-control numeric-input" id="mobileInput" name="phone"
                                maxlength="10" minlength="10" placeholder="Mobile Number">
                        </div>
                        <div class="input-box">
                            <input type="email" class="form-control" id="emailInput" name="email" placeholder="Email">
                        </div>
                        <div class="input-select">
                            <!-- <select class="form-control" name="role" id="soleSelect">
                                @foreach($role as $rol)
                                    <option value="{{ $rol->id }}">{{$rol->name}}</option>
                                @endforeach
                            </select> -->
                            <select class="form-control" name="role" id="soleSelect">
                                @foreach($role as $rol)
                                    @if($rol->name == 'Retailer')
                                        <option value="{{ $rol->id }}">{{ $rol->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary w-100 py-8 mb-4 rounded-2" type="submit">Sign Up</button>
                    </form>
                </div>
                <div class="toggle-box">
                    <div class="toggle-panel toggle-left">
                        <h1>Welcome to {{$title}}!</h1>
                        <p>Already have an account ? </p>
                        <a href="{{route('home')}}" class="btn register-btn">Login</a>
                    </div>

                    <div class="toggle-panel toggle-right">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.numeric-input').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            $('#signup').on('submit', function (e) {
                e.preventDefault();

                let allFieldsFilled = true;
                $(this).find('input').each(function () {
                    if ($(this).val() === '') {
                        allFieldsFilled = false;
                        error('All fields are required!');
                        return false;
                    }
                });
                if (!allFieldsFilled) return;

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('registerUser') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        if (data.status === 'SUCCESS') {
                            successReload(data.message);
                            $('#signup')[0].reset();


                        } else {
                            error(data.message);
                        }
                    },
                    error: function (xhr) {
                        let err = xhr.responseJSON?.message || 'Something went wrong!';
                        error(err);
                    }
                });
            });

            function error(msg) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: msg
                });
            }

            function successReload(msg) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: msg
                }).then(() => {
                    location.reload();
                });
            }
        });
    </script>

</body>

</html>