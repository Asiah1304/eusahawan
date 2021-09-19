@extends('layouts.template.base')

@section('css')
<style>
    .event-card {
  -webkit-box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.175);
  box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.175); }
  .event-card .card-header {
    background: #fff;
    padding: 15px 20px; }
  .event-card h3 {
    font-size: 16px;
    color: #18212c;
    font-weight: bold;
    margin-bottom: 0; }
  .event-card p {
    font-size: 12px;
    color: #847577;
    margin: 0; }
  .event-card .custom-dropdown {
    padding: 10px;
    padding-right: 0px;
    cursor: pointer; }
    .event-card .custom-dropdown .dropdown-menu {
      min-width: 7rem; }
    .event-card .custom-dropdown a {
      font-size: 12px; }
  .event-card .event-card-img {
    position: relative; }
    .event-card .event-card-img img {
      width: 100%;
      cursor: pointer; }
    .event-card .event-card-img h4 {
      position: absolute;
      left: 20px;
      bottom: 20px;
      color: #fff;
      font-size: 18px;
      margin-bottom: 0px; }
  .event-card .card-body h5 {
    font-size: 14px;
    color: #18212c;
    font-weight: 700; }
  .event-card .card-body p {
    font-size: 12px;
    color: #847577; }
  .event-card .card-sponsor {
    background: #f9f9f9;
    padding: 15px 20px; }
    .event-card .card-sponsor h4 {
      font-size: 14px;
      display: inline-block;
      margin-right: 5px; }
    .event-card .card-sponsor .card-sponsor-img {
      display: inline-block; }
    .event-card .card-sponsor p {
      color: #e53632;
      font-weight: 500;
      font-size: 14px;
      margin-top: 6px; }
  .event-card .card-footer {
    background: #FFF;
    border-top: 0px;
    padding: 20px; }
    .event-card .card-footer ul {
      display: inline-block;
      margin-bottom: 0px; }
      .event-card .card-footer ul li {
        display: inline-block;
        margin-right: 36px; }
    .event-card .card-footer a {
      font-size: 14px;
      color: #18212c; }
      .event-card .card-footer a i {
        color: #b9b9b9;
        margin-right: 5px; }

@media only screen and (max-width: 1199px) {
  .event-sideber-category ul {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap; }
    .event-sideber-category ul li {
      -ms-flex-preferred-size: 33%;
      flex-basis: 33%; } }

@media only screen and (max-width: 768px) {
  .event-sideber-category ul {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap; }
    .event-sideber-category ul li {
      -ms-flex-preferred-size: 50%;
      flex-basis: 50%; } }

@media screen and (max-width: 370px) {
  .event-card .card-sponsor .col-auto,
  .event-card .card-body .col-auto {
    width: 100% !important;
    margin-bottom: 10px; }
  .event-card .card-sponsor h4 {
    display: block; }
  .event-card .card-footer ul li {
    margin-right: 15px; } }

    .fixed-height-container {
   position: relative;
   width: 100%;
   height: 300px;
 }

 #button {
  display: inline-block;
  background-color: #FF9800;
  width: 50px;
  height: 50px;
  text-align: center;
  border-radius: 4px;
  position: fixed;
  bottom: 30px;
  right: 30px;
  transition: background-color .3s, 
    opacity .5s, visibility .5s;
  opacity: 0;
  visibility: hidden;
  z-index: 1000;
}
#button::after {
  content: "\f077";
  font-family: FontAwesome;
  font-weight: normal;
  font-style: normal;
  font-size: 2em;
  line-height: 50px;
  color: #fff;
}
#button:hover {
  cursor: pointer;
  background-color: #333;
}
#button:active {
  background-color: #555;
}
#button.show {
  opacity: 1;
  visibility: visible;
}
</style>
@endsection

@section('content')
<a id="button"></a>
<div class="c-subheader px-3">
          <ol class="breadcrumb border-0 m-0">
            <!-- <li class="breadcrumb-item"><a href="/">Home</a></li> -->
            <?php $segments = ''; ?>
            @for($i = 1; $i <= count(Request::segments()); $i++)
                <?php $segments .= '/'. Request::segment($i); ?>
                @if($i < count(Request::segments()))
                    @if(Request::segment($i) == 'mye-usahawan')
                        <li class="breadcrumb-item">My E-Usahawan</li>
                    @else
                        <li class="breadcrumb-item">{{ ucwords(str_replace('-', ' ', Request::segment($i))) }}</li>
                    @endif

                @else
                    @if( $i > 1 && (Request::segment($i-1) == 'user'))
                    <li class="breadcrumb-item active">User Details</li>
                    @elseif($i > 1 && in_array(Request::segment($i-1),array('view-institution','update-institution')))
                    <li class="breadcrumb-item active">Insitution Details</li>
                    @elseif($i > 1 && in_array(Request::segment($i-1),array('admin')))
                    <li class="breadcrumb-item active">Admin Details</li>
                    @else
                    <li class="breadcrumb-item active">{{ ucwords(str_replace('-', ' ', Request::segment($i))) }}</li>
                    @endif
                @endif
            @endfor
          </ol>
        </div>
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
                                        <h3 class="mt-0">{{$event['name']}}</h3>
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
                                        <h5>Location</h5>
                                        <p>{{$event['location']}}</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Seat Left</h5>
                                        <p>{{$event['seats']}}</p>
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

<script>
    var btn = $('#button');

$(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('show');
  } else {
    btn.removeClass('show');
  }
});

btn.on('click', function(e) {
  e.preventDefault();
  $('html, body').animate({scrollTop:0}, '300');
});
</script>
@endsection