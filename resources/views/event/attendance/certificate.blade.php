<style>
       /* Pastikan kontainer utama tidak melebihi saiz halaman */
       .certificate-container {
              width: 670px;
              height: 970px;
              padding: 10px;
              text-align: center;
              position: relative;
              overflow: hidden;
              /* Elak content keluar dari halaman */
              page-break-inside: avoid;
              /* Pastikan tidak pecah halaman */
       }

       .certificate-content {
              width: 640px;
              height: 940px;
              padding: 10px;
              text-align: center;
              display: flex;
              flex-direction: column;
              justify-content: center;
              align-items: center;
              font-size: 20px;
       }

       .title {
              font-size: 50px;
              font-weight: bold;
              font-family: 'DejaVu Sans', cursive;
       }

       .content {
              max-width: 600px;
              word-wrap: break-word;
              overflow-wrap: break-word;
              font-size: 18px;
       }

       .signature {
              font-size: 15px;
              font-weight: bold;
              margin-top: 30px;
       }

       /* Mengecilkan kandungan jika terlalu panjang */
       .certificate-container.long-content {
              transform: scale(0.95);
              transform-origin: top center;
       }

       /* Untuk gambar footer, pastikan ia muat */
       .footer-img {
              max-width: 450px;
              height: auto;
       }

       /* Untuk elak teks terlalu besar jika panjang */
       .dynamic-font-size {
              font-size: calc(22px - (0.5px * var(--text-length)));
              /* Kecilkan ikut panjang teks */
       }
</style>

<div class="certificate-container {{ strlen($usercollection['fullName']) > 30 ? 'long-content' : '' }}">
       <div class="certificate-content">
              <img src="{{public_path('logo-pkink-sijil.png')}}" alt="pkink logo" class="logo-sijil-img" width="240" height="100">
              <br>
              <span class="title">Sijil Penyertaan</span>
              <br><br>
              <p class="content dynamic-font-size" style="--text-length: {{ strlen($usercollection['fullName']) }}">
                     Adalah dengan ini disahkan bahawa <br>
                     <b>{{ strtoupper($usercollection['fullName']) }}</b> <br>
                     ({{ strtoupper($usercollection['nric']) }})
              </p>
              @if($usercollection['institution'] != '')
              <p class="content">dari</p>
              <p class="content"><b>{{ strtoupper($usercollection['institution']) }}</b></p>
              @endif
              <p class="content">telah menyertai dengan jayanya</p>
              <p class="content"><b>{{ strtoupper($event->name) }}</b></p>
              <p class="content">pada</p>
              <p class="content"><b>{{ $event->date_start->format('d.m.Y') }}</b></p>
              <p class="content">bertempat</p>
              <p class="content"><b>{{ strtoupper($event->location) }}</b></p>

              <p class="signature">
                     DATO' SR. ZAMRI BIN ISMAIL<br>Ketua Pegawai Eksekutif Kumpulan PKINK
              </p>

              <div class="row">
                     @if(!in_array($event['category']['name'], ['LATIHAN KEUSAHAWANAN KHAS (LASAK)', 'PROGRAM KEUSAHAWANAN PASCA']))
                     <img src="{{public_path('footer-sijil.png')}}" alt="footer logo" class="footer-img">
                     @else
                     <img src="{{public_path('footer-sijil-lasak.JPG')}}" alt="footer logo" class="footer-img">
                     @endif
              </div>
       </div>
</div>