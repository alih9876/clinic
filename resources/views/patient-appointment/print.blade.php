<style>
@font-face {
  font-family: inherit;
  src: url(Junge-Regular.ttf);
}

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

a {
  color: #000000;
  text-decoration: none;
}
.img-container {
        text-align: center;
      }

body {
  font-family: inherit;
  position: relative;
  /* width: 21cm;   */
  height: 20.7cm; 
  margin: 0 auto; 
  color: #000000;
  background: #FFFFFF; 
  font-size: 14px; 
}

.arrow {
  margin-bottom: 4px;
}

.arrow.back {
  text-align: right;
}

.inner-arrow {
  padding-right: 10px;
  height: 30px;
  display: inline-block;
  background-color: rgb(233, 125, 49);
  text-align: center;

  line-height: 30px;
  vertical-align: middle;
}

.arrow.back .inner-arrow {
  background-color: rgb(233, 217, 49);
  padding-right: 0;
  padding-left: 10px;
}

.arrow:before,
.arrow:after {
  content:'';
  display: inline-block;
  width: 0; height: 0;
  border: 15px solid transparent;
  vertical-align: middle;
}

.arrow:before {
  border-top-color: rgb(233, 125, 49);
  border-bottom-color: rgb(233, 125, 49);
  border-right-color: rgb(233, 125, 49);
}

.arrow.back:before {
  border-top-color: transparent;
  border-bottom-color: transparent;
  border-right-color: rgb(233, 217, 49);
  border-left-color: transparent;
}

.arrow:after {
  border-left-color: rgb(233, 125, 49);
}

.arrow.back:after {
  border-left-color: rgb(233, 217, 49);
  border-top-color: rgb(233, 217, 49);
  border-bottom-color: rgb(233, 217, 49);
  border-right-color: transparent;
}

.arrow span { 
  display: inline-block;
  width: 80px; 
  margin-right: 20px;
  text-align: right; 
}

.arrow.back span { 
  margin-right: 0;
  margin-left: 20px;
  text-align: left; 
}

h1 {
  color: #5D6975;
  font-family: Junge;
  font-size: 2.4em;
  line-height: 1.4em;
  font-weight: normal;
  text-align: center;
  border-top: 1px solid #5D6975;
  border-bottom: 1px solid #5D6975;
  margin: 0 0 2em 0;
}

h1 small { 
  font-size: 0.6em;
  line-height: 1.5em;
  float: left;
} 

h1 small:last-child { 
  float: right;
} 

#project { 
  float: left; 
}

#company { 
  float: right; 
}

table {
    width: 70%;
    /* border-collapse: collapse; */
    border-spacing: 0px;
    margin: 0 auto;
    /* padding: 30px; */
    /* border: 1px solid black; */
    background: #FAF9F6;
    row-gap: 0px;
}

table thead{
  text-align: left!important;
}

table th {
  padding: 10px ;
  color: #000000;
  white-space: nowrap;        
  font-weight: normal;
     margin-left: 10px ;

}

table th .services{
   text-align: left;
   font-weight: bold;
   font-size: 1.5em;
   margin-left:10px ;
}
table th .heading{
  margin-top: 10px;
}
table .service {
  text-align: left;
}

table td {
  padding:  10px;
 
}
table .desc{
   text-align: right;
}

table td.service,
table td.desc {
  vertical-align: top;
}

table td.unit,
table td.qty,
table td.total {
  font-size: 1.2em;
}

table td.sub {
  border-top: 1px solid #000000 ;
  text-align: right;
}
table td.total, table td.grand total{
text-align: right;
}

#details {
  margin-bottom: 30px;
  margin-top: 30px;
}

footer {
 
  width: 50%;
  height: 30px;
  position: absolute;
  bottom: 0;
  border-top: 1px solid #C1CED9;
  padding: 8px 0;
  text-align: center;
}
</style>
@extends('layouts.layout')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('patient-appointments.index') }}">@lang('Patient Appointment')</a></li>
                    <li class="breadcrumb-item active">@lang('Patient Appointment Info')</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Patient Appointment Info')</h3>
                <div class="card-tools">
      
                <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>

                </div>
            </div>
            <div class="card-body">
        <div class="row">
            <div class="col-md-3"></div>
                <div class="col-md-6" id="print-area">
                    <div class="row">
                        <div class="col-md-12  text-center ">
                    <img src="{{ asset('assets/images/logo.jpg') }}" width="150px" style="text-align: center">
                </div>
            </div>
                <!-- info row -->
                <div class="row invoice-info text-center">
                    <div class="col-md-12 invoice-col text-center" style="margin-left: 10px">
                        <address>
                            {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                            @lang('Email'): {{ $company->company_email }}<br>
                            @if ($company->company_phone)
                                @lang('Phone'): {{ $company->company_phone }}
                            @endif
                        </address>
                    </div>
                </div> 
                <!-- /.row --> 
               
                <table >
                    <th ><b>Appointments Details</b></th>

                    <tbody class="" >
                        <tr style="  border-bottom: 2px dashed black">
                          <td class="service"> Patient Name</td>
                          <td class="desc">{{ $data->user->name }}</td>
                        <tr>
                            <tr style="  border-bottom: 2px dashed black">
                                <td class="service"> Doctor Name</td>
                                <td class="desc">{{ $data->doctor->name }}</td>
                               
                              <tr style="  border-bottom: 2px dashed black">
                          <td class="service">Phone </td>
                          <td class="desc">{{$data->user->phone}}</td>
                        
                        </tr>
                        <tr style="  border-bottom: 2px dashed black">
                          <td class="service">Gender</td>
                          <td class="desc">{{$data->user->gender}}</td>
                         
                        </tr >
                        <tr style="  border-bottom: 2px dashed black">
                          <td class="service">Appointment Date</td>
                          <td class="desc">{{ $data->appointment_date }}</td>
                         
                        </tr>

                        <tr style="  border-bottom: 2px dashed black">
                            <td class="service">Appointment Time</td>
                            <td class="desc">{{ $data->start_time.' - '.$data->end_time }}</td>
                           
                          </tr>
                          <tr style="  border-bottom: 2px dashed black">
                            <td class="service">Problem</td>
                            <td class="desc">{{$data->problem}}</td>
                           
                          </tr>
                          <tr style="  border-bottom: 2px dashed black">
                            <td class="service">Address</td>
                            <td class="desc">{{ $data->address}}</td>
                          </tr>
                          <tr style="  border-bottom: 3px solid black">
                            <td class="service">Appointment Id</td>
                            <td class="desc">{{ $data->id}}</td>
                           
                          </tr>
                          
                          <tr style="  border-bottom: 2px dashed black" >
                            <td class="service">Payment</td>
                            <td class="desc">{{ $data->payment}}</td>
                           
                          </tr>
                          <tr style="  border-bottom: 2px dashed black" >
                            <td class="service">Discount</td>
                            <td class="desc">00.0%</td>
                           
                          </tr>
                          <tr style="  border-bottom: 3px solid black" >
                            <td class="service">Total Due</td>
                            <td class="desc">{{ $data->payment}}</td>
                           
                          </tr>
                          <tr style="  border-bottom: 0px dashed black" >
                            <td class="service">Thanks For Appointment</td>
                            <td class="desc"></td>
                           
                          </tr>
                          {{-- <tr style="  border-bottom: 2px dotted black" >
                            <td class="service">Developed by codiro Technologies</td>
                            <td class="desc"></td>
                          </tr> --}}
                      </tbody>
                </table>
             
               
               
                
            </div>
            <div class="col-md-3"></div>
            
            </div>
        </div>
        </div>
    </div>
</div>

@endsection
