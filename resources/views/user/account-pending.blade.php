
@extends('layouts.template.base')

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <br><br><br>
                <h2 class="text-center"> Alert!</h2>
                <br>
                @if(Auth::user()->registerComplete && (!Auth::user()->isApproved))
                @if (in_array(Auth::user()->role->name, ["teacher", "entrepreneur"]))
                <h2 class="text-center"> Your account still pending from secretariat approval.</h2>
               
                @else
                <h2 class="text-center"> Your account still pending from admin approval.</h2>
                @endif
                @elseif ((!Auth::user()->registerComplete) && (!Auth::user()->isApproved))
                    @if ((!Auth::user()->registerComplete) && Auth::user()->isApproved)
                        <h2 class="text-center"> Your account need to be completed for activation.</h2>     
                    @else                  
                        <h2 class="text-center"> Your account need to be completed for futher action.</h2>
                        @if (in_array(Auth::user()->role->name, ["entrepreneur"]))
                        <h4 class="text-center"> Please update your profile account and upload identification card picture in 3 days.</h4>
                        @endif
                    @endif
                @else
                <h2 class="text-center"> Your account was rejected by admin. Please update your profile for futher action.</h2>
                @endif

                <br>
                <p class="text-center">
                    You can update your profile.
                    <div class="mb-3 text-center">
                        <a class="font-weight-bold btn btn-success rounded p-3" href="{{url('/user-profile')}}">User Profile</a>
                    </div>
                </p>
                <br><br><br>
            </div>
        </div>
    </div>
</div>
@endsection

