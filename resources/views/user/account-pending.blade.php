
@extends('layouts.template.base')

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <br><br><br>
                <h2 class="text-center"> AMARAN!</h2>
                <br>
                @if(Auth::user()->registerComplete && (!Auth::user()->isApproved))
                @if (in_array(Auth::user()->role->name, ["teacher", "entrepreneur"]))
                <h2 class="text-center"> {{strtoupper('Akaun anda masih menunggu kelulusan dari pihak sekretariat')}}</h2>
               
                @else
                <h2 class="text-center"> {{strtoupper('Akaun anda masih menunggu kelulusan dari pihak pentadbir.')}}</h2>
                @endif
                @elseif ((!Auth::user()->registerComplete) && (!Auth::user()->isApproved))
                    @if ((!Auth::user()->registerComplete) && Auth::user()->isApproved)
                        <h2 class="text-center"> {{strtoupper('Akaun anda perlu dilengkapkan untuk pengaktifan.')}}</h2>     
                    @else                  
                        <h2 class="text-center"> {{strtoupper('Akaun anda perlu dilengkapkan untuk tindakan lanjut.')}}</h2>
                        @if (in_array(Auth::user()->role->name, ["entrepreneur"]))
                        <h4 class="text-center"> {{strtoupper('Sila kemaskini profil akaun anda dan muat naik gambar kad pengenalan dalam masa 3 hari.')}}</h4>
                        @endif
                    @endif
                @else
                <h2 class="text-center"> {{strtoupper('Akaun anda telah ditolak oleh pentadbir. Sila kemaskini profil anda untuk tindakan lanjut.')}}</h2>
                @endif

                <br>
                <p class="text-center">
                    {{strtoupper('Anda boleh mengemaskini profil anda.')}}
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/user-profile')}}">PROFIL PENGGUNA</a>
                    </div>
                </p>
                <br><br><br>
            </div>
        </div>
    </div>
</div>
@endsection

