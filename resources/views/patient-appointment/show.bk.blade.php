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
                        <p class="text-right">@lang('Appointment ID') #{{ str_pad($patientAppointment->id, 4, '0', STR_PAD_LEFT) }}<br></p>
                       
                        <h4>
                            <img src="{{ asset('assets/images/'.$data->logo) }}" width="150px">
                        </h4>
                        <!-- info row -->
                        <div class="row invoice-info text-center" style="text-align:center;">
                            <div class="col-md-12 invoice-col text-center"  style="text-align:center;">
                                <address>
                                    {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                                    @lang('Email'): {{ $company->company_email }}<br>
                                    @if ($company->company_phone)
                                    @lang('Phone'): {{ $company->company_phone }}
                                    @endif
                                </address>
                                <p>Date: {{ $patientAppointment->appointment_date }} {{ date('h:i A', strtotime( $patientAppointment->start_time)) }}</p>
                                @if(!empty($patientAppointment->followup_date))
                                @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                @endif
                            </div>
                        </div>
                        <!-- /.row -->
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="user_id">@lang('Patient')</label>
                                <p>{{ isset($patientAppointment->user) ? $patientAppointment->user->name : "" }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="doctor_id">@lang('Doctor')</label>
                                <p>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="Phone">@lang('Phone')</label>
                                <p>{{ isset($patientAppointment->user) ? $patientAppointment->user->phone : '' }}</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="doctor_id">@lang('Gender')</label>
                                <p>{{ $patientAppointment->user->gender }}</p>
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
                    <div class="row">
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

                    <div class="row" style="height: 20px; border-style:double"></div>

                    <div class="col-md-12 " style="margin-bottom: 10rem;">
                        <div class="form-group">
                            <label for="problem">@lang('Treatment')</label>                  
                        </div>
                    </div>

                    <div class="col-md-12" style="margin-bottom: 13rem;">
                        <div class="form-group">
                            <label for="problem">@lang('Remarks')</label>                  
                        </div>
                    </div>


                        <div class="row" style="border-top: 1px solid black; position: absolute; bottom: 0;">
                             <div class="col-sm-6">
                                <div class="form-group">
                                <label for="payment">@lang('Payment')</label>
                                <p  style="font-size: 25px">{{$currency->symbol}}{{ $patientAppointment->payment }}</p>
                            </div>
                            </div>
                            <div class="col-sm-6">
                               <label for="status">@lang('Status')</label>
                                <p  style="font-size: 25px">
                                    @if($patientAppointment->status == 1)
                                    <span class="badge badge-pill badge-success">@lang('Paid')</span>
                                    @else
                                    <span class="badge badge-pill badge-danger">@lang('Unpaid')</span>
                                    @endif
                                </p> 
                            </div>
                           
                            <div class="form-group">
                                
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </div>

    @endsection
