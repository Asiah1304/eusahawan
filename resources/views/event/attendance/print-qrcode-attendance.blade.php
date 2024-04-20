
<!DOCTYPE html>
<html>
<head>
    <title>Register Event | BPU</title>
    <style>
        .center{text-align: center;}
    </style>
</head>
<body>
    <div class="container">
        <br><br>
        <div class="login_logo login_border_radius1 ">
            <h3 class="center">
                <img src="{{public_path('logo-pkink.png')}}" alt="buipa logo" class="img" width="100" height="100"> 
                <br>
                KEHADIRAN PROGRAM BPU
            </h3>
        </div>
        <br><br>
        <div class="card center">
            <div class="card-header">
                <h2> KEHADIRAN <br>
                     {{strtoupper($event->name)}}<br>
                     {{strtoupper($qrlink->qr_session)}}
                </h2>
            </div>
            <div class="card-body">
                <br><br>
                <br><br>
                <img src="data:image/png;base64, {!! base64_encode(QrCode::format('svg')->size(400)->errorCorrection('H')->generate(url('events/attendance/'.$event->_id.'/'.$qrlink->token))) !!}">
            </div>
        </div>
        <br>
        <br>
        <br>
        <br>
        <p class="center">
        SILA IMBAS MENGGUNAKAN KAMERA ATAU PEMBACA KOD QR ANDA
        </p>
    </div>
</body>


</html>