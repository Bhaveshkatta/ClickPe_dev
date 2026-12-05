<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>Sign Up | & Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <script src="assets/js/layout.js"></script>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
</head>
<style>
    .error {
        color: red;
        margin-top: 5px;
    }
</style>

<body>

    <div class="auth-page-wrapper pt-5">
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>
            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <div>
                                <a href="index.html" class="d-inline-block auth-logo">
                                    <img src="assets/images/logo-light.png" alt="" height="50">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4 card-bg-fill">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <div class="avatar-lg mx-auto">
                                        <div class="avatar-title bg-light text-primary display-5 rounded-circle">
                                            <i class="ri-mail-line"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2 mt-4">
                                    <div class="text-muted text-center mb-4 mx-lg-3">
                                        <h4>Verify Your Email</h4>
                                        <p>Please Enter the 4 Digit Code Sent to <span class="fw-semibold">Your Registered Email Id</span></p>
                                    </div>

                                    <form id="otp-form" autocomplete="off">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="mb-3">
                                                    <label for="digit1-input" class="visually-hidden">Digit 1</label>
                                                    <input type="text" class="form-control form-control-lg bg-light border-light text-center" onkeyup="moveToNext(1, event)" maxlength="1" id="digit1-input" required>
                                                </div>
                                            </div><!-- end col -->
                                            <div class="col-3">
                                                <div class="mb-3">
                                                    <label for="digit2-input" class="visually-hidden">Digit 2</label>
                                                    <input type="text" class="form-control form-control-lg bg-light border-light text-center" onkeyup="moveToNext(2, event)" maxlength="1" id="digit2-input" required>
                                                </div>
                                            </div><!-- end col -->
                                            <div class="col-3">
                                                <div class="mb-3">
                                                    <label for="digit3-input" class="visually-hidden">Digit 3</label>
                                                    <input type="text" class="form-control form-control-lg bg-light border-light text-center" onkeyup="moveToNext(3, event)" maxlength="1" id="digit3-input" required>
                                                </div>
                                            </div><!-- end col -->
                                            <div class="col-3">
                                                <div class="mb-3">
                                                    <label for="digit4-input" class="visually-hidden">Digit 4</label>
                                                    <input type="text" class="form-control form-control-lg bg-light border-light text-center" onkeyup="moveToNext(4, event)" maxlength="1" id="digit4-input" required>
                                                </div>
                                            </div><!-- end col -->
                                        </div>

                                        <div class="mt-3">
                                            <button type="button" class="btn btn-success w-100" onclick="submitOtp()">Confirm</button>
                                        </div>
                                    </form><!-- end form -->

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> camlenio. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
    function moveToNext(inputNumber, event) {
        const input = document.getElementById(`digit${inputNumber}-input`);
        // Move to next input field when a value is entered
        if (input.value.length === 1) {
            if (inputNumber < 4) {
                document.getElementById(`digit${inputNumber + 1}-input`).focus();
            }
        }
    }

    function submitOtp() {
        // Capture the values from the OTP input fields
        const otp1 = document.getElementById('digit1-input').value;
        const otp2 = document.getElementById('digit2-input').value;
        const otp3 = document.getElementById('digit3-input').value;
        const otp4 = document.getElementById('digit4-input').value;

        // Combine them into a single variable (OTP string)
        const otp = otp1 + otp2 + otp3 + otp4;

        // Ensure OTP is complete
        if (otp.length === 4) {
            // Send the OTP to your server via an AJAX request
            axios.post('/verify-otp', { otp: otp })
                .then(response => {
                    // Handle response
                    if (response.data.success) {
                        // SweetAlert for success
                        Swal.fire({
                            icon: 'success',
                            title: 'OTP Verified!',
                            text: 'Your OTP has been successfully verified.',
                            confirmButtonText: 'Ok'
                        }).then(() => {
                            window.location.href = response.data.redirect_url;
                        });
                    } else {
                        // SweetAlert for error
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid OTP',
                            text: 'The OTP you entered is incorrect. Please try again.',
                            confirmButtonText: 'Ok'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error submitting OTP:', error);
                    // SweetAlert for error
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'There was an error processing your request. Please try again later.',
                        confirmButtonText: 'Ok'
                    });
                });
        } else {
            // SweetAlert for validation error
            Swal.fire({
                icon: 'warning',
                title: 'Invalid OTP',
                text: 'Please enter a valid 4-digit OTP.',
                confirmButtonText: 'Ok'
            });
        }
    }
</script>

</body>

</html>
