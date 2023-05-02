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

                        <h3 class="card-title text-center" >@lang('Individual Doctor Payments')</h3>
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
                                <th>@lang('GST')</th>
                                <th>@lang('Total')</th>
                                {{-- <th>@lang('paid')</th> --}}
                                {{-- <th>@lang('Paid')</th> --}}
                                {{-- <th>@lang('Unpaid')</th> --}}
                                <th>@lang('Doctor Share')</th>
                                <th>@lang('Share Percentage')</th>
                                <th>@lang('Status')</th>
                                {{-- <th data-orderable="false">@lang('Actions')</th> --}}
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach ($payments as $item)
                            
                                    <tr>
                                        {{-- @php
                                        dd($item);
                                        @endphp --}}
                                    <td>{{ $item->doctor->name }}</td>
                                    <td>{{ $item->appointment_id }}</td>
                                    <td>{{ isset($item->total_minus_gst) ? $item->total_minus_gst:0 }}</td>
                                    <td>{{ isset($item->gst_price) ? $item->gst_price:0 }}({{$item->gst_tax}}%)</td>
                                    <td>{{ $item->payment }}</td>
                                    {{-- @if ($item->status == '1') --}}
                                    {{-- <td>{{ $item->paid }}</td> --}}
                                    {{-- @endif --}}
                                    {{-- <td>{{ $item->unpaid }}</td> --}}
                                    {{-- <td>{{ (($item->doc_share->doctor_share /100 ) * $item->payment); }}</td> --}}
                                    <td>{{ (($item->doc_share->doctor_share /100 ) * $item->total_minus_gst); }}</td>
                                    @php 
                                    if($item->doc_share){
                                      if($item->doc_share->doctor_share){  
                                    $doc_share =$item->doc_share->doctor_share;
                                    }
                                    else{
                                    $doc_share = 0;  
                                    }
                                }
                                @endphp
                                    <td>{{ $doc_share }}%</td>
                                    @if ($item->status == '1')
                                    <td>{{"PAID"}}</td>
                                    @else
                                    <td>{{"UNPAID"}}</td>
                                    @endif
                                   
                                    <td>
                                        {{-- <a href="#" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp; --}}
                                         {{-- <a href="#" data-href="{{ route('paid-payment.destroy',$payment) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a> --}}
                                         @if ($item->status == '1')
                                         {{-- <a href="#"  data-toggle="tooltip" title="DONE">DONE</a> --}}
                                         @else
                                         <a href="{{route('singlepayments', [ $item->id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Mark as paid')"><i class="fa fas fa-hand-holding-usd ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                         @endif
                                         
                                    
                                    </td>
                                </tr>
                              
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
