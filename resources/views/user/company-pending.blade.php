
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
                <h2 class="text-center"> Syarikat kini menunggu kelulusan dari pihak sekretariat.</h2>
                <br>
                <p class="text-center">
                    Anda boleh mengemaskini profil syarikat.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">Kemaskini Profil Syarikat</a>
                    </div>
                </p>
                <br>     
                @else
                <h2 class="text-center"> Institusi anda telah mendaftarkan sebuah syarikat untuk sesi ini.</h2>
                <br>
                <p class="text-center">
                    Semak syarikat anda.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/institution-company')}}">Profil Syarikat</a>
                    </div>
                </p>
                <br>     
                @endif
                
                @else
                <h2 class="text-center"> Institusi anda tidak mempunyai syarikat untuk sesi ini.</h2>
                <br>
                <p class="text-center">
                Anda boleh membuat syarikat baru.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">Cipta Syarikat Baru</a>
                    </div>
                </p>
                <br> 
                @endif
                @else
                <h2 class="text-center"> Protune untuk sesi {{ now()->year }}  telah ditutup</h2>
                <br>
                <p class="text-center">
                    Anda boleh mencipta syarikat baru untuk sesi {{ now()->year }} apabila ia dibuka.
                </p>
                <br>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
