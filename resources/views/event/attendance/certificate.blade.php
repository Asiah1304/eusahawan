<!DOCTYPE html>
<html lang="ms">

<head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Sijil Penyertaan</title>
       <style>
              body {
                     text-align: center;
                     font-family: Arial, sans-serif;
              }

              .sijil-container {
                     width: 670px;
                     margin: auto;
                     padding: 20px;
                     border: 10px solid #787878;
                     position: relative;
              }

              .inner-container {
                     padding: 20px;
                     border: 5px solid #787878;
                     position: relative;
              }

              .title {
                     font-size: 50px;
                     font-weight: bold;
                     font-family: 'Brush Script MT', cursive;
              }

              .sub-title {
                     font-size: 20px;
              }

              .detail {
                     font-size: 20px;
                     font-weight: bold;
              }

              .sign {
                     margin-top: 50px;
                     font-size: 15px;
                     font-weight: bold;
              }

              .header {
                     position: absolute;
                     top: 10px;
                     left: 50%;
                     transform: translateX(-50%);
                     width: 100%;
              }

              .footer {
                     position: absolute;
                     bottom: 10px;
                     left: 50%;
                     transform: translateX(-50%);
                     width: 100%;
              }
       </style>
</head>

<body>

       <div class="sijil-container">
              <img src="{{ public_path('header-sijil.gif') }}" class="header">

              <div class="inner-container">
                     <span class="sub-title">PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN</span><br>
                     <span class="sub-title">Kelantan State Economic Development Corporation</span><br><br>

                     <span class="title">Sijil Penyertaan</span><br><br>

                     <span class="sub-title"><i>Adalah dengan ini disahkan bahawa</i></span><br><br>
                     <span class="detail">{{ $fullName }}</span><br><br>
                     <span class="detail">{{ $nric }}</span><br><br>

                     @if($institution)
                     <span class="sub-title"><i>dari</i></span><br><br>
                     <span class="detail">{{ $institution }}</span><br><br>
                     @endif

                     <span class="sub-title"><i>telah menyertai</i></span><br><br>
                     <span class="detail">{{ $eventName }}</span><br><br>

                     <span class="sub-title"><i>pada</i></span><br><br>
                     <span class="detail">{{ $eventDate }}</span><br><br>

                     <span class="sub-title"><i>bertempat</i></span><br><br>
                     <span class="detail">{{ $location }}</span><br><br>

                     <span class="sign">DATO' SR. ZAMRI BIN ISMAIL</span><br>
                     <span class="sub-title"><i>Ketua Pegawai Eksekutif Kumpulan PKINK</i></span><br><br>
              </div>

              <img src="{{ public_path('footer-sijil.png') }}" class="footer">
       </div>

</body>

</html>