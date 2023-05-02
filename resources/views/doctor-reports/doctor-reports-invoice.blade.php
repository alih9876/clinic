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
                        <li class="breadcrumb-item active">@lang('Payments')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Doctor Payment')</h3>
                   
                    <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div>
                    {{-- <div class="card-tools pl-2">
                        <button class="btn btn-default" data-toggle="collapse" href="#filter"><i class="fas fa-filter"></i> @lang('Filter')</button>
                    </div> --}}
                </div>
               

                <div class="card-body">
                  


                   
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
                                    @php
                                        $converted_from =  date('d-m-Y', strtotime($date_from));
                                        $converted_to =  date('d-m-Y', strtotime($date_to));
                                    @endphp
                                     <h4 style="text-align: center">Procedure Wise Doctor Report</h4>
                                    @if (isset($date_from) || isset($date_to))
                                    <h5 style="text-align: center">From: {{ $converted_from}}  To: {{ $converted_to}}</h5>
                                    {{-- <h5 style="text-align: center">To: {{ $converted_to}}</h5> --}}
                                @endif
                                    {{-- @if(!empty($patientAppointment->followup_date))
                                    @lang('Followup Date'): {{ !empty($patientAppointment->followup_date) ?  date("d-m-Y", strtotime($patientAppointment->followup_date)) : '' }}
                                    @endif --}}
                                </div>
                            </div>
                        </div>
                        
                    </div>
                   
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                {{-- <th>@lang('ID')</th> --}}
                                {{-- <th>@lang('payment')</th> --}}
                                <th>@lang('Doctor name')</th>
                                <th>@lang('Procedure')</th>
                                <th>@lang('Payments')</th>
                                <th>@lang('GST')</th>
                                <th>@lang('Total')</th>
                                {{-- <th>@lang('paid')</th> --}}
                                {{-- <th>@lang('Paid')</th> --}}
                                {{-- <th>@lang('Unpaid')</th> --}}
                                <th>@lang('Doctor Share')</th>
                                <th>@lang('Share Percentage')</th>
                                {{-- <th>@lang('Status')</th> --}}
                                {{-- <th data-orderable="false">@lang('Actions')</th> --}}
                                {{-- <th>@lang('Actions')</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $total_payment=0;
                            $total_gst_price=0;
                            $total_gst=0;
                            $total_doctor_share=0;
                        @endphp
                         @foreach ($invoices as $item)
                            @if(isset($item->invoice->invoiceItems))
                            @foreach ($item->invoice->invoiceItems as $val2)
                         
                             @if ($val2->invoice_type == "Procedures")
                                    <tr>
                                     
                                     @php
                                   
                                        $som=0;
                                        
                                        // $name= $item->doctor_id;
                                        $invoice_items= $item->invoice->invoiceItems;
                                     
                                //    dd( $val2)
                                        //  $a=$item->invoice->invoiceItems;
                                       
                                        foreach ($invoice_items as $val) {
                                            // dd($val->procedure_id);
                                            if($val->invoice_type == "Procedures"){
                                                $doctor_share =  $val->doctor_share;
                                                // $som += ($doctor_share /100 ) * $val->total;
                                                $som += ($doctor_share /100 ) * $val->total_minus_gst;
                                            }
                                        }
                                        // foreach ($item as $val) {
                                        //     if($val->doctor_id == $name){
                                        //         $doctor_share =  $value->procedure->doctor_share;
                                        //         $som += ($val->doc_share->doctor_share /100 ) * $val->sum;
                                        //     }
                                        // }
                                       
                                        // $doctor_share_from_procedure =  $value->procedure->doctor_share;
                                      
                                      @endphp

                                    <td>{{ $item->doctor->name }}</td>
                                    {{-- <td>{{ $item->invoice->invoiceItems->doctor_share }}</td> --}}
                                    <td>{{ $val2->procedure->name }}</td>
                                    @php
                                        $total_payment = $total_payment + $val2->total;
                                        $total_gst_price = $total_gst_price +$val2->gst_price;
                                        $total_gst = $total_gst + $val2->total_minus_gst;
                                        // $total_doctor_share += $val2->doctor_share /100 * $val2->total;
                                        $total_doctor_share += $val2->doctor_share /100 * $val2->total_minus_gst;
                                    @endphp
                                     <td>{{ isset($val2->total_minus_gst) ? $val2->total_minus_gst:0 }}</td>
                                     <td>{{ isset($val2->gst_price) ? $val2->gst_price:0 }}({{$val2->gst_tax}}%)</td>
                                    <td>{{ $val2->total }}</td>
                                    {{-- @if ($item->status == '1') --}}
                                    {{-- <td>{{ $item->paid }}</td> --}}
                                    {{-- @endif --}}
                                    {{-- <td>{{ $item->unpaid }}</td> --}}
                                    {{-- <td>{{ $val2->doctor_share /100 * $val2->total; }}</td> --}}
                                    <td>{{ $val2->doctor_share /100 * $val2->total_minus_gst; }}</td>
                                    @php 
                                        if($val2->doctor_share){
                                        $doc_share = $val2->doctor_share;
                                        }
                                        else{
                                        $doc_share = 0;  
                                        }
                                    @endphp
                                    <td>{{ $doc_share }}%</td>
                                    {{-- @if ($item->status == '1')
                                    <td>{{"PAID"}}</td>
                                    @else
                                    <td>{{"UNPAID"}}</td>
                                    @endif --}}
                                   
                                    {{-- <td>
                                        @if ($item->status == '1')
                                         @else
                                         <a href="{{route('singlepayments', [ $item->id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Mark as paid')"><i class="fa fas fa-hand-holding-usd ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                         @endif
                                         
                                    
                                    </td> --}}
                                </tr>
                                @endif
                                @endforeach
                                @endif
                            @endforeach
                            <tr></tr>
                            <tr>
                                {{-- <td>{{  '' }}</td>
                                <td>{{  '' }}</td> --}}
                                <td style="font-weight:bold">{{'Payment: '}}{{  $total_gst }}</td>
                                <td style="font-weight:bold">@lang('GST'):{{  $total_gst_price }}</td>
                                <td style="font-weight:bold">{{'Total Payment: '}}{{  $total_payment }}</td>
                                <td style="font-weight:bold">{{'Total Doctor Share: '}}{{ $total_doctor_share }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                     {{-- {{ $paidpayments->withQueryString()->links() }} --}}
                </div>
               
            </div>
        </div>
    </div>
@endsection
