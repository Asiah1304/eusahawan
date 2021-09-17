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
</style>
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
                    <div class="col-xl-4">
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
                    </div>

                    <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3 img-fluid" src="../assets/images/events/event-head2.png" alt="placeholder image">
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
                                <img class="img-fluid" src="../assets/images/events/event-main2.jpg" alt="placeholder image" data-toggle="modal" data-target="#evemt-view">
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
                            <div class="card-footer">
                                <ul>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-heart"></i>126
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-comment"></i>03
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-sign-out"></i>
                                        </a>
                                    </li>
                                </ul>
                                <div class="pull-right">
                                    <a href="#">
                                        <i class="fa fa-bar-chart"></i>Insights</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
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
                    </div>


                </div>
            </main>
        </div>
    </div>
</div>

@endsection

@section('javascript')
@endsection