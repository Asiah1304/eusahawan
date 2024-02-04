@extends('layouts.template.base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/forms/selects/select2.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
@endsection

@section('content')
<div class="container-fluid ">
    <div class="fade-in">
        @can('isAdmin')
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <div class="card">
                <div class="card-header">
                    <div class="float-left"><strong>TETAPAN PAPAN TANDA</strong> </div>
                </div>
                <div class="card-body card-block">
                    <form action="signboard-settings" method="post" class="form-horizontal">   
                        @csrf
                        <div class="col-12 col-md-12">                  
                    
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <label id="name" class="form-label font-weight-bold">
                                                Tajuk
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="title" id="title" value=""required>            
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Input -->
                                    </div>
                                    <div class="row">
                                        <!-- Input -->
                                        <div class="col-sm-12 mb-2">
                                            <div class="form-group">
                                                <label id="content" class="form-label font-weight-bold">
                                                Kandungan
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                <textarea class="form-control" rows=5  name="content" value="" required></textarea>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label for="start-date">Tarikh Mula
                                                <span class="text-danger">*</span>
                                                </label>
                                                <input type="datetime-local" class="form-control"  id="start-date" name="start">                                               
                                            </div>                                            
                                        </div>
                                        <!-- End Input -->
                                        <div class="col-sm-6 mb-2">
                                            <div class="form-group">
                                                <label for="end-date">Tarikh Tamat
                                                <span class="text-danger">*</span>
                                                </label>
                                                <input type="datetime-local" class="form-control" id="end-date" name="end">                                               
                                            </div>                                            
                                        </div>
                                    
                                    </div>
                    
                                <br>
                                <label id="View By" class="form-label font-weight-bold">
                                Papar Mengikut
                                </label><br/>
                                <input type="checkbox" id="select-all"> Pilih Semua <br/>
                                <input type="checkbox" name="role[]" value="student"> Pelajar <br/>
                                <input type="checkbox" name="role[]" value="entrepreneur"> Perniaga <br/>
                                <input type="checkbox" name="role[]" value="teacher"> Guru <br/>
                                <input type="checkbox" name="role[]" value="secretariat"> Sekretariat <br/><br/> 

                                                                
                                <button class="btn btn-info pull-right mt-4">HANTAR</button>
                            </div>
                            

                        </div>
                    
                        
                    
                    </form>
                </div>
            </div>
        @endcan
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Senarai Notis</h4>
            </div>
            <div class="card-body">
                <div class="row">
                <div class="col s12" style="overflow: auto">
                    <table id="table" class="table table-striped table-bordered dataTable no-footer"></table>
                </div>
                </div>  
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
    <script type="text/javascript" src="{{asset('js/admire/components.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/jquery-toast/jquery.toast.min.js')}}"></script>
    <script src="{{asset('/app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    
    <script>
        $(".select2").select2({
            closeOnSelect: false
        });

         
        $(function () {
            var table = $('.table').DataTable({
                
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.settings.signboard.list') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
                    {data: 'title', name: 'title', title: "Tajuk"},
                    {data: 'content', name: 'content', title: "Kandungan"},
                    {data: 'role', name: 'role', title: "Peranan"},
                    {data: 'start.display', name: 'start', title: "Mula"},
                    {data: 'end.display', name: 'end', title: "Tamat"},
                    {data: 'created_at.display', name: 'created_at', title: "Dibuat Pada"},
                    {data: 'action', name: 'action', title: "Tindakan"}
                ]
            });
          


        }); 
        $(document).ready(function() {
            $('#select-all').click(function() {
                var checked = this.checked;
                $('input[type="checkbox"]').each(function() {
                    this.checked = checked;
                });
            })
        });       
    </script>

@endsection