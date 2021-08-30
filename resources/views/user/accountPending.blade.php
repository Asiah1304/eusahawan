
@extends('layouts.template.base')

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="card">
            <div class="card-body">
                <br><br><br>
                <h2 class="text-center"> Alert!</h2>
                <br>
                <h2 class="text-center"> Your account still pending from admin approval.</h2>
                <br>
                <p class="text-center">
                    You can update your profile <a href="{{url('/user-profile')}}">here</a> .
                </p>
                <br><br><br>
            </div>
        </div>
    </div>
</div>
@endsection

