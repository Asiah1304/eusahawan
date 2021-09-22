@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('/css/event-card.css')}}">
@endsection

@section('content')

<div class="container-fluid ">
    <div class="fade-in">
        <div class="row py-4">
            <!-- <aside class="col-md-3">
                <div class="border rounded bg-white mb-3 mt-0">
                    <div class="box-title border-bottom p-3">
                    <h6 class="m-0">Education</h6>
                    </div>
                    <div class="box-body p-3">
                    
                    <div class="col">
                        <div class="form-group">
                            <label id="name" class="form-label">
                            Institution Name
                            </label>
                            <input type="text" class="form-control" name="eduLevel" id="eduLevel" value="" placeholder="Ex. Software Developer" >

                        </div>
                    </div>
                    </div>
            </aside> -->

            <main class="col-md-12">

                <div class="row">
                    <!-- <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3 img-fluid" src="{{asset('img/logo.png')}}" alt="placeholder image">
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
                                <img class="img-fluid" src="{{asset('img/banner.jpg')}}" alt="placeholder image" data-toggle="modal" data-target="#evemt-view" width="400" height="320">
                                <h4>Event Name</h4>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto">
                                        <h5>Date</h5>
                                        <p>June 16, 2018</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Location</h5>
                                        <p>New York</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Tickets</h5>
                                        <p>Avilable 26/ 100</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-sponsor">
                                <div class="row justify-content-between">
                                    <div class="col-auto">
                                        <h4>Sponsor by</h4>
                                        <div class="card-sponsor-img">
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot1.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot2.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot3.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot4.png" alt="placeholder image">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <p>Free</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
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

                    <!-- <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3 img-fluid" src="{{asset('img/logo.png')}}" alt="placeholder image">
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
                                <img class="img-fluid" src="{{asset('img/banner.jpg')}}" alt="placeholder image" data-toggle="modal" data-target="#evemt-view" width="400" height="320">
                                <h4>Event Name</h4>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto">
                                        <h5>Date</h5>
                                        <p>June 16, 2018</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Location</h5>
                                        <p>New York</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Tickets</h5>
                                        <p>Avilable 26/ 100</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-sponsor">
                                <div class="row justify-content-between">
                                    <div class="col-auto">
                                        <h4>Sponsor by</h4>
                                        <div class="card-sponsor-img">
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot1.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot2.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot3.png" alt="placeholder image">
                                            </a>
                                            <a href="#">
                                                <img class="img-fluid" src="../assets/images/events/card-foot4.png" alt="placeholder image">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <p>Free</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    


                </div>
            </main>
        </div>
    </div>
</div>

@endsection

@section('javascript')
@endsection