
@extends('layouts.template.base')

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <br><br><br>
                <h2 class="text-center"> Alert!</h2>
                <br>
                @if (in_array(Auth::user()->role->name, ["teacher"]))
                @if ($pro_stat == 0)
                
                @if (!Auth::user()->institution->companies->where('year', now()->year)->first->count() == null)
                @if (!Auth::user()->institution->companies->where('year', now()->year)->first->isApproved)
                <h2 class="text-center"> {{strtoupper('Syarikat kini menunggu kelulusan dari pihak sekretariat.')}}</h2>
                <br>
                <p class="text-center">
                    {{strtoupper('Anda boleh mengemaskini profil syarikat.')}}
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">KEMASKINI PROFIL SYARIKAT</a>
                    </div>
                </p>
                <br>     
                @else
                <h2 class="text-center"> SEKOLAH ANDA TELAH MENDAFTARKAN SEBUAH SYARIKAT UNTUK SESI INI.</h2>
                <br>
                <p class="text-center">
                    SEMAK SYARIKAT ANDA
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/institution-company')}}">PROFIL SYARIKAT</a>
                    </div>
                </p>
                <br>     
                @endif
                
                @else
                <h2 class="text-center"> SEKOLAH ANDA TIDAK MEMPUNYAI SYARIKAT UNTUK SESI INI.</h2>
                <br>
                <p class="text-center">
                ANDA BOLEH MEMBUAT SYARIKAT BAHARU.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">TAMBAH SYARIKAT BAHARU</a>
                    </div>
                </p>
                <br> 
                @endif
                @else
                <h2 class="text-center"> PROTUNE UNTUK SESI {{ now()->year }}  TELAH DITUTUP</h2>
                <br>
                <p class="text-center">
                    ANDA BOLEH MENCIPTA SYARIKAT BAHARU UNTUK SESI {{ now()->year }} APABILA IA DIBUKA.
                </p>
                <br>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
