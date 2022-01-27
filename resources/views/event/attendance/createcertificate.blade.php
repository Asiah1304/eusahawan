
@extends('layouts.template.base')

@section('content')

@endsection

@section('javascript')

    <script src="{{ asset('js/Chart.min.js') }}"></script>
    <script src="{{ asset('js/coreui-chartjs.bundle.js') }}"></script>
    <script src="{{ asset('js/main.js') }}" defer></script>

    <!-- <script>
      $(document).ready(function() {
        
            $.ajax({
                type: 'GET', //THIS NEEDS TO BE GET
                url: '/notice',
                success: function (data) {

                    content = '';
                    $.each(data,function (key, val) {
                      content += "<h4> "+ val.title +"</h4><p style='text-transform:capitalize'></p>";
                      content += "<p> "+ val.content +"</p>";
                      content += "<br>";
                    });
                    $("#noticeBody").html( content );
                },
                error: function() { 
                }
            });
            
      });
    </script> -->
@endsection