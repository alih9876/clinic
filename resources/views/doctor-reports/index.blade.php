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
                    <h3 class="card-title">@lang('Doctor Report')</h3>
                   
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


                    <form action="{{ route('doctor-reports.index') }}" method="get">
                        
                        <div class="row border">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label>@lang('Date From')</label>
                                    @if (isset($new_date_from_filter))
                                    <input type="text" name="date_from" id="date_from" class="form-control flatpickr" placeholder="@lang('Date From')" value="{{ old('date_from', $new_date_from_filter) }}">
                                    @else
                                    <input type="text" name="date_from" id="date_from" class="form-control flatpickr" placeholder="@lang('Date From')" value="{{ old('date_from', request()->date_from) }}">
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label>@lang('Date To')</label>
                                    @if (isset($new_date_to_filter))
                                    <input type="text" name="date_to" id="date_to" class="form-control flatpickr" placeholder="@lang('Date To')" value="{{ old('date_to', $new_date_to_filter) }}">
                                    @else
                                    <input type="text" name="date_to" id="date_to" class="form-control flatpickr" placeholder="@lang('Date To')" value="{{ old('date_to', request()->date_to) }}">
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
                                $converted_from =  date('d-m-Y', strtotime($new_date_from));
                                $converted_to =  date('d-m-Y', strtotime($new_date_to));
                            @endphp
                                    @if (isset($new_date_from) || isset($new_date_to))
                                        <h5 style="text-align: center">From: {{ $converted_from}}  To: {{ $converted_to}}</h5>
                                        {{-- <h5 style="text-align: center">To: {{ $converted_to}}</h5> --}}
                                    @endif
                                  
                                   
                  
                                    {{-- @if(!empty($patientAppointment->followup_date))
                                    @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                    @endif --}}
                                </div>
                            </div>

                        </div>
                        <h3 class="card-title text-center" >@lang('Doctors Report')</h3>
                        {{-- <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div> --}}
                    </div>
                   
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                {{-- <th>@lang('ID')</th> --}}
                                {{-- <th>@lang('payment')</th> --}}
                                <th>@lang('Doctor name')</th>
                                <th>@lang('Appointments')</th>
                                <th>@lang('Payments')</th>
                                <th>@lang('Paid')</th>
                                <th>@lang('Unpaid')</th>
                                <th>@lang('Doctor Share')</th>
                                <th>@lang('Share Percentage')</th>
                                {{-- <th data-orderable="false">@lang('Actions')</th> --}}
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach ($docs as $item)
                         @if($item->doctor)
                                    <tr>
                                    {{-- <td>{{ $item->suum }}</td> --}}
                                    <td>{{ $item->doctor->name }}</td>
                                    <td>{{ $item->total }}</td>
                                    <td>{{$currency->symbol. ' '}}{{ $item->sum }}</td>
                                    <td>{{$currency->symbol. ' '}}{{ $item->paid }}</td>
                                    <td>{{$currency->symbol. ' '}}{{ (($item->doctor->doctor_share /100 ) * $item->unpaid); }}</td>
                                   
                                        <td> {{$currency->symbol. ' '}}{{ (($item->doctor->doctor_share /100 ) * $item->sum); }}</td>
                                        <td>{{ $item->doctor->doctor_share }}%</td>
                                   
                                   
                                
                                    <td>
                                        <a href="{{route('paymentsview', [ $item->doctor_id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                         {{-- <a href="#" data-href="{{ route('paid-payment.destroy',$payment) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a> --}}
                                         @if ($item->unpaid == '0')
                                         {{-- <a href="#"  data-toggle="tooltip" title="DONE">DONE</a> --}}
                                        @else
                                        <a href="{{route('paymentstodoctors', [ $item->doctor_id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Mark as paid')"><i class="fa fas fa-hand-holding-usd ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                         @endif
                                       
                                    
                                    </td>
                                </tr>
                                @endif
                            @endforeach



                            @foreach ($invoices as $item)
                            @if($item->doctor)
                                       <tr>
                                        @php
                                        $summm=0;
                            
                                     
                                        if($item->invoice != null){
                                         $a=$item->invoice->invoiceItems;
                                        //  dd($a);
                                        foreach ($a as $key => $value) {
                                            if($value->procedure_id != null){
                                                $summm += $value->total;
                                            }
                                        }
                                    }
                                     
                                        @endphp
                                        {{-- <td>{{ $item->invoice->invoiceItems}}</td> --}}
                                        {{-- <td>{{ $a}}</td> --}}
                                       {{-- <td>{{$item->invoice->total_discount}}</td> --}}
                                       <td>{{ $item->doctor->name }}</td>
                                       <td>{{ $item->total }}</td>
                                       <td>{{$currency->symbol. ' '}}{{ $item->sum }}</td>
                                       <td>{{$currency->symbol. ' '}}{{ $item->paid }}</td>
                                       <td>{{$currency->symbol. ' '}}{{ (($item->doctor->doctor_share /100 ) * $item->unpaid); }}</td>
                                      
                                           <td> {{$currency->symbol. ' '}}{{ (($item->doctor->doctor_share /100 ) * ($summm - $item->invoice->total_discount)); }}</td>
                                           <td>{{ $item->doctor->doctor_share }}%</td>
                                      
                                      
                                   
                                       <td>
                                           <a href="{{route('paymentsview', [ $item->doctor_id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                            {{-- <a href="#" data-href="{{ route('paid-payment.destroy',$payment) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a> --}}
                                            @if ($item->unpaid == '0')
                                            {{-- <a href="#"  data-toggle="tooltip" title="DONE">DONE</a> --}}
                                           @else
                                           <a href="{{route('paymentstodoctors', [ $item->doctor_id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Mark as paid')"><i class="fa fas fa-hand-holding-usd ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                            @endif
                                          
                                       
                                       </td>
                                   </tr>
                                   @endif
                               @endforeach
                        </tbody>
                    </table>
                </div>
                    {{-- {{ $paidpayments->withQueryString()->links() }} --}}
                </div>
               
            </div>
        </div>
    </div>
@endsection
