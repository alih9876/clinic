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
                <div id="print-area" style="position: relative;" class="card-body">
                    <div class="text-center" style="text-align:center;">
                        <p class="text-right">@lang('Appointment ID') #{{ str_pad($patientAppointment->id, 4, '0', STR_PAD_LEFT) }}_{{ \Carbon\Carbon::createFromFormat('H:i:s', $patientAppointment->start_time)->format('h:i A') }}-{{ \Carbon\Carbon::createFromFormat('H:i:s', $patientAppointment->end_time)->format('h:i A') }}<br></p>
                        @if($patientAppointment->user->mr_no !=null)
                        <p class="text-right">@lang('MR#') {{isset($patientAppointment->user) ? $patientAppointment->user->mr_no : ''}}<br></p>
                        @endif
                        <h4>
                            <img src="{{ asset('assets/images/'.$data->logo) }}" width="150px">
                        </h4>
                        <!-- info row -->
                        <div class="row invoice-info text-center" style="width: 100%;text-align:center;">
                            <div class="col-md-12 invoice-col text-center"  style="width: 100%;text-align:center;">
                                <address style="text-align: center;">
                                    {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                                    @lang('Email'): {{ $company->company_email }}<br>
                                    @if ($company->company_phone)
                                    @lang('Phone'): {{ $company->company_phone }}
                                    @endif
                                </address>
                                <p style="text-align: center;">Date: {{ $patientAppointment->appointment_date }} {{ date('h:i A', strtotime( $patientAppointment->start_time)) }}</p>
                                @if(!empty($patientAppointment->followup_date))
                                @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                @endif
                            </div>
                        </div>
                        <!-- /.row -->
                    </div>
                    <style type="text/css">
                        .wd-33{
                            width: 33.33%;
                        }
                    </style>
                    <div style="display: inline-flex; width: 100%;">
                        <div class="wd-33"><div class="form-group">
                                <label for="user_id">@lang('Patient')</label>
                                <p>{{ isset($patientAppointment->user) ? $patientAppointment->user->name : "" }}</p>
                            </div> </div>
                        <div class="wd-33"> <div class="form-group">
                                <label for="doctor_id">@lang('Doctor')</label>
                                <p>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</p>
                            </div>
                        </div>
                        <div class="wd-33"> <div class="form-group">
                                <label for="Phone">@lang('Phone')</label>
                                <p>{{ isset($patientAppointment->user) ? $patientAppointment->user->phone : '' }}</p>
                            </div> </div>
                        <div class="wd-33"> 
                            <div class="form-group">
                                <label for="doctor_id">@lang('Gender')</label>
                                <p>{{ $patientAppointment->user->gender }}</p>
                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            
                        </div>
                        <div class="col-md-3">
                            
                        </div>
                        <div class="col-md-3">
                            
                        </div>
                        <div class="col-md-3">
                            
                        </div>
                    </div>


                    <div class="row">


                        @if(!empty($patientAppointment->user->address))
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="problem">@lang('Address')</label>
                                <p>{{ $patientAppointment->user->address }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-4">
                            
                        </div>
                    </div>
                    <div class="row" style="border-bottom: 1px solid;">
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">@lang('Email')</label>
                                <p>{{ $patientAppointment->user->email }}</p>
                            </div>
                        </div>  --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="problem">@lang('Problem')</label>
                                <p>{{ $patientAppointment->problem }}</p>
                            </div>
                        </div>


                    </div>

                    <div class="col-md-12 " style="margin-bottom: 50rem;">
                        <div class="form-group">
                            <label for="problem" style="font-size: 16px">@lang('Treatment')</label>                  
                        </div>
                    </div>

                    <div class="col-md-12" style=" bottom: 150px; border:1px solid; height: 150px; width: 95%">
                        <div class="form-group">
                            <label for="problem" style="font-size: 16px">@lang('Remarks')</label>                  
                        </div>
                    </div>

                   

                        <div class="row" style="border-top: 1px solid black; bottom: 0;top:150px">
                             <div class="col-sm-12">
                                <div class="form-group">
                                <label for="payment">@lang('Payment')</label>
                                {{-- <p style="font-size: 20px">
                                    @if($patientAppointment->status == 1)
                                    <span class="badge badge-pill badge-success">@lang('Paid')</span>
                                    @else
                                    <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                                    @endif
                                </p>  --}}
                                {{-- <p style="font-size: 20px">{{$currency->symbol}}{{ $patientAppointment->payment }}</p> --}}
                                <span style="font-size:18px;" class="badge badge-pill">{{$currency->symbol}}{{ $patientAppointment->total_minus_gst }}</span>
                            </div>
                            </div>
                        </div>

                        <div class="row" style="bottom: 0;">
                            <div class="col-sm-12">
                               <div class="form-group">
                               <label for="payment">@lang('Payment Mode')</label>
                               {{-- <p style="font-size: 20px">
                                   @if($patientAppointment->status == 1)
                                   <span class="badge badge-pill badge-success">@lang('Paid')</span>
                                   @else
                                   <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                                   @endif
                               </p>  --}}
                               {{-- <p style="font-size: 20px">{{$currency->symbol}}{{ $patientAppointment->payment }}</p> --}}
                               <span style="font-size:18px;" class="badge badge-pill">{{ $patientAppointment->payment_mode }}</span>
                           </div>
                           </div>
                       </div>

                        <div class="row" style="bottom: 0;">
                            <div class="col-sm-12">
                               <div class="form-group">
                               <label for="payment">@lang('GST')({{ $patientAppointment->gst_tax }}%)</label>
                               {{-- <p style="font-size: 20px">
                                   @if($patientAppointment->status == 1)
                                   <span class="badge badge-pill badge-success">@lang('Paid')</span>
                                   @else
                                   <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                                   @endif
                               </p>  --}}
                               {{-- <p style="font-size: 20px">{{$currency->symbol}}{{ $patientAppointment->payment }}</p> --}}
                               <span style="font-size:18px;" class="badge badge-pill">{{$currency->symbol}}{{ $patientAppointment->gst_price }}</span>
                           </div>
                           </div>
                       </div>


                       @if ($patientAppointment->payment_mode == "Card")
                       <div class="row" style="bottom: 0;">
                        <div class="col-sm-12">
                           <div class="form-group">
                           <label for="payment">@lang('Card')({{ $patientAppointment->card_tax }}%)</label>
                           {{-- <p style="font-size: 20px">
                               @if($patientAppointment->status == 1)
                               <span class="badge badge-pill badge-success">@lang('Paid')</span>
                               @else
                               <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                               @endif
                           </p>  --}}
                           {{-- <p style="font-size: 20px">{{$currency->symbol}}{{ $patientAppointment->payment }}</p> --}}
                           <span style="font-size:18px;" class="badge badge-pill">{{ $patientAppointment->card_tax_payment }}</span>
                       </div>
                       </div>
                   </div>
                   @endif


                   @if ($patientAppointment->payment_mode == "Card")
                   <div class="row" style="bottom: 0">
                    <div class="col-sm-12">
                       <div class="form-group">
                        <label for="payment">@lang('Total')</label>
                        @if($patientAppointment->status == 1)
                        <span class="badge badge-pill badge-success">@lang('Paid')</span>
                        @else
                        <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                        @endif
                   
                       <span style="font-size:18px;" class="badge badge-pill">{{$currency->symbol}}{{ $patientAppointment->total_plus_card }}</span>
                   </div>
                   </div>
               </div>
                   @else
                   <div class="row" style="bottom: 0">
                    <div class="col-sm-12">
                       <div class="form-group">
                        <label for="payment">@lang('Total')</label>
                        @if($patientAppointment->status == 1)
                        <span class="badge badge-pill badge-success">@lang('Paid')</span>
                        @else
                        <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                        @endif
                   
                       <span style="font-size:18px;" class="badge badge-pill">{{$currency->symbol}}{{ $patientAppointment->payment }}</span>
                   </div>
                   </div>
               </div>
                   @endif
                    


                </div>
            </div>
        </div>
    </div>

    @endsection





{{-- @extends('layouts.layout')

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
                <div id="print-area"  class="card-body">
                    <div class="text-center" style="text-align:center;">
                        <p class="text-right">@lang('Appointment ID') #{{ str_pad($patientAppointment->id, 4, '0', STR_PAD_LEFT) }}<br></p>
                        <h4>
                            <img src="{{ asset('assets/images/'.$data->logo) }}" width="150px">
                        </h4>
                        <!-- info row -->
                        <div class="row invoice-info text-center" style="width: 100%;text-align:center;">
                            <div class="col-md-12 invoice-col text-center"  style="width: 100%;text-align:center;">
                                <address style="text-align: center;">
                                    {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                                    @lang('Email'): {{ $company->company_email }}<br>
                                    @if ($company->company_phone)
                                    @lang('Phone'): {{ $company->company_phone }}
                                    @endif
                                </address>
                                <p style="text-align: center;">Date: {{ $patientAppointment->appointment_date }} {{ date('h:i A', strtotime( $patientAppointment->start_time)) }}</p>
                                @if(!empty($patientAppointment->followup_date))
                                @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                @endif
                            </div>
                        </div>
                        <!-- /.row -->
                    </div>
                  
                    


        
                    

                
            
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="user_id">@lang('Patient')</label>
                            <p>{{ isset($patientAppointment->patient) ? $patientAppointment->patient->name : ''}}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="doctor_id">@lang('Doctor')</label>
                            <p>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="Phone">@lang('Phone')</label>
                            <p>{{ $patientAppointment->user->phone }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="doctor_id">@lang('Gender')</label>
                            <p>{{ $patientAppointment->user->gender }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="appointment_date">@lang('Appointment Date')</label>
                            <p>{{ $patientAppointment->appointment_date }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="appointment_slot">@lang('Appointment Time')</label>
                            <p>{{ date('g:i A', strtotime( $patientAppointment->start_time)) }}</p>
                        </div>
                    </div>
                </div>
               
                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">@lang('Status')</label>
                            <p>
                                @if($patientAppointment->status == 1)
                                    <span class="badge badge-pill badge-success">@lang('Paid')</span>
                                @else
                                    <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                                @endif
                            </p>
                        </div>
                    </div>
                 
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="problem">@lang('Address')</label>
                            <p>{{ $patientAppointment->user->address }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="payment">@lang('Payment')</label>
                            <p>{{$currency->symbol}}{{ $patientAppointment->payment }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @if(!empty($patientAppointment->user->address))
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="problem">@lang('Address')</label>
                            <p>{{ $patientAppointment->user->address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="row">
                   
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="problem">@lang('Problem')</label>
                            <p>{{ $patientAppointment->problem }}</p>
                        </div>
                    </div>
               
                  
                </div>

                <div class="row" style="height: 20px; border-style:double"></div>
            
        </div>
        </div>
    </div>
    </div>
    @endsection --}}
