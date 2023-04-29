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
                        <li class="breadcrumb-item active">@lang('Daily Report')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Daily Report')</h3>
                   
                    <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div>
                    
                </div>
               

                <div class="card-body">

                 
                    <form action="{{ route('dailyreport.index') }}" method="get">
                        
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
                                    @php
                                        $converted_from =  date('d-m-Y', strtotime($new_date_from));
                                        $converted_to =  date('d-m-Y', strtotime($new_date_to));
                                    @endphp
                                     <h4 style="text-align: center">Daily Report</h4>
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
                     
                        
                        {{-- <div class="card-tools">
              
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print float-right"></i> Print</button>
        
                        </div> --}}
                    </div>
                   
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                
                              
                                <th>@lang('Sr.No')</th>
                                <th>@lang('ID')</th>
                                <th>@lang('Patient')</th>
                                <th>@lang('Doctor')</th>
                                <th>@lang('Payment')</th>
                                <th>@lang('GST')({{($gst_tax)}}%)</th>
                                <th>@lang('Sub Total')</th>
                                <th>@lang('Doctor Share')</th>
                                {{-- <th>@lang('Share Percentage')</th> --}}
                                
                                {{-- <th>@lang('Actions')</th> --}}
                            </tr>
                        </thead>
                  <tbody>

                  
                        
                    <?php $i = 0 ;
                    $summ =0;
                    $appointment_summ=0;
                    ?>
                    @if($docs)
                         @foreach ($docs as  $item)
                        
                         <tr>

                            @php
                            $som=0;
                
                            if($item->invoiceItems != null){
                             $a=$item->invoiceItems;
                              // dd($a);
                            foreach ($a as $key => $value) {
                                if($value->procedure_id != null){
                                   
                                    // $doctor_share =  $value->procedure->doctor_share;
                                    // $som += ($value->doctor_share /100 ) * $value->total;
                                    $som += ($value->doctor_share /100 ) * $value->GstTotal;
                                    
                                }
                            }
                          
                            
                          
                        }
                         
                            @endphp

                         <?php $i++ ?>
                                    <tr>
                                   
                                        <td>{{ $i}}</td>
                                        <td>Invc# {{ $item->id}}</td>
                                    <td>{{ isset($item->user) ? $item->user->name : ""}}</td>
                
                                    <td>{{isset($item->doctor_details) ? $item->doctor_details->user->name : ""}}</td>
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{$item->GstTotal}}</td>
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{$item->GstPrice}}</td>
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{$item->grand_total}}</td>
                                    @php
                                    if($item->Share &&  $item->doctor_details != null){
                                    $summ += $som - $item->total_discount;
                                    }
                                    @endphp
                                    @if($item->Share && $item->doctor_details != null)
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{ $som - $item->total_discount; }}</td>
                                   @endif
                                                                                 {{-- <td>{{ $item->doctor_details->doctor_share }}%</td> --}}
                                   
                                   
            
                                    <td>
                                       
                                       
                                    
                                    </td>
                                </tr>
                                {{-- @endif --}}
                            @endforeach
                            @endif


                            @if($appointment)
                            @foreach ($appointment as $paid )
                            {{-- if appointment exist  --}}
                            @if(isset($paid->doc_share))
                            <?php $i++ ?>
                            <tr>
                               
                                {{-- <td>{{ $paid->doct_share}}</td> --}}
                                <td>{{ $i}}</td>
                                <td>App# {{ $paid->appointment_id}}</td>
                            <td>{{ isset($paid->user) ? $paid->user->name : ""}}</td>
        
                            <td>{{isset($paid->doctor_details->user) ? $paid->doctor_details->user->name : ""}}</td>
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{ isset($paid->appointment_ids) ? $paid->appointment_ids->GstTotal : ""}}</td>
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{ isset($paid->appointment_ids) ? $paid->appointment_ids->GstPrice : ""}}</td>
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{$paid->payment}}</td>
                            @php
                           
                            $appointment_summ += ($paid->doc_share->doctor_share /100 ) * $paid->appointment_ids->GstTotal;
                            @endphp
                            
                            {{-- <td>{{ isset($currency) ? $currency->symbol : ""}}{{ (($paid->doc_share->doctor_share /100 ) * $paid->payment); }}</td> --}}
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{ (($paid->doc_share->doctor_share /100 ) * $paid->appointment_ids->GstTotal); }}</td>
                                                                         {{-- <td>{{ $item->doctor_details->doctor_share }}%</td> --}}
                           
                           
    
                            <td>
                               
                               
                            
                            </td>
                        </tr>
                        @endif
                            @endforeach
                            @endif
                        {{--/ </tbody>  --}}
                    </table>
             
              
                
                

                <div class="card-header">
                    <h2 class="">@lang('Summary')</h2>
                   
                    <div class="card-tools">
              
        
                        </div>
                    
                </div>
                   <div class="row">
                    <div class="col-sm-2">
                      <div class="form-group" style="padding: 25px">
                          <label for="total">@lang('Credit')</label>
                          <p>{{$currency->symbol. ' '}}{{ isset($summary->sum) ? $summary->sum : '0'}}</p>
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-group" style="padding: 25px">
                          <label for="Paid">@lang('Debit')</label>
                          <p>{{$currency->symbol. ' '}}{{ isset($debit->debit) ? $debit->debit : '0'}}</p>
                      </div>
                    </div>
                    @php
                    $total_doctor_share = $summ +  $appointment_summ;
                  @endphp
                    <div class="col-sm-2">
                        <div class="form-group" style="padding: 25px">
                            <label for="total">@lang('Owner Share')</label>
                            <p>{{$currency->symbol. ' '}}{{ isset($summary->sum) ? $summary->sum -  $total_doctor_share : '0'}}</p>
                        </div>
                      </div>
                      <div class="col-sm-2">
                        <div class="form-group" style="padding: 25px">
                            <label for="Paid">@lang('Doctor Share')</label>
                            <p>{{$currency->symbol. ' '}}{{ isset($total_doctor_share) ? $total_doctor_share : '0'}}</p>
                        </div>
                      </div>
                   
                  </div> 


                
               

            </div>

            </div>
        </div>
    </div>
@endsection
