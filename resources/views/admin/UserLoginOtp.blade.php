<!DOCTYPE html>
<html>

<head>
    <title>OTP Verification</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .otp-box {
            width: 350px;
            margin: 100px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px #ddd;
            text-align: center;
        }

        .otp-input {
            width: 100%;
            padding: 12px;
            font-size: 22px;
            text-align: center;
            letter-spacing: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 20px 0;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }

        #msg {
            margin-top: 15px;
            color: red;
        }
    </style>

</head>

<body>


    <div class="otp-box">

        <h3>Enter OTP</h3>

        <p>OTP sent on your registered email</p>


        <input type="text" id="otp" maxlength="4" class="otp-input" placeholder="----"
            oninput="this.value=this.value.replace(/[^0-9]/g,'')">


       <button type="button" class="btn verify-otp-btn">
    Verify OTP
</button>


        <div id="msg"></div>

    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <!-- <script>

        function verifyOtp() {
            console.log("OTP button clicked");

            let otp = $("#otp").val();


            if (otp == "") {
                $("#msg").html("Please Enter OTP");
                return;
            }


            $.ajax({

                url: "{{ url('/otpverify') }}",

                type: "POST",

                data: {
                    otp: otp,
                    _token: "{{ csrf_token() }}",
                    log: navigator.userAgent,
                    lat: "",
                },

                success: function (res) {
                    console.log(res);

                    if (res == 1 || res == "1") {
                        window.location.href = "/dashboard";
                    }
                    else {
                        $("#msg").html(res);
                    }
                },

                error: function (xhr) {
                    console.log(xhr.responseText);
                    $("#msg").html("Something went wrong");
                }

            });

        }

    </script> -->


</body>

</html>