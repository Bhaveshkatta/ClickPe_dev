<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP for Login</title>
</head>
<body>
    <div class="neelpe-otp" style="text-align: center;
    background: #f68633;
    border-radius: 10px;
    padding: 20px;
    width: 100%;
    margin: 0 auto;
    font-weight: 600;">
        
    <img src="webassets/images/logo.jpg" style="width: 45%;">
    <p>Dear {{ $adminName }},</p>
    <p>Your One-Time Password (OTP) for login is</p>
    <p style="background: #fff;
    padding: 9px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 700;">{{ $otp }}</p>
    <p>Please enter this OTP to complete your login process.</p>
    <p>Thank you!</p>
    </div>
</body>
</html>
