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

.creat-event .modal-dialog {
  max-width: 970px; }

.creat-event .modal-header {
  padding: 30px;
  padding-bottom: 0;
  border: none; }
  .creat-event .modal-header h2 {
    margin-top: 20px; }

.creat-event .modal-body {
  padding: 30px;
  padding-top: 0; }
  .creat-event .modal-body .form-control {
    font-size: 12px; }
  .creat-event .modal-body textarea.form-control {
    height: 100px; }
  .creat-event .modal-body .b-r-0 {
    border-right: 0px; }

.creat-event select {
  height: 50px !important; }

.creat-event label {
  color: #18212c;
  font-size: 14px;
  font-weight: 600; }

.creat-event .input-group-text {
  background: transparent;
  border-color: #e1e1e1; }

.creat-event .search-area {
  position: relative; }
  .creat-event .search-area i {
    position: absolute;
    top: 50%;
    -webkit-transform: translateY(-50%);
    -ms-transform: translateY(-50%);
    transform: translateY(-50%);
    right: 15px;
    cursor: pointer; }
.m-t-50{margin-top:50px!important}

</style>

@endsection

@section('content')
<a id="button"></a>
<div class="c-subheader px-3">
    <ol class="breadcrumb border-0 m-0">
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


<div class="modal fade creat-event" id="creat-event">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2>CREATE EVENT</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="col-xl-7">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20">TITLE</label>
                                <input type="text" class="form-control" placeholder="Music Awards">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20" for="exampleFormControlTextarea">DESCRIPTION</label>
                                <textarea class="form-control" id="exampleFormControlTextarea" placeholder="In eu urna enim. Cras hendrerit ullamcorper malesuada. In justo lacus, pharetra nec imperdiet sed, congue at metus. Mauris eleifend nec neque in pretium. Nulla eleifend, enim ultrices ultrices ullamcorper."
                                    rows="4"></textarea>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-3">
                                <label class="m-t-20" for="exampleFormControlTextarea">DAY</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control" value="15 June 2018">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="m-t-20" for="exampleFormControlTextarea">HOUR</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control" value="10 am">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="m-t-20" for="exampleFormControlTextarea">MINUTE</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control" value="15 m">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="m-t-20" for="exampleFormControlTextarea">DURATION</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control" value="2 h 45 m">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20" for="exampleFormControlTextarea">LOCATION</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control b-r-0" value="New York City">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-crosshairs"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-5">
                        <label class="m-t-20">ADD SPONSORS</label>
                        <form class="search-area" action="#" method="post">
                            <input type="text" class="form-control" placeholder="Search Location">
                            <i class="fa fa-search"></i>
                        </form>

                        <div class="row">

                            <div class="col-md-12">
                                <label class="m-t-20" for="exampleFormControlTextarea">ADD GUEST</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control b-r-0" value="Search location">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20" for="val-skill">SET REMINDER</label>
                                <select class="form-control" id="val-skill" name="val-skill">
                                    <option value="">Please select</option>
                                    <option value="html">HTML</option>
                                    <option value="css">CSS</option>
                                    <option value="javascript">JavaScript</option>
                                </select>
                            </div>
                        </div>

                        <button class="btn btn-danger m-t-50">CREATE EVENT</button>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

    
<div class="container-fluid ">

    <div class="fade-in">
        
        <div class="row py-4">


            <main class="col-md-12">

                <div class="row">
                   
                    @foreach($events as $event)
                        
                        
                    <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3" src="{{asset('storage/' . $event['logo'])}}" alt="logo " height="50" layout="fixed-height">
                                    <div class="media-body">
                                        <h3 class="mt-0">{{$event['name']}}</h3>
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
                                        <p class="text-body">{{$event['start_date']}} - {{$event['end_date']}}</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Location</h5>
                                        <p class="text-body">{{$event['location']}}</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>Seat Left</h5>
                                        <p class="text-body">{{$event['seats']}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                    <ul>
                                        <li>
                                            @if($event['fee'] < 1)
                                            <p class="text-danger">Free</p>
                                            @else
                                            <p class="text-body">Fee : RM {{number_format($event['fee'], 2) }}</p>
                                            @endif
                                        </li>
                                    </ul>
                                    <div class="pull-right">
                                        <a class="btn btn-labeled btn-danger text-white" href="#" data-toggle="modal" data-target="#creat-event">
                                            <i class="text-white fa fa-calendar-check-o"></i>Register</a>
                                    </div>
                                </div>
                        </div>
                    </div>
                    @endforeach                   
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