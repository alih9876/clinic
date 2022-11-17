@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">@lang('Report')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Appointment List')</h3>
                   
                    <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div>
                    {{-- <div class="card-tools pl-2">
                        <button class="btn btn-default" data-toggle="collapse" href="#filter"><i class="fas fa-filter"></i> @lang('Filter')</button>
                    </div> --}}
                </div>
               

                <div class="card-body">
                    {{-- <div id="filter" class="collapse @if(request()->isFilterActive) show @endif">
                        <div class="card-body border">
                            <form action="" method="get" role="form" autocomplete="off">
                                <input type="hidden" name="isFilterActive" value="true">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>@lang('Account Name')</label>
                                            <select class="form-control select2" name="account_name" id="account_name">
                                                <option value="">--@lang('Select')--</option>
                                                @foreach ($accountHeaders as $accountHeader)
                                                    <option value="{{ $accountHeader->name }}" @if(request()->account_name == $accountHeader->name) selected @endif>{{ $accountHeader->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>@lang('Receiver Name')</label>
                                            <input type="text" id="receiver_name" name="receiver_name" value="{{ request()->receiver_name }}" class="form-control" placeholder="@lang('Receiver Name')">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>@lang('Payment Date')</label>
                                            <input type="text" id="payment_date" name="payment_date" value="{{ request()->payment_date }}" class="form-control flatpickr" placeholder="@lang('Payment Date')">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <button type="submit" class="btn btn-info">@lang('Submit')</button>
                                        @if(request()->isFilterActive)
                                            <a href="{{ route('payments.index') }}" class="btn btn-secondary">@lang('Clear')</a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> --}}


                    <form action="{{ route('appointment-list.index') }}" method="get">
                        
                        <div class="row border">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label>@lang('Date')</label>
                                    @if (isset($date_filter))
                                    <input type="text" name="date" id="date" class="form-control flatpickr" placeholder="@lang('Date')" value="{{ old('date', $date_filter) }}">
                                    @else
                                    <input type="text" name="date" id="date" class="form-control flatpickr" placeholder="@lang('Date')" value="{{ old('date', request()->date) }}">
                                    @endif
                                </div>
                            </div>
                    
                            <div class="col-sm-2">
                                <label>@lang('Doctor')</label>
                                <select name="doctor_id" class="form-control select2" id="doctor_id" >
                                    <option value="">--@lang('Select')--</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"<?php
                                            if ($doctor->id == $doctor_id) {
                                                echo "selected";
                                            }
                                            ?> >{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary form-control">@lang('Submit')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <br>
                    <div id="print-area">
                    <div class="card-header ">
                        <div class="text-center" style="text-align:center;">
                            <h4>
                                <img src="{{ asset('assets/images/'.$data->logo) }}" width="100px">
                            </h4>

                            <div class="row invoice-info text-center" style="width: 100%;text-align:center;">
                                <div class="col-md-12 invoice-col text-center"  style="width: 100%;text-align:center;">
                                    <address style="text-align: center;">
                                        {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                                        @lang('Email'): {{ $company->company_email }}<br>
                                        @if ($company->company_phone)
                                        @lang('Phone'): {{ $company->company_phone }}
                                        @endif
                                    </address>
                                    @if (isset($doctor_name))
                                    <h5 style="text-align: center">Doctor: {{ $doctor_name}}</h5>
                                @endif

                                @php
                                    $converted =  date('d-m-Y', strtotime($date));
                                @endphp
                                    @if (isset($date))
                                        <h5 style="text-align: center">Date: {{ $converted}}</h5>
                                    @endif
                                  
                                   
                                    {{-- @if(!empty($patientAppointment->followup_date))
                                    @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                    @endif --}}
                                </div>
                            </div>

                        </div>
                        <h3 class="card-title text-center" >@lang('Appointment List')</h3>
                        {{-- <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div> --}}
                    </div>
                   
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                {{-- <th>@lang('ID')</th> --}}
                                {{-- <th>@lang('payment')</th> --}}
                                <th>@lang('Sr No.')</th>
                                <th>@lang('Doctor')</th>
                                <th>@lang('Patient')</th>
                                <th>@lang('Appointment Time')</th>
                                {{-- <th data-orderable="false">@lang('Actions')</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i=0;
                            @endphp
                            @if (isset($patientAppointments))
                            @foreach ($patientAppointments as $patientAppointment)
                            @if(isset($patientAppointment->patient))
                            
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</td>
                                    
                                    <td>{{ isset($patientAppointment->patient) ? $patientAppointment->patient->name : ''}}</td>
                                    
                                  
                                    @php
                                        $converted_start_time = date('h:i A', strtotime( $patientAppointment->start_time));
                                    
                                    @endphp
                                    <td>{{ $converted_start_time}}</td>
                                   
                                </tr>
                                @endif
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                    {{-- {{ $paidpayments->withQueryString()->links() }} --}}
                </div>
               
            </div>
        </div>
    </div>
@endsection
