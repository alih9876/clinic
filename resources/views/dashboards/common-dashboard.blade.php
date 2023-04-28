{{-- @extends('layouts.layout') --}}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-url" content="{{ url('/') }}">
    <title>
        {{ $ApplicationSetting->item_short_name }}
        @if (isset($title) && !empty($title))
            {{ " | ".$title }} 
        @endif
    </title>
    @include('thirdparty.css_back')
    @yield('one_page_css')
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom/layout.js') }}"></script>
    @stack('header')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.js"></script>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    @include('layouts.header')
    @include('layouts.sidebar')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid">

@section('one_page_css')
    {{-- <link rel="stylesheet" href="{{ asset('assets/plugins/fullcalendar/main.css') }}"> --}}
@endsection
@section('one_page_js')
    {{-- <script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/fullcalendar/main.js') }}"></script> --}}




    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.js"></script>

@endsection
{{-- @section('content') --}}


    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h2>@lang('Dashboard')</h2>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">@lang('Dashboard')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-body p-0">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/custom/dashboard/view/common.js') }}"></script>
{{-- @endsection --}}


</div>
</div>
</div>
@include('layouts.footer')
</div>
@include('thirdparty.js_back')
@yield('one_page_js')
@include('thirdparty.js_back_footer')
@stack('footer')

<script>



$(document).ready(function () {

var event = @json($data);
   
var calendar = $('#calendar').fullCalendar({
    
    editable:true,
    header:{
        left:'prev,next today',
        center:'title',
        right:'month,agendaWeek,agendaDay'
    },
    displayEventEnd: {
            month: true,
            basicWeek: true,
            "default": true
        },

    navLinks: true, // can click day/week names to navigate views
editable: true,
eventLimit: true,
    events: event,

    dayClick: function(date, allDay, jsEvent, view) {
          var eventsCount = 0;
         var date = date.format('YYYY-MM-DD');
          $('#calendar').fullCalendar('clientEvents', function(event) {
            var start = moment(event.start).format("YYYY-MM-DD");
            var end = moment(event.end).format("YYYY-MM-DD");
            if(date == start)
            {
              eventsCount++;
            }
          });

          alert("Total Appointment= "+eventsCount);
},
eventClick: function(event){
var id = event.id;



var url= "{{route('showevent', '') }}" +'/'+ id;
// method: "GET",

window.location.href=url;



}

});

})



</script>
</body>
</html>
