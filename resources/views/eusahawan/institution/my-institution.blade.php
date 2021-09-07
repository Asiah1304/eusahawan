
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
@endsection

@section('content')


<div class="container-fluid">
    <div class="fade-in">
        <div class="py-4">
            <div class="container">
                <div class="col-md-12">

                @if(Auth::user()->institution || !empty($institution))

                <!-- Has school registered -->
                
                    @if($institution->status->isApproved == 1)
                    <div class="border rounded bg-white mb-3" id="profile">
                        <div class="box-title border-bottom p-3">
                            <h6 class="m-0">My Institution</h6>
                            @if(Auth::user()->institution)
                            <a  class="btn btn-labeled btn-primary pull-right text-white" type="button" data-toggle="tooltip" data-placement="top" title="Certificate">Download Certificates</a> 
                            @endif
                        </div>
                        <div class="box-body p-3">
                            @if(!Auth::user()->institution)
                            <!-- If registered institution has been approved but the teacher did not registered in account setting yet. -->
                                <p class="text-center">
                                    Your registered institution has been <span class="badge bg-success text-white">approved</span> by administrator. 
                                    You can view your institution 
                                    <a  class="btn btn-labeled btn-primary " type="button" href="/mye-usahawan/view-institution/{{$institution->_id}}">here</a> 
                                    .
                                </p>
                                <p class="text-center">
                                    You dont have any institution registered yet. Please update your institution in your account setting.
                                </p>
                            @else
                            List students and teachers 
                            @endif
                            
                        </div>
                    </div>
                    
                    @else

                    <div class="border rounded bg-white mb-3" id="profile">
                        <div class="box-title border-bottom p-3">
                            <h6 class="m-0">My Institution</h6>
                        </div>
                        <div class="box-body p-3">
                            <p class="text-center">
                                Your institution 
                                @if($institution->status->isApproved == -1)
                                has been rejected. Please 
                                <a  class="btn btn-labeled btn-primary " type="button" data-toggle="tooltip" data-placement="top" title="Update" href="/mye-usahawan/update-institution/{{$institution->_id}}">Update</a> 
                                
                                your institution for further action.
                                @else
                                is currently in                             
                                <a  class="btn btn-labeled btn-warning " type="button" data-toggle="tooltip" data-placement="top" title="Review" href="/mye-usahawan/view-institution/{{$institution->_id}}">Review</a> 
                                by administrator.
                                @endif
                            </p> 
                        </div>
                    </div>


                    @endif

                
                
                @else
                <!-- Dont have school registered -->
                <div class="border rounded bg-white mb-3" id="profile">
                    <div class="box-title border-bottom p-3">
                        <h6 class="m-0">My Institution</h6>
                    </div>
                    <div class="box-body p-3">
                        <p class="text-center">
                            You dont have any institution registered yet. Please update your institution in your account setting.
                        </p>
                        <p class="text-center">
                            If your institution is not listed,  
                            <a  class="btn btn-labeled btn-primary " type="button" data-toggle="tooltip" data-placement="top" title="Approve" href="/mye-usahawan/register-institution">Register</a> 
                            here.
                        </p> 
                    </div>
                </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript" src="{{asset('/js/admire/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/bootstrapvalidator/js/bootstrapValidator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/vendor/admire/wow/js/wow.min.js')}}"></script>
<script type="text/javascript" src="{{asset('/js/admire/institution.js')}}"></script>

<script>
   
   $(document).ready(function() {
      get_region();

      $('#state').change(function(){
         get_region();
          
      }); 

      function get_region(){
         var state = $('#state').val();
            var $select = $('#region');
            var option;
            $select.empty();
            $.get( "/get-region", { state_id : state} )
               .done(function( data ) {
                  for (var index in data) {
                     $option = $("<option value='" + data[index]._id + "'>" + data[index].name + '</option>'); 
                     $select.append($option);
                  }
               });
      }

   });
</script>

@endsection