<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                {{--                        <h4 class="card-title">Card Header Controls</h4>--}}
                <div style="cursor: pointer" onclick="$('#filter-btnx').click()">
                    <div class="row">
                        <div class="col-xl-8">
                            <i class="la la-server font-large-1" style="vertical-align: bottom"></i>
                            <span id="sensors_selected"></span>
                        </div>
                        <div class="col-xl-4">
                            <div class="d-none d-md-none d-lg-none d-xl-block">
                                <span style="float: right"
                                      class="badge badge-warning badge-square font-medium-1 badge_date_range"></span>
                                <i class="la la-calendar font-large-1" style="vertical-align: bottom; float: right"></i>
                            </div>
                            <div class="d-sm-block d-md-block d-lg-block d-xl-none">
                                <i class="la la-calendar font-large-1" style="vertical-align: bottom"></i>
                                <span class="badge badge-warning badge-square font-medium-1 badge_date_range"></span>
                            </div>

                        </div>
                    </div>


                </div>

                <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                <div class="heading-elements">
                    <ul class="list-inline mb-0" style="display: none">
                        <li><a id="filter-btnx" data-action="collapse"><i class="ft-plus"></i></a></li>
                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="card-content collapse" style="">
                <div class="card-body">
                    <form id="form-filters" class="form form-horizontal form-bordered">
                        <div class="form-body">
                            <div class="form-group row mx-auto">
                                <label class="col-sm-3 label-control" for="date_range">Date Range</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <input class="form-control date_range" name="date_range" type="text"
                                               id="date_range">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mx-auto">
                                <label class="col-sm-3 label-control" for="inputEmail1">Sensor</label>
                                <div class="col-sm-9">
                                    <div class="position-relative">
                                        <select name="sensors[]" class="select2 form-control" multiple="multiple"
                                                id="sensors">
                                        </select>
                                        <input onchange="select_all_sensors()" id="select-sensors"  type="checkbox"/> Select All

                                    </div>
                                </div>
                            </div>
                            <h4 class="mt-1 mb-1">Filters</h4>

                            <div id="search_field">
                                @php
                                    $i = 0;
                                    $keywords = session('filter_search_keyword');
                                    $value = session('filter_search_value');
                                @endphp
                                @if (!empty($keywords))
                                    @foreach($keywords as $keyword)

                                        <div class="input-group @if($i != 0) mt-1  @endif" id="field_{{$i}}">
                                            <select name="search_keyword[]"
                                                    class="form-control col-md-3">
                                                <option value="">Please Select</option>
                                                <option value="1" @if($keyword == 1) selected @endif>IP Source</option>
                                                <option value="2" @if($keyword == 2) selected @endif>Port Source</option>
                                                <option value="3" @if($keyword == 3) selected @endif>IP Destination</option>
                                                <option value="4" @if($keyword == 4) selected @endif>Port Destination</option>
                                                <option value="5" @if($keyword == 5) selected @endif>Source Country</option>
                                                <option value="6" @if($keyword == 6) selected @endif>Destination Country</option>
                                                <option value="7" @if($keyword == 7) selected @endif>Threat Name</option>
                                                <option value="8" @if($keyword == 8) selected @endif>Threat Class</option>
                                                <option value="9" @if($keyword == 9) selected @endif>Severity</option>
                                                <option value="10" @if($keyword == 10) selected @endif>Signature ID</option>
                                                <option value="11" @if($keyword == 11) selected @endif>Sensor Name</option>
                                                <option value="12" @if($keyword == 12) selected @endif>Technique Name</option>
                                            </select>
                                            @if(!empty($value[$i]))
                                            <input type="text" class="form-control col-md-9" id="first_value"
                                                   value="{{$value[$i]}}" name="search_value[]" placeholder="">
                                            @endif
                                            <span class="input-group-btn">
                                                @if($i == 0)
                                                <button onclick="add_field()"
                                                        type="button" class="btn btn-primary"
                                                        type="submit">
                                                    <i class="la la-plus"></i>
                                                </button>
                                                    @else
                                                    <button onclick="delete_field({{$i}})" type="button" class="btn btn-danger" type="submit">
                                                        <i class="la la-trash"></i> </button>
                                                @endif

                                            </span>

                                        </div>
                                        @php $i++ @endphp
                                    @endforeach
                                @else
                                    <div class="input-group">
                                        <select name="search_keyword[]" id="first_filter" class="form-control col-md-3">
                                            <option value="">Please Select</option>
                                            <option value="1">IP Source</option>
                                            <option value="2">Port Source</option>
                                            <option value="3">IP Destination</option>
                                            <option value="4">Port Destination</option>
                                            <option value="5">Source Country</option>
                                            <option value="6">Destination Country</option>
                                            <option value="7">Threat Name</option>
                                            <option value="8">Threat Class</option>
                                            <option value="9">Severity</option>
                                            <option value="10">Signature ID</option>
                                            <option value="11">Sensor Name</option>
                                            <option value="12">Technique Name</option>
                                        </select>
                                        <input type="text" class="form-control col-md-9" id="first_value"
                                               value="" name="search_value[]" placeholder="">
                                        <span class="input-group-btn">
                                <button onclick="add_field()" type="button" class="btn btn-primary" type="submit"><i
                                        class="la la-plus"></i> </button>

                            </span>

                                    </div>
                                @endif


                            </div>

                            <div class="row">
                                <div class="col-sm-12 mb-1">
                                    {{--                                        <button class="btn mt-1 btn-danger float-right ml-1" type="button"><i--}}
                                    {{--                                                    class="la la-eraser"></i> Reset--}}
                                    {{--                                        </button>--}}
                                   
                                    <button onclick="clear_data()" type="button" class="btn mt-1 btn-info float-right" type="submit" style="margin-left: 5px;"><i class="la la-eraser"></i> Clear</button>
                                   
                                    <button class="btn mt-1 btn-info float-right" onclick="saveFilter()"
                                            type="button"><i class="la la-filter"></i> Apply
                                    </button>

                                    <a class="btn mt-1 btn-outline-danger" href="javascript:void(0)"
                                       onclick="$('#filter-btnx').click()"> <i class="la la-times"></i> Close</a>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card" id="div_filter" style="display: none">
            <div class="card-header">
                {{--                        <h4 class="card-title">Card Header Controls</h4>--}}
                <div style="cursor: pointer" onclick="$('#filter-btnx').click()">
                    <div class="row">
                        <div class="col-xl-12">
                            <i class="la la-filter font-large-1" style="vertical-align: bottom"></i>
                            <span id="search_filter"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
