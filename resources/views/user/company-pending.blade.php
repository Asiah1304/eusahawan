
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
                @if (Auth::user()->institution->company)
                @if (!Auth::user()->institution->company->isActive)
                <h2 class="text-center"> Company currently pending at secretariat approval.</h2>
                <br>
                <p class="text-center">
                    You can update the company profile.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">Update Company Profile</a>
                    </div>
                </p>
                <br>     
                @else
                <h2 class="text-center"> Your institution already registered a company.</h2>
                <br>
                <p class="text-center">
                    View your company.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/institution-company')}}">Company Profile</a>
                    </div>
                </p>
                <br>     
                @endif
                
                @else
                <h2 class="text-center"> Your institution does not have company yet.</h2>
                <br>
                <p class="text-center">
                    You can create a new company.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/company')}}">Create New Company</a>
                    </div>
                </p>
                <br> 
                @endif
                
   
                @endif

                <br><br>
            </div>
        </div>
    </div>
</div>
@endsection
