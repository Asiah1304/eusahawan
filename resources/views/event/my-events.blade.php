@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/css/event-card.css')}}">
@endsection

@section('content')

<div class="container-fluid ">
    <div class="fade-in">
        <div class="row py-4">

            <main class="col-md-12">
            @if(count($events) >0)
                <div class="row">
                    @foreach($events as $event)
                    <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3" src="{{asset('storage/' . $event['logo'])}}" alt="logo " height="50" layout="fixed-height">
                                    <div class="media-body">
                                        <h3 class="mt-0">By John Doe</h3>
                                        <p>5 min ago</p>
                                    </div>

                                    <div class="dropdown custom-dropdown">
                                        <div data-toggle="dropdown">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </div>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#">Option 1</a>
                                            <a class="dropdown-item" href="#">Option 2</a>
                                            <a class="dropdown-item" href="#">Option 3</a>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="event-card-img">
                                <img class="img" src="{{asset('storage/' . $event['banner'])}}" alt="banner" height="320" layout="fixed-height">
                                <h4>{{$event['name']}}</h4>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto">
                                        <h5>Date</h5>
                                        <p>{{$event['start_date']}} - {{$event['end_date']}}</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Tickets</h5>
                                        <p>Avilable 26/ 100 {{$event['seats']}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-sponsor">
                                <div class="row justify-content-between">
                                    
                                    <div class="col-auto">
                                        <p>Free</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
            @else
                <div class="row">
                <div class="card-body">
                            <br><br><br>
                            <h2 class="text-center"> :(</h2>
                            <br>
                            <h2 class="text-center">There is no event you participate at the moment</h2>
                            <br>
                            <p class="text-center">
                                You can update Join events on Event Pages.
                               
                            </p>
                            <br><br><br>
                 </div>
                                    
            @endif

                    


                </div>
            </main>
        </div>
    </div>
</div>

@endsection

@section('javascript')
@endsection