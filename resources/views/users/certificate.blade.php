<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Authorization</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            text-align: center;
            margin: 0;
            padding-top: 10%;
            color: #333;
        }
        .certificate {
            max-width: 750px;
            margin: 100px auto;
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid #333;
        }
        h1 {
            color: #333;
            font-size: 28px;
        }
        p {
            color: #555;
            font-size: 16px;
            line-height: 1.5;
        }
        .recipient h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .date p {
            color: #555;
            font-size: 16px;
        }
        .signature  {
            margin-bottom: 50px;
        }
        .signature i {
            color: #333;
            font-style: italic;
            font-size: 18px;
        }
        /*.card{*/
        /*    padding: 25px; */
        /*    background-image: url('public/uploads/certificate.png');*/
        /*    background-size: cover;*/
        /*    background-repeat: no-repeat;*/
        /*    background-position: center;*/
        /*    margin: 5px 5px;*/
        /*}*/
        /*'{{ public_path('uploads/certificate-background (1).jpg') }}'*/
    </style>
</head>
<body>
    <div class="certificate">
<div class="card" style="background-image: url('{{ public_path('uploads/certificate-background (1).jpg') }}'); padding:42px;  background-size: cover; background-repeat: no-repeat; background-position: center; ">
            <h1 style="padding-top:12px; font-size:52px; color: #e2bf57; line-height: 0.6;">Certificate <bR>  <span style="
    font-size: 26px;
    color: #e2bf57;
"> of Authorization</span></h1>
            <p style="
    margin-block-end: 0;
    line-height: 0.5;
">This is to certify that</p>
            <div class="recipient">
                <h2>{{ $userData->name }}</h2>
                <p>is authorized to perform the following:</p>
            </div>
            <div class="date">
                <p>Issued on Date : [ {{ $userData->created_at->format('Y-m-d') }} ]</p>
            </div>
            <div class="signature">
                <p>Authorized by:</p>
                <i>{{$authorName}}</i>
            </div>
            <img class="logo" src="{{ public_path('webassets/img/logo-bg.png') }}" height="30px" width="100" style="margin-bottom:30px;">
        </div>
    </div>
</body>
</html>
