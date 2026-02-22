@extends('layouts.template.base')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/css/event-card.css') }}">
@endsection

@section('content')
<a id="button"></a>
<div class="modal fade creat-event" id="register-event" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2>SAHKAN PENDAFTARAN PROGRAM</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="col-xl-7">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20">TAJUK</label>
                                <input type="text " class="form-control text-body title" placeholder="PROTUNE BPU" readonly oninput="this.value = this.value.toUpperCase()">
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">TARIKH</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control text-body date" value="15 JUNE 2018" readonly>
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-clock-o"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">TEMPOH</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control text-body duration" value="2 h 45 m" readonly>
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
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">LOKASI</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control b-r-0 text-body location" value="New York City" readonly oninput="this.value = this.value.toUpperCase()">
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
                        @if (Auth::user()->role->name == 'teacher')
                        <label class="m-t-20">NAMA PENDAFTAR</label>
                        <form class="search-area" action="#" method="post">
                            <input type="text" class="form-control text-body username" placeholder="NAMA PENDAFTAR" readonly oninput="this.value = this.value.toUpperCase()">
                            <i class="fa fa-user"></i>
                        </form>
                        @else
                        <label class="m-t-20">NAMA PESERTA</label>
                        <form class="search-area" action="#" method="post">
                            <input type="text" class="form-control text-body username" placeholder="NAMA PESERTA" readonly oninput="this.value = this.value.toUpperCase()">
                            <i class="fa fa-user"></i>
                        </form>
                        @endif


                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">YURAN PENDAFTARAN</label>
                                <div class="input-group clockpicker">
                                    <input type="text" class="form-control b-r-0 text-body fee" value="Search location" readonly oninput="this.value = this.value.toUpperCase()">
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-money"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (Auth::user()->role->name == 'teacher')
                    <form id="form" method="POST" enctype="multipart/form-data" class="col-xl-12">
                        @csrf
                        <label class="m-t-20 mt-4" for="exampleFormControlTextarea">PELAJAR</label>
                        <table id="example" class="display select table" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>NAMA</th>
                                    <th>GRED</th>
                                    <th>JAWATAN</th>
                                    <th>EMEL</th>
                                    <th><input id="select_all" value="1" type="checkbox"></th>
                                </tr>
                            </thead>
                            <tfoot>
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->details->fullName }}</td>
                                    <td>{{ $user->grade ? $user->grade->name : ($user->userarchive->grade->name ?? 'N/A') }}</td>
                                    <td>
                                        @php
                                            if (in_array($user->role->name, ["teacher"])) {
                                                $rol = strtoupper("Penyelia");
                                            } elseif (in_array($user->role->name, ["student"])) {
                                                $rol = ($user->position && $user->position->name) ? 
                                                    strtoupper($user->position->name) : "N/A";
                                            } else {
                                                $rol = "N/A";
                                            }
                                        @endphp
                                        {{ $rol }}
                                    </td>
                                    <td>{{ $user->email ? $user->email : 'N/A' }}</td>
                                    <td><input type="checkbox" name="user_id[]" value={{ $user->_id }}>
                                    </td>
                                </tr>
                                @endforeach
                            </tfoot>
                        </table>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">RESIT BAYARAN</label>
                                <div class="input-group clockpicker">
                                   <!-- <input type="file" class="form-control" name="paymentreceipt" onchange="readProductImg(this);" accept="image/*" required />-->
                                    <input type="file" class="form-control paymentreceipt" name="paymentreceipt" accept="image/*" />
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-money"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger m-t-50 pull-right" href="#">DAFTAR</button>
                    </form>
                    {{-- <form id="form" method="POST"  enctype="multipart/form-data" class="col-xl-12">
                            @csrf
                            <label class="m-t-20 mt-4" for="exampleFormControlTextarea">PELAJAR</label>
                            <table id="example" class="display select table" cellspacing="0" width="100%">
                                <thead>
                                   <tr>
                                      <th>NAMA</th>
                                      <th>GRED</th>
                                      <th>JAWATAN</th>
                                      <th>EMEL</th>
                                      <th><input id="select_all" value="1" type="checkbox"></th>
                                   </tr>
                                </thead>
                                <tfoot>
                                   <tr class="item">
                                    <td class="name"></td>
                                    <td class="grade"></td>
                                    <td class="position">JAWATAN</td>
                                    <td class="email"></td>
                                    <td><input class="user_id" type="checkbox" name="user_id[]" value=></td> 
                                   </tr>
                                 </tfoot>
                             </table>
                         <button  type="submit" class="btn btn-danger m-t-50 pull-right" href="#">DAFTAR</button>
                        </form> --}}
                    @else
                    <form id="form1" method="POST" enctype="multipart/form-data" class="col-xl-12">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <label class="m-t-20 mt-4" for="exampleFormControlTextarea">RESIT BAYARAN</label>
                                <div class="input-group clockpicker">
                                    <input type="file" class="form-control" name="paymentreceipt" onchange="readProductImg(this);" accept="image/*" />
                                    <span class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="fa fa-money"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger m-t-50 pull-right" href="#">DAFTAR</button>
                        @endif
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>


<div class="container-fluid ">

    <div class="fade-in">
        @if (count($events) > 0)
        <div class="row py-4">


            <main class="col-md-12">

                <div class="row">

                    @foreach ($events as $event)
                    <div class="col-xl-4">
                        <div class="card event-card">
                            <div class="card-header">
                                <div class="media">
                                    <img class="mr-3" src="{{ asset('storage/' . $event['logo']) }}" alt="logo " height="50" layout="fixed-height">
                                    <div class="media-body">
                                        <h3 class="mt-0">{{ $event['name'] }}</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="event-card-img">
                                <img class="img" src="{{ asset('storage/' . $event['banner']) }}" alt="banner" height="320" layout="fixed-height">
                                <h4>{{ $event['name'] }}</h4>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto">
                                        <h5>TARIKH</h5>
                                        <p class="text-body">{{ $event['start_date'] }} -
                                            {{ $event['end_date'] }}
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>LOKASI</h5>
                                        <p class="text-body">{{ $event['location'] }}</p>
                                    </div>
                                    <div class="col-auto">
                                        <h5>BAKI KEKOSONGAN PENYERTAAN</h5>
                                        <p class="text-body">{{ $event['seats'] }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <ul>
                                    <li>
                                        @if ($event['fee'] < 1) <p class="text-danger">PERCUMA</p>
                                            @else
                                            <p class="text-body">YURAN : RM
                                                {{ number_format($event['fee'], 2) }}
                                            </p>
                                            @endif
                                    </li>
                                </ul>
                                <div class="pull-right">
                                    <a class="btn btn-labeled btn-danger text-white {{ is_numeric($event['seats']) ? ($event['seats'] <= 0 ? 'disabled' : '') : '' }} {{($event['participated'] === 'Sudah Berdaftar') ? 'disabled' : ''}}" data-href="/event/register/{{ $event['id'] }}/{{ Auth::id() }}" data-title="{{ $event['name'] }}" data-location="{{ $event['location'] }}" data-start="{{ $event['start_date'] }}" data-id="/event/register/{{ $event['id'] }}" data-end="{{ $event['end_date'] }}" data-fee="RM {{ number_format($event['fee'], 2) }}" data-toggle="modal" data-target="#register-event">
                                        <i class="text-white fa fa-calendar-check-o"></i>{{$event['participated']}}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </main>
        </div>
        @else
        <div class="row">
            <div class="card-body">
                <br><br><br>
                <h2 class="text-center"> :(</h2>
                <br>
                <h2 class="text-center">TIDAK ADA PROGRAM YANG DAPAT ANDA IKUTI BUAT MASA INI.</h2>
                <br>
                <br><br><br>
            </div>
            @endif
        </div>
    </div>


    @endsection

    @section('javascript')
    <script type="text/javascript" src="{{ asset('/js/admire/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/js/admire/popper.min.js') }}"></script>





    <script>
        var btn = $('#button');

        $("#select_all").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        $(document).ready(function() {



            $('.modal').on('show.bs.modal', function(e) {
                var href = $(e.relatedTarget).data('href');
                // var users = $(e.relatedTarget).data('users');
                var startDate = $(e.relatedTarget).data('start').toString().split("/");
                var endDate = $(e.relatedTarget).data('end').toString().split("/");
                var start_date = new Date(+startDate[2], startDate[1] - 1, +startDate[0]);
                var end_date = new Date(+endDate[2], endDate[1] - 1, +endDate[0]);
                var durationDay = ((end_date.getTime() - start_date.getTime()) / (1000 * 3600 * 24)) + 1;
                var action = $(e.relatedTarget).data('id');
                var action1 = $(e.relatedTarget).data('href');
                var date = start_date.toLocaleDateString('en-GB', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                }).replace(/ /g, ' ');
                var fee = '';
                if ($(e.relatedTarget).data('fee') != 'RM 0.00') fee = $(e.relatedTarget).data('fee');
                else fee = 'Free';
                var location = $(e.relatedTarget).data('location');

                $('.title').attr('value', $(e.relatedTarget).data('title'));
                $('.username').attr('value', '{{ strtoupper(Auth::user()->details->fullName) }}');
                $('.date').attr('value', date);
                $('.duration').attr('value', durationDay.toString() + ' Days');
                $('.fee').attr('value', fee);
                $('.location').attr('value', location);
                $('#confirmReg').attr('href', href);
                $('#form').attr('action', action);
                $('#form1').attr('action', action1);

                if (fee === 'Free') {
                    $('.paymentreceipt').prop('required', false);
                    $('.paymentreceipt').val(''); // clear file if previously selected
                } else {
                    $('.paymentreceipt').prop('required', true);
                }

                // $.each(users, function(index, value){

                // $("tr.item").each(function() {
                //     $(this).find("th.name").val(value['_id']),
                //     $(this).find("th.grade").val(value['']),
                //     $(this).find("th.position").val(value['']),
                //     $(this).find("th.email").val(value['']),
                //     $(this).find("input.user_id").val(value['']),

                // });
                // });


            });

        });




        $(window).scroll(function() {
            if ($(window).scrollTop() > 300) {
                btn.addClass('show');
            } else {
                btn.removeClass('show');
            }
        });

        btn.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, '300');
        });
    </script>
    @endsection