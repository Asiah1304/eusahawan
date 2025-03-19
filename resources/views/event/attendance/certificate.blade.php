<div style="width:670px; height:970px; padding:10px; text-align:center; border: 10px solid #787878">
       <div style="width:640px; height:940px; padding:10px; text-align:center; border: 5px solid #787878"><br />
              <img src="{{public_path('logo-pkink-sijil.png')}}" alt="pkink logo" class="logo-sijil-img" width="240" height="100"><br>
              <!-- <img src="{{storage_path('app/public/logo-pkink-sijil.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"><br> -->

              <span style="font-size:20px">PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN<b></b></span><br /><br />
              <span style="font-size:15px">Kelantan State Economic Development Corporation<b></b></span><br />
              <img src="{{public_path('header-sijil.JPG')}}" alt="pkink logo" class="logo-sijil-img" width="350" height="100"><br>
              <!-- <span style="font-size:50px; font-weight:bold; font-family: 'DejaVu Sans', cursive;">Sijil Penyertaan</span> -->
              <!-- <br><br> -->
              <span style="font-size:20px"><i>Adalah dengan ini disahkan bahawa</i></span>
              <br><br>
              <span style="font-size:20px"><b>{{$usercollection['fullName']}}</b></span><br /><br />
              <span style="font-size:20px"><b>{{$usercollection['nric']}}</b></span><br /><br />
              @if($usercollection['institution'] != '')
              <span style="font-size:15px"><i>dari</i></span><br /><br />
              <span style="font-size:20px"><b>{{$usercollection['institution']}}</b></span><br /><br />
              @endif
              <span style="font-size:15px"><i>telah menyertai</i></span><br /><br />
              <span style="font-size:20px"><b>{{$event->name}}</b></span><br /><br />
              <span style="font-size:15px"><i>anjuran</i></span><br /><br />
              <span style="font-size:15px"><b>PERBADANAN KEMAJUAN IKTISAD NEGERI KELANTAN</b></span><br /><br />
              <span style="font-size:15px"><i>pada</i></span><br /><br />
              @if(\Carbon\Carbon::parse($event->date_start)->format('d.m.Y') != \Carbon\Carbon::parse($event->date_end)->format('d.m.Y'))
              <span style="font-size:20px"><b>{{ \Carbon\Carbon::parse($event->date_start)->format('d.m.Y')}} - {{ \Carbon\Carbon::parse($event->date_end)->format('d.m.Y')}}</b></span><br /><br />
              @else
              <span style="font-size:20px"><b>{{ \Carbon\Carbon::parse($event->date_start)->format('d.m.Y')}}</b></span><br /><br />
              @endif
              <span style="font-size:15px"><i>bertempat</i></span><br /><br />
              <span style="font-size:20px"><b>{{$event->location}}</b></span><br /><br /><br />
              <span style="font-size:15px"><b>DATO' SR. ZAMRI BIN ISMAIL</b></span><br />
              <span style="font-size:15px"><i>Ketua Pegawai Eksekutif Kumpulan PKINK</i></span><br><br>
              <div class="row">
                     {{$event['category']['name']}}
                     @if($event['category']['name'] != 'LASAK')
                     <img src="{{public_path('logo-tunas.png')}}" alt="tunas logo" class="logo-sijil-img" width="100" height="55">
                     @endif
                     <!-- <img src="{{storage_path('app/public/logo-tunas.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"> -->
                     <img src="{{public_path('kala-logo.png')}}" alt="tunas logo" class="logo-sijil-img" width="100" height="55">
                     <!-- <img src="{{storage_path('app/public/kala-logo.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"> -->
                     <img src="{{public_path('partner-logo.png')}}" alt="tunas logo" class="logo-sijil-img" width="100" height="55">
                     <!-- <img src="{{storage_path('app/public/partner-logo.png')}}" alt="tunas logo" class="logo-sijil-img" width="153" height="105"> -->

              </div>

       </div>
</div>