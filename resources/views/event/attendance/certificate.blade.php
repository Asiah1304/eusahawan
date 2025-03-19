<div style="width:670px; height:970px; padding:10px; text-align:center">
       <div style="width:640px; height:940px; padding:10px; text-align:center"><br />
              <img src="{{public_path('logo-pkink-sijil.png')}}" alt="pkink logo" class="logo-sijil-img" width="240" height="100"><br>
              <!-- <img src="{{storage_path('app/public/logo-pkink-sijil.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"><br> -->

              <span style="font-size:20px">PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN<b></b></span><br />
              <span style="font-size:15px">Kelantan State Economic Development Corporation<b></b></span><br />
              <img src="{{public_path('header-sijil.JPG')}}" alt="pkink logo" class="logo-sijil-img" width="400" height="100"><br>
              <!-- <span style="font-size:50px; font-weight:bold; font-family: 'DejaVu Sans', cursive;">Sijil Penyertaan</span> -->
              <!-- <br><br> -->
              <span style="font-size:20px">Adalah dengan ini disahkan bahawa</span>
              <br><br>
              <span style="font-size:25px"><b>{{$usercollection['fullName']}}</b></span><br /><br />
              <span style="font-size:25px"><b>({{$usercollection['nric']}})</b></span><br /><br />
              @if($usercollection['institution'] != '')
              <span style="font-size:20px">dari</span><br /><br />
              <span style="font-size:25px"><b>{{$usercollection['institution']}}</b></span><br /><br />
              @endif
              <span style="font-size:20px">telah menyertai dengan jayanya</span><br /><br />
              <span style="font-size:25px"><b>{{$event->name}}</b></span><br /><br />
              <!-- <span style="font-size:15px"><i>anjuran</i></span><br /><br />
              <span style="font-size:15px"><b>PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN</b></span><br /><br /> -->
              <span style="font-size:20px">pada</span><br /><br />
              @if(\Carbon\Carbon::parse($event->date_start)->format('d.m.Y') != \Carbon\Carbon::parse($event->date_end)->format('d.m.Y'))
              <span style="font-size:25px"><b>{{ \Carbon\Carbon::parse($event->date_start)->format('d.m.Y')}} - {{ \Carbon\Carbon::parse($event->date_end)->format('d.m.Y')}}</b></span><br /><br />
              @else
              <span style="font-size:25px"><b>{{ \Carbon\Carbon::parse($event->date_start)->format('d.m.Y')}}</b></span><br /><br />
              @endif
              <span style="font-size:20px">bertempat</span><br /><br />
              <span style="font-size:25px"><b>{{$event->location}}</b></span><br /><br /><br /><br />
              <span style="font-size:25px"><b>DATO' SR. ZAMRI BIN ISMAIL</b></span><br />
              <span style="font-size:20px">Ketua Pegawai Eksekutif Kumpulan PKINK</span><br /><br />
              <div class="row">
                     @if(!in_array($event['category']['name'], ['LATIHAN KEUSAHAWANAN KHAS (LASAK)', 'PROGRAM KEUSAHAWANAN PASCA']))
                     <img src="{{public_path('footer-sijil.png')}}" alt="tunas logo" class="logo-sijil-img" width="450" height="100">
                     @else
                     <img src="{{public_path('footer-sijil-lasak.JPG')}}" alt="tunas logo" class="logo-sijil-img" width="450" height="175">
                     @endif
                     <!-- <img src="{{storage_path('app/public/partner-logo.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"> -->

              </div>

       </div>
</div>