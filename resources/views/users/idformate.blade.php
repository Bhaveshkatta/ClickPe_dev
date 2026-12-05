<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            text-align: center;
            margin: 0;
            padding-top: 5%;
            color: #333;
            background-color: #f4f4f4; /* Added background color */
        }
        .certificate {
            max-width: 350px;
            margin: 50px auto; /* Adjusted margin */
            height: 450px;
        }
        /*.card {*/
        /*    padding: 20px;*/
        /*    background : url('https://b2b.camlenio.in/public/uploads/certificate.png');*/
        /*    background-size: cover;*/
        /*    background-repeat: no-repeat;*/
        /*    background-position: center;*/
        /*    border: 2px solid #333;*/
        /*    border-radius: 10px;*/
        /*    height: 100%;*/
        /*    width: 100%;*/
            /*box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);*/
        /*}*/
        h1 {
            color: #26514d;
            font-size: 24px;
            margin-top: 60px; /* Adjusted margin */
        }
        p {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
        }
        .recipient h1 {
            color: #26514d;
            font-size: 18px;
            margin-bottom: 8px;
        }
        .date p {
            color: #555;
            font-size: 14px;
        }
        .signature i {
            color: #26514d;
            font-style: italic;
            font-size: 16px;
            margin-top: 20px; /* Adjusted margin */
        }
        img {
            max-width: 100%;
            height: auto; /* Make sure images don't exceed their container */
        }
        .author-logo
        {
            margin: 3px 0px;
        }
        /*{{ public_path('uploads/id-card-bg (1).jpg') }}*/
    </style>
</head>
<body>
    <div class="certificate">
<div class="card" style="background-image: url('{{ public_path('uploads/id-card-bg (1).jpg') }}'); padding: 20px;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            border: 2px solid #333;
            border-radius: 10px;
            height:540px;
            width: 100%;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <h1 class="uppercase" style="
    margin-block-start: 500px;
">{{ $authorName }}</h1>
            <div class="recipient">
                <img src="{{ $userData->profile }}" height="80" width="90" style="border-radius: 50%; border: 3px solid #26514d;">
                <h1>{{ $userData->name }}</h1>
                <span>USER NAME :</span>&nbsp;
                <i>{{ $userName }}</i><br><br>
                <span>PHONE NO :</span>&nbsp;
                <i>{{ $userData->phone }}</i>
            </div>
            <div class="date" style="margin-top:30px;">
                <p>Issued on Date: [ {{ $userData->created_at->format('Y-m-d') }} ]</p>
            </div>
            <div class="signature">
                <span>Authorized by :</span>&nbsp;
                <i>{{ $authorName }}</i>
            </div>
                <div class="author-logo">
                    <img src="{{ public_path('webassets/img/logo/logo.png') }}" height="70" width="100" style="margin-top:30px;">
               </div>
        </div>
    </div>
</body>
</html>
