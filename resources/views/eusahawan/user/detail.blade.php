
@extends('layouts.template.base')
@section('css')
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/bootstrapvalidator/css/bootstrapValidator.min.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/css/admire/login.css')}}"/>
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
<link rel="stylesheet" type="text/css" href="{{asset('/app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('/css/filter-style.css')}}">
<link type="text/css" rel="stylesheet" href="{{asset('/vendor/admire/wow/css/animate.css')}}"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
<style type="text/css"> </style>
@endsection

@section('content')


<div class="container-fluid">
            <div class="fade-in">
               <div class="py-4">
                  <div class="container">

                   <form action="/update-profile/{{$user->get('_id')}}" method="POST" class="account_setting_validator"  id="account_setting_validator" enctype="multipart/form-data">   
                     @csrf
                     <div class="row">
                        <!-- Main Content -->
                        <aside class="col-md-2">
                           <div class="mb-3 border rounded bg-white profile-box text-center w-10">
                              <div class="p-3 d-flex align-items-center">
                                 @if($user->get('profileImg'))
                                 <img src="{{asset('storage/'. $user->get('profileImg'))}}" id='profileimg' class="img-fluid rounded-circle" width="500" height="500">
                                 @else
                                 <img src="{{ url('/assets/img/avatars/profile.png') }}" class="img-fluid rounded-circle" width="500" height="500">
                                 @endif
                              </div>                  
                              
                           </div>
                           <!-- <button class="btnprn btn">Print</button> -->
                           <!-- <a href="javascript:window.print()">Print</a> -->
                           
                           <button class="btn btn-info pull-right mt-4" onclick="Print()">Print</button>
                          

                        </aside>
                        <main class="col-md-10">
                           <div class="rounded btn-group btn-group-toggle bg-white" data-toggle="buttons">
                                 <button class="btn btn-ghost-primary" id="buttonProfile" onclick="showData(1)">
                                    Profile
                                 </button>

                                 @if(in_array($user->get('role'),['entrepreneur']))
                                 <button class="btn btn-ghost-primary" id="buttonCompany" onclick="showData(2)">
                                   Company
                                 </button>
                                 @endif
                                 <!-- @if(in_array($user->get('role'),['student','entrepreneur'])) -->
                                 <!-- <button class="btn btn-ghost-primary" id="buttonProduct" onclick="showData(3)">
                                   Product
                                 </button> -->
                                 <!-- @endif                                  -->
                                 <button class="btn btn-ghost-primary" id="buttonReport" onclick="showData(3)">
                                    Report
                                 </button>
                                 @if(in_array($user->get('role'),['student','entrepreneur']))
                                 <button class="btn btn-ghost-primary" id="buttonPenaziran" onclick="showData(4)">
                                    Penaziran
                                 </button>
                                 @endif
                               
                           </div>
                           
                           <div class="row">
                           <div class="border rounded bg-white col-sm-8" id="profile">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Update Basic Information</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="name" class="form-label font-weight-bold">
                                          Full Name
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="name" id="name" value="{{$user->get('fullName')}}" {{$user_->isApproved && $user_->registerComplete ? 'readonly' : 'required'}}>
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
                                             <input type="text" class="form-control nric" name="nric" id="nric" value="{{substr($user->get('nric'),0,6)}}-{{substr($user->get('nric'),6,2)}}-{{substr($user->get('nric'),8,4) }}"disabled>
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
                                             @if (in_array(Auth::user()->role->name, ["admin", "teacher", "entrepreneur"]) || $user_->role->name=="student")
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="name" value="{{ ucwords($user->get('role')) }}" disabled>
                                             </div>
                                             @elseif (Auth::user()->role->name == "secretariat")
                                             <select class="form-group custom-select" id="category" name="roles_id" >
                                                <option value={{ ucwords($user_->role->name) }}></option>
                                                @if(count($roles) > 1)
                                                   @foreach ($roles as $role)
                                                      <option value="{{ $role->id }}" {{($role->id == $user->get('roles_id') ? 'selected' :'' )}}>{{ ucfirst($role->name)}}</option>
                                                   @endforeach
                                       
                                                @endif
                                             </select>
                                             @endif                                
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
                                             <input type="text" class="form-control" name="dob" id="dob" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                                 <div class="row">
                                    <!-- Input -->
                                    @if (!$user_->role->name == "student")
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                             <label id="email" class="form-label font-weight-bold">
                                             Email address
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="email" class="form-control" name="email" id="email" value="{{$user->get('email')}}" {{ (Auth::user()->role->name == "secretariat" && Auth::user()->details->isChanged != 1) ? 'required' : 'readonly' }}>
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
                                             <input type="text" class="form-control" type="tel" name="phoneNumber" id="phoneNumber" value="{{$user->get('phoneNumber')}}" {{ (Auth::user()->role->name == "secretariat") ? 'required' : 'readonly' }}>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->   
                                    @endif
                                    
                                 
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
                                             <textarea rows=5 class="form-control"  name="address" value="" {{ (Auth::user()->role->name == "secretariat"|| $user_->role->name == "student") ? 'required' : 'readonly' }}>{{$user->get('address')}}</textarea>
                                          </div>
                                       </div>
                                       
                                    </div>
                                    <!-- End Input -->
                                 
                                 </div>
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="state" class="form-label font-weight-bold">
                                          State
                                          <span class="text-danger">*</span>
                                          </label>
                                          @if (Auth::user()->role->name == "secretariat"|| $user_->role->name == "student")
                                          <div class="form-group">
                                             <select class="form-control custom-select" id="state1" name="state_id" required>
                                                <option value=""></option>
                                                @foreach ($states as $state)
                                                   <option value="{{ $state->_id }}" {{($state->_id == $user->get('state_id') ? 'selected' :'' )}}>{{ ucfirst($state->name)}}</option>
                                                @endforeach
                                             </select>
                                          </div>
                                          @else
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="state" id="state1" value="{{$user->get('state_name')}}" disabled>
                                          </div>
                                          @endif
                                         
                                          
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
                                          @if (Auth::user()->role->name == "secretariat" || $user_->role->name == "student")
                                          <div class="form-group">
                                             <div class="form-group">
                                                <select class="form-control custom-select" id="region1" name="region_id" required>
                                                      <option></option>
                                                   </select>
                                             </div>
                                          </div>
                                          @else
                                          <div class="form-group">
                                          <input type="text" class="form-control" name="region" id="region1" value="{{$user->get('region_name')}}">
                                          </div>

                                          @endif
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
                                             <input type="text" class="form-control" name="postcode" id="postcode" value="{{$user->get('postcode')}}" {{ (Auth::user()->role->name == "secretariat"|| $user_->role->name == "student") ? 'required' : 'readonly' }}>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    {{-- @if (in_array($user_->role->name, ["student"])) --}}
                                    <div class="col-md-6 mb-3 mb-sm-6">
                                       <div class="form-group">
                                       <label id="uploadNRIC" class="form-label font-weight-bold">
                                          NRIC Document
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group input-group mb-3">
                                             <a href="/download/{{$nric_file->get('path')}}">{{$nric_file->get('name')}}</a>
                                          </div>
                                       </div>
                                    </div>
                                    {{-- @endif --}}
                                    <!-- End Input -->
                                 </div>
                              </div>
                           </div>

                           <div class=" rounded  col-sm-4" id="education">
                              <div class="border rounded bg-white mb-3 mt-0">

                              @if ($user_->role->name != "secretariat" || $user_->role->name != "entrepreneur")
                                 <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Education</h6>
                                 </div>
                                 <div class="box-body p-3">
                                    <div class="col">

                                       @if(in_array($user->get('role'),['student','entrepreneur']))
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Institution Name
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="institution" id="institution" value="{{$user->get('institution')}}" disabled >
                                          </div>
                                       </div>
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Grade
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="grade_id" id="grade_id" value="{{$user_->grade->name}}" disabled >
                                          </div>
                                       </div>
                                       @else
                                       @if(Auth::user()->role->name == "admin" )

                                          <div class="form-group">
                                             <label id="name" class="form-label">
                                             Institution Name
                                             </label>
                                             <div class="form-group">
                                                <select class="form-control custom-select" id="institution" name="institution_id" >
                                                         <option value=""></option>
                                                         @if(count($institutions) > 0)
                                                            @foreach ($institutions as $institution)
                                                               <option value="{{ $institution->institution->_id }}" {{($institution->institution->_id == $user->get('institution_id') ? 'selected' :'' )}}>{{ ucfirst($institution->institution->name)}}</option>
                                                            @endforeach
                                                         @endif
                                                </select>
                                             </div>
                                          
                                       @else

                                       <form> 
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Institution Name
                                          </label>
                                          @can('isTutor')
                                      
                                             <select class="form-control custom-select" id="institution" name="institution_id" >
                                             <option value=""></option>
                                             @if(count($institutions) > 0)
                                                @foreach ($institutions as $institution)
                                                   <option value="{{ $institution->institution->_id }}" {{($institution->institution->_id == $user->get('institution_id') ? 'selected' :'' )}}>{{ ucfirst($institution->institution->name)}}</option>
                                                @endforeach
                                             @endif
                                             </select>
                                             @if(!$user->get('institution_id'))
                                                <input type="text" class="form-control" value="" >
                                             @endif 
                                                                       
                                          @endcan
                                       </div> 
                                    </form>

                                       @endif
                                                                         
                                       @endif
                                    </div>
                                 </div>
                              </div>
                              @endif

                              @if(in_array($user->get('role'),['student']))
                              <div class="border rounded bg-white mb-3 mt-0">
                                 <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Supervisor</h6>
                                 </div>
                                 <div class="box-body p-3">
                                   
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Name
                                          </label>
                                          <select class="form-control" id="mentor" name="mentor_id" >
                                             @if(count($mentorcollection) > 0)
                                                @foreach ($mentorcollection as $mentors)
                                                   <option value="{{ $mentors->_id }}" {{($mentors->_id == $user->get('mentor_id') ? 'selected' :'' )}}>{{ ucfirst($mentors->details->fullName)}}</option>
                                                @endforeach
                                             @endif
                                    </select>
                                          {{-- <input type="text" class="form-control" value="{{$mentor->details->fullName}}" disabled> --}}
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              @endif
                              
                              <div class="border rounded bg-white mb-3">
                                 <div class="box-title border-bottom p-3">
                                    <h6 class="m-0">Experience</h6>
                                 </div>
                                 <div class="box-body p-3">
                                 <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Highest Education Level
                                          </label>
                                          @if (Auth::user()->role->name == "admin")
                                            <div class="form-group">
                                             <input type="text" class="form-control" name="eduLevel" id="eduLevel" value="{{$user->get('eduLevel')}}">
                                          </div>
                                          @else
                                             <div class="form-group">
                                             <!-- <input type="text" class="form-control" name="eduLevel" id="eduLevel" value="{{$user->get('eduLevel')}}" placeholder="Ex. Diploma" > -->
                                             <select class="form-control" id="eduLevel" name="eduLevel" {{ (Auth::user()->role->name == "secretariat") ? '' : 'disabled' }}>
                                                <option value=""></option>
                                                <option value="SPM" {{($user->get('eduLevel') == "SPM" ? 'selected' :'' )}}>SPM</option>
                                                <option value="Diploma" {{($user->get('eduLevel') == "Diploma" ? 'selected' :'' )}}>Diploma</option>
                                                <option value="Degree" {{($user->get('eduLevel') == "Degree" ? 'selected' :'' )}}>Degree</option>
                                                <option value="Master" {{($user->get('eduLevel') == "Master" ? 'selected' :'' )}}>Master</option>
                                                <option value="Phd" {{($user->get('eduLevel') == "Phd" ? 'selected' :'' )}}>Phd</option>
                                             </select>
                                          </div>
                                          @endif
                                         
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Occupation
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="occupation" id="occupation" value="" {{ (Auth::user()->role->name == "secretariat") ? '' : 'readonly' }}>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Position
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="position" id="position" value="{{$user->get('position')}}" {{ (Auth::user()->role->name == "secretariat") ? '' : 'readonly' }} >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Expertise
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="expertise" id="expertise" value="{{$user->get('expertise')}}" {{ (Auth::user()->role->name == "secretariat") ? '' : 'readonly' }} >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          Start Year
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="start_year" id="start_year" value="{{$user->get('start_year')}}" {{ (Auth::user()->role->name == "secretariat") ? '' : 'readonly' }} >
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col">
                                       <div class="form-group">
                                          <label id="name" class="form-label">
                                          End Year
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="end_year" id="end_year" value="{{$user->get('end_year')}}" {{ (Auth::user()->role->name == "secretariat") ? '' : 'readonly' }} >
                                          </div>
                                       </div>
                                    </div>
                                   
                                 </div>
                              </div>
                              <div class="mb-3 mt-3 text-right col-md-8 ml-3">
                                 <button class="font-weight-bold btn btn-success rounded p-3" form="account_setting_validator" type="submit" value="Submit">
                                 &nbsp;&nbsp;&nbsp;&nbsp;  Update &nbsp;&nbsp;&nbsp;&nbsp;
                                 </button>
                              </div>
                           </div>
                           </div>
                           



                           @if(in_array($user->get('role'),['student','entrepreneur']))
                           
                           <div class="border rounded bg-white col-sm-8" id="company">
                              <div class="box-title border-bottom p-3" >
                                 <h6 class="m-0">Company Profile</h6>
                                 <p class="mb-0 mt-0 small">This information will be used to contact you.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="CompanyName" class="form-label font-weight-bold">
                                          Company Name
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="CompanyName" id="CompanyName" value="{{isset($user['company']['name'])?$user['company']['name']:''}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="SSMNo" class="form-label font-weight-bold">
                                          No SSM                                          
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="SSMNo" id="SSMNo" value="{{isset($user['company']['SSMNo'])?$user['company']['SSMNo']:''}}"disabled>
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
                                             Established Date 
                                             <span class="text-danger">*</span>
                                             </label>
                                             <div class="form-group">
                                                <input type="text" class="form-control" name="name" value="{{isset($user['company']['dateEstablished'])?$user['company']['dateEstablished']:''}}" disabled>
                                             </div>
                                          </div>
                                    </div>
                                    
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
                                             <textarea rows=5 class="form-control"  name="address" value="{{isset($user['company']['address'])?$user['company']['address']:''}}" disabled></textarea>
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
                                                <input type="email" class="form-control" name="email" id="email" value="{{isset($user['company']['email'])?$user['company']['email']:''}}" disabled>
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
                                             <input type="text" class="form-control" type="tel" name="phoneNumber" id="phoneNumber" value="{{isset($user['company']['phoneNumber'])?$user['company']['phoneNumber']:''}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 
                                 </div>
                                 
                                 <div class="row">
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="state" class="form-label font-weight-bold">
                                          State
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                          <input type="text" class="form-control" name="state" id="state" value="{{$user->get('state_company')}}" disabled >
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="region" class="form-label font-weight-bold">
                                          Region
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                          <input type="text" class="form-control" name="region" id="region" value="{{$user->get('region_company')}}" disabled >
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
                                             <input type="text" class="form-control" name="postcode" id="postcode" value="{{isset($user['company']['postcode'])?$user['company']['postcode']:''}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                    <!-- Input -->
                                    <div class="col-sm-6 mb-2">
                                       <div class="form-group">
                                          <label id="service_sector" class="form-label font-weight-bold">
                                          Service Sector
                                          <span class="text-danger">*</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" name="service_sector" id="postcode" value="{{$user->get('sector_name')}}" disabled>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- End Input -->
                                 </div>
                              </div>
                           </div>
                       

                           @endif
                           <div class="border rounded bg-white" id="report">
                              <div class="box-title border-bottom p-3">
                                 <h6 class="m-0">Reports</h6>
                                 <p class="mb-0 mt-0 small">List of {{$user->get('role')}} activity reports.
                                 </p>
                              </div>
                              <div class="box-body p-3">
                                 <div class="row">
                                       <div class="col s12" style="overflow: auto">
                                          @if(in_array($user->get('role'),['student','entrepreneur']))
                                          <table id="table" class="table table-striped table-bordered dataTable no-footer" style="width:100%;"></table>
                                          @else
                                          <table id="table-penaziran" class="table table-striped table-bordered dataTable no-footer" style="width:100%;"></table>
                                          @endif
                                       </div>  
                                 </div>
                              </div>
                           </div>
                           
                           @if(in_array($user->get('role'),['student','entrepreneur', 'secretariat']))
                           <div class="border rounded bg-white" id="penaziran">
                           <div class="box-title border-bottom p-3">
                              <h6 class="m-0">Penaziran Reports</h6>
                              <p class="mb-0 mt-0 small">List of {{$user->get('role')}} penaziran reports.
                              </p>
                           </div>
                           <div class="box-body p-3">
                           <div class="row">
                                 <div class="col s12" style="overflow: auto">
                                    <table id="table-ditazir" class="table table-striped table-bordered dataTable no-footer" style="width:100%;"></table>
                                 </div>  
                              </div>
                           </div>
                           </div>
                           @endif
                        </main>
                     </div>

                  </form>
              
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
<script src="{{asset('/app-assets/vendors/js/tables/datatable/datatables.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>



<script>
   function showData($selected) {
      if($selected == 1){
         $("#profile").show();
         $("#education").show();
         $("#company").hide();
         // $("#product").hide();
         $("#report").hide();
         $("#penaziran").hide();
         $("#buttonProfile").addClass("active");
         $("#buttonCompany").removeClass("active");
         // $("#buttonProduct").removeClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").removeClass("active");

      }
      else if($selected == 2){
         $("#profile").hide();
         $("#education").hide();
         $("#company").show();
         // $("#product").hide();
         $("#report").hide();
         $("#penaziran").hide();
         $("#buttonProfile").removeClass("active");
         $("#buttonCompany").addClass("active");
         // $("#buttonProduct").removeClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").removeClass("active");
      }
      else if($selected == 3){
         $("#profile").hide();
         $("#education").hide();
         $("#company").hide();
         // $("#product").show();
         $("#report").show();
         $("#penaziran").hide();
         $("#buttonProfile").removeClass("active");
         $("#buttonCompany").removeClass("active");
         // $("#buttonProduct").addClass("active");
         $("#buttonReport").addClass("active");
         $("#buttonPenaziran").removeClass("active");
      }
      else{
         $("#profile").hide();
         $("#education").hide();
         $("#company").hide();
         // $("#product").hide();
         $("#report").hide();
         $("#penaziran").show();
         $("#buttonProfile").removeClass("active");
         $("#buttonCompany").removeClass("active");
         // $("#buttonProduct").removeClass("active");
         $("#buttonReport").removeClass("active");
         $("#buttonPenaziran").addClass("active");
      }
   }

   function Print() {
      $("#profile").show();
      $("#education").show();
      $("#company").show();
      $("#report").show();
      $("#penaziran").show();
      window.print(); 
      showData(1);
   }

   $(document).ready(function() {      
      showData(1);

      get_region();

$('#state1').change(function(){
   get_region();
}); 

function get_region(){
   var state = $('#state1').val();
      var $select = $('#region1');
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

var dp= $("#start_year").datepicker({
   format: "yyyy",
   viewMode: "years", 
   minViewMode: "years",
   autoclose:true
}); 

var dp= $("#end_year").datepicker({
   format: "yyyy",
   viewMode: "years", 
   minViewMode: "years",
   autoclose:true
}); 
   });

   

   $(function () {
       var table = $('#table').DataTable({
       processing: true,
       serverSide: true,
       ajax: "{{ route('list.document.download',['private','report_user', $user->get('_id') ? $user->get('_id') : 'None' ]) }}",
       columns: [
           {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
           {data: 'name', name: 'DocumentName', title: "Name"},
           {data: 'desc', name: 'desc', title: "Description"},
           {data: 'created_at.display', name: 'created_at', title: "Created On"},
           {data: 'action', name: 'action', title: "Action"}
       ]
           });

      var table1 = $('#table-penaziran').DataTable({
       processing: true,
       serverSide: true,
       ajax: "{{ route('myeusahawan.penaziran.report.list',[$user->get('_id') ? $user->get('_id') : 'None']) }}",
       columns: [
           {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
           {data: 'event_name', name: 'event_name', title: "Event Name"},
           {data: 'attandance_name', name: 'attandance_name', title: "Auditee Name"},
           {data: 'attandance_nric', name: 'attandance_nric', title: "Auditee NRIC"},
           {data: 'attandance_role', name: 'attandance_role', title: "Auditee Role"},
           {data: 'action', name: 'action', title: "Action"}
       ]
      });

      var table2 = $('#table-ditazir').DataTable({
       processing: true,
       serverSide: true,
       ajax: "{{ route('myeusahawan.ditazir.report.list',[$user->get('_id') ? $user->get('_id') : 'None']) }}",
       columns: [
           {data: 'DT_RowIndex', name: 'DT_RowIndex', title: "#", searchable: false, orderable: false},
           {data: 'event_name', name: 'event_name', title: "Event Name"},
           {data: 'auditor_name', name: 'auditor_name', title: "Auditor Name"},
           {data: 'auditor_nric', name: 'auditor_nric', title: "Auditor NRIC"},
           {data: 'auditor_role', name: 'auditor_role', title: "Auditor Role"},
           {data: 'action', name: 'action', title: "Action"}
       ]
      });
}); 
</script>

@endsection