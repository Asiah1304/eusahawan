@extends('layouts.template.base')

@section('css')
    <!-- <link rel="stylesheet" type="text/css" href="/app-assets/vendors/css/forms/selects/select2.min.css"> -->
@endsection

@section('content')
<div class="container-fluid">
    <div class="fade-in">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List</h4>
            </div>
            <div class="card-body">
            <table class="table table-responsive-sm table-hover table-outline mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th class="text-center">
                              <svg class="c-icon">
                                <use xlink:href="{{asset('assets/icons/coreui/free-symbol-defs.svg#cui-people')}}"></use>
                              </svg>
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td class="text-center">
                              <div class="c-avatar"><img class="c-avatar-img" src="{{asset('assets/img/avatars/2.jpg')}}" alt="user-image"><span class="c-avatar-status bg-danger"></span></div>
                            </td>
                            <td>
                              <div>Avram Tarasios</div>
                            </td>
                            <td>
                              <div>abc@gmail.com</div>

                            </td>
                            <td>
                              Student
                            </td>
                            <td >
                              <span class="badge badge-warning">Pending</span>

                            </td>
                            <td>
                              <button class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Approve">
                                <i class="fa fa-check"></i>
                              </button>
                              <button class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="Reject">
                                <i class="fa fa-reply"></i>
                              </button>
                              <button class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="Cancel">
                                <i class="fa fa-remove"></i>
                              </button>
                            </td>
                          </tr>
                        </tbody>
                      </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script src="{{ asset('js/tooltips.js') }}"></script>
@endsection