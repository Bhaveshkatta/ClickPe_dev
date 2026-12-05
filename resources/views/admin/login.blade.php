<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>{{$title}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <!-- External CSS libraries -->
    <link type="text/css" rel="stylesheet" href="loginassets/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet" href="loginassets/fonts/font-awesome/css/font-awesome.min.css">
    <link type="text/css" rel="stylesheet" href="loginassets/fonts/flaticon/font/flaticon.css">

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{$fav}}" type="image/x-icon">

    <!-- Google fonts -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800%7CPoppins:400,500,700,800,900%7CRoboto:100,300,400,400i,500,700">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link type="text/css" rel="stylesheet" href="loginassets/css/style.css">
    <link rel="stylesheet" type="text/css" id="style_sheet" href="loginassets/css/skins/default.css">
    
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body id="top">
    <div class="page_loader"></div>

    <div class="login-16">
        <div class="login-16-inner">
            <div class="container">
                <div class="row login-box" style="width: 45%;">
                    <div class="col-lg-12 align-self-center pad-0">
                        <div class="form-section align-self-center">
                            <div class="logo">
                                <a href="/admin">
                                    <img src="{{$logo}}" alt="logo">
                                </a>
                            </div>
                            <h3>Sign in to continue to {{$title}}</h3>
                            <form class="form-horizontal auth-form">
                                <div class="form-group clearfix">
                                    <div class="form-box">
                                        <input type="text" class="form-control" name="username" id="username"
                                            placeholder="Enter username">
                                        <i class="flaticon-mail-2"></i>
                                    </div>
                                </div>
                                <div class="form-group clearfix">
                                    <div class="form-box">
                                        <input type="password" class="form-control" name="password" id="password"
                                            placeholder="Enter password">
                                        <i class="flaticon-password"></i>
                                    </div>
                                </div>

                                <div class="form-group clearfix">
                                    <button type="button"
                                        class="btn btn-primary btn-lg btn-theme w-100 admin-login">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                        </div>
                    </div>
                </div>
                <div class="card-body bg-light-alt text-center">
                    <span class="text-muted d-none d-sm-inline-block" style="color:#fff !important;">{{$title}} © <span
                            id="currentYear"></span></span>
                </div>
            </div>
        </div>
    </div>

    <script src="loginassets/js/jquery.min.js"></script>
    <script src="loginassets/js/popper.min.js"></script>
    <script src="loginassets/js/bootstrap.bundle.min.js"></script>
    <script src="loginassets/js/app.js"></script>
    
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
    // Show error with Toastr
    function showError(text) {
        toastr.error(text, 'Error!');
    }

    // Show info with Toastr
    function showInfo(text) {
        toastr.info(text, 'Info!');
    }

    // Set current year in footer
    $("#currentYear").text(new Date().getFullYear());

    // Prevent default form submission on Enter key, and trigger the appropriate button
    $(document).on('keypress', '.auth-form', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            if ($(".admin-login").is(":visible")) {
                $(".admin-login").click();
            } else if ($(".admin-login-verify").is(":visible")) {
                $(".admin-login-verify").click();
            }
        }
    });

    // Prevent full form submit
    $(document).on('submit', '.auth-form', function (e) {
        e.preventDefault();
    });

    // Handle login click
    $(".admin-login").click(function () {
        var $button = $(this);
        $button.data("previousHtml", $button.html());
        $button.html("Waiting...");
        $button.prop("disabled", true);

        var username = $("#username").val();
        var password = $("#password").val();

        if (username === "" || password === "") {
            showError('Username and Password are required');
            $button.html($button.data("previousHtml"));
            $button.prop("disabled", false);
            return;
        }

        $.ajax({
            url: '/admin-login',
            method: 'post',
            data: {
                'username': username,
                'password': password,
                '_token': "{{csrf_token()}}"
            },
            success: function (data) {
                $button.html($button.data("previousHtml"));
                $button.prop("disabled", false);

                if (data.status === 'SUCCESS') {
                    $('#box-header').html('Verify OTP');
                    $(".auth-form").html(data.view);

                    // Evaluate any inline scripts in the OTP view
                    var scripts = $(".auth-form script");
                    scripts.each(function () {
                        $.globalEval(this.innerText || this.textContent);
                    });

                    // Bind Enter key for OTP submission
                    $(document).on('keypress', '.auth-form', function (e) {
                        if (e.which === 13) {
                            e.preventDefault();
                            $(".admin-login-verify").click();
                        }
                    });
                } else {
                    showError(data.message);
                }
            }
        });
    });

    // Handle OTP verification (even if script not included dynamically)
    $(document).on("click", ".admin-login-verify", function () {
		var  lat = '75.76657668159756';
		var log = '26.854218625294205';
		
        var $button = $(this);
        var otp = $("#login").val();
        var previous = "Verify OTP"; // Default text

        if (otp === "") {
            showError('Please enter 6 digit OTP!');
            $button.html(previous);
            $button.prop("disabled", false);
            return;
        }

        $button.html("Waiting...");
        $button.prop("disabled", true);

        $.ajax({
            url: '/admin-login-verify',
            method: 'post',
            data: {
                'otp': otp,
				  'lat': lat,
                'log': log,
                '_token': "{{csrf_token()}}"
            },
            success: function (data) {
                if (data.status === 'SUCCESS') {
                    toastr.success(data.message, 'Success!', {
                        closeButton: true,
                        positionClass: "toast-top-right",
                        timeOut: "1000",
                        progressBar: true
                    });
					
					
					
                    setTimeout(function () {
                        location.reload(); // or redirect to dashboard
                    }, 1000);
					
					
					
					
					
                } else {
                    showError(data.message);
                    $button.html(previous);
                    $button.prop("disabled", false);
                }
            },
            error: function () {
                showError("Something went wrong. Please try again.");
                $button.html(previous);
                $button.prop("disabled", false);
            }
        });
    });
</script>



</body>

</html>
