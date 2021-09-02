
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>

    <!--Global styles -->
    <!-- <link type="text/css" rel="stylesheet" href="{{asset('/css/admire/components.css')}}" />
    <link type="text/css" rel="stylesheet" href="{{asset('/css/admire/custom.css')}}" /> -->
    <!--End of Global styles -->
    <!--Plugin styles-->
    <!-- <link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
    <link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/> -->
    <!--End of Plugin styles-->
    <!-- <link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/> -->



@endsection

@section('content')


<div class="container-fluid">
            <div class="fade-in">
               <div class="py-4">
                  <div class="container">
                     <div class="row">
                        <!-- Main Content -->
                        <aside class="col-md-3">
                           <div class="mb-3 border rounded bg-white profile-box text-center w-10">
                              <div class="p-3 d-flex align-items-center">
                                 <img src="{{ url('/assets/img/avatars/profile.png') }}" class="img-fluid rounded-circle" width="300" height="300">
                              </div>
                           </div>
                           <div class="form-group">
                              <div class="form-file">
                                    <input type="file" class="form-file-input" id="profilefile01">
                                    <label class="form-file-label" for="profilefile01" aria-describedby="inputGroupFileAddon02">
                              </div>
                           </div>                      
                        </aside>

                        <main class="col-md-8">
                        <form action="/test/{{$user->get('_id')}}" method="POST" class="account_setting_validator"  id="account_setting_validator" enctype="multipart/form-data">

                           <div class="border rounded bg-white mb-3">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Update Basic Information</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                       @csrf
                                       <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                             <label id="name" class="form-label font-weight-bold">
                                             Full Name
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="fullName" id="fullName" value="{{$user->get('fullName')}}" placeholder="Full Name">
                                                <small class="form-text text-muted">Full Name same in the IC</small>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                                <label id="nric" class="form-label font-weight-bold">
                                                NRIC
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control nric" name="nric" id="nric" value="{{substr($user->get('nric'),0,6)}}-{{substr($user->get('nric'),6,2)}}-{{substr($user->get('nric'),8,4) }}" aria-label="Enter your nric" disabled>
                                                </div>
                                             </div>
                              
                                          </div>
                                          
                                       <!-- End Input -->
                                       </div>
                                    
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-md-6 mb-3 mb-sm-6">
                                             <div class="form-group">
                                                <label id="nameLabel" class="form-label font-weight-bold">
                                                Category
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control" name="name" value="{{ucwords($user->get('role'))}}" disabled data-error-class="u-has-error" data-success-class="u-has-success">
                                                </div>
                                             </div>
                                       </div>
                                       <!-- End Input -->
                                       
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                                <label id="bod" class="form-label font-weight-bold">
                                                Date of Birth
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="text" class="form-control" name="dateofbirth" id="dob" value="{{$user->get('birthofdate')}}" readonly >
                                                </div>
                                             </div>
                              
                                          </div>
                                          
                                       <!-- End Input -->
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                                <label id="email" class="form-label font-weight-bold">
                                                Email address
                                                <span class="text-danger">*</span>
                                                </label>
                                                <div class="form-group">
                                                   <input type="email" class="form-control" name="email" id="email" value="{{$user->get('email')}}" placeholder="Email">
                                                </div>
                                             </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                             <label id="phoneNumber" class="form-label font-weight-bold">
                                             Phone Number
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" type="tel" name="phoneNumber" id="phoneNumber" value="{{$user->get('phoneNumber')}}" >
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-12 mb-2">
                                          <div class="form-group">
                                             <label id="address" class="form-label font-weight-bold">
                                             Address
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <textarea class="form-control" rows=5  name="address" value="{{$user->get('address')}}" required data-error-class="u-has-error" data-success-class="u-has-success">{{$user->get('address')}}</textarea>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                             <label id="lblstate" class="form-label font-weight-bold">
                                             State
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <select class="form-control custom-select" id="state" name="state_id" required>
                                                   <option value=""></option>
                                                   @foreach ($states as $state)
                                                      <option value="{{ $state->_id }}" {{($state->_id == $user->get('state_id') ? 'selected' :'' )}}>{{ ucfirst($state->name)}}</option>
                                                   @endforeach
                                                   </select>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                             <label id="lblregion" class="form-label font-weight-bold">
                                             Region
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <select class="form-control custom-select" id="region" name="region_id" required>
                                                      <option></option>
                                                   </select>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                    </div>
                                    <div class="row">
                                       <!-- Input -->
                                       <div class="col-sm-6 mb-2">
                                          <div class="form-group">
                                             <label id="postcode" class="form-label font-weight-bold">
                                             Postcode
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="postcode" id="postcode" value="{{$user->get('postcode')}}" >
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                       <!-- Input -->
                                       <div class="col-md-6 mb-3 mb-sm-6">
                                          <div class="form-group">
                                          <label id="uploadNRIC" class="form-label font-weight-bold">
                                             Upload NRIC
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group input-group mb-3">
                                                <div class="form-file">
                                                   <input type="file" class="form-control-file" id="uploadNRIC" name="uploadNRIC">
                                                   <label class="form-file-label">
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- End Input -->
                                    
                                    </div>
                                 
                              </div>

                           </div>
                           <div class="mb-3 text-right">
                              <button class="font-weight-bold btn btn-success rounded p-3" form="account_setting_validator" type="submit" value="Submit">
                              &nbsp;&nbsp;&nbsp;&nbsp;  Submit &nbsp;&nbsp;&nbsp;&nbsp;

                              </button>
                           </div>
                           </form>

                        </main>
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
<script type="text/javascript" src="{{asset('/js/admire/account-setting.js')}}"></script>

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
                     if(data[index]._id == '{{$user->get("region_id")}}')
                     $('option[value='+data[index]._id+']').attr('selected','selected');
                  }
               });
      }

   });
</script>
@endsection