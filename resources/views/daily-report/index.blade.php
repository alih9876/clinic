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
                                    <label>@lang('Date')</label>
                                    <input type="text" name="date" id="date" class="form-control flatpickr" placeholder="@lang('Date')" value="<?php echo date('Y-m-d'); ?>">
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

                        <h3 class="card-title text-center" >@lang('Doctors Report')</h3>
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
                                <th>@lang('Doctor Share')</th>
                                {{-- <th>@lang('Share Percentage')</th> --}}
                                
                                {{-- <th>@lang('Actions')</th> --}}
                            </tr>
                        </thead>
                  <tbody>

                  
                        
                    <?php $i = 0 ;
                    $summ =0;
                    ?>
                    @if($docs)
                         @foreach ($docs as  $item)
                        
                         <?php $i++ ?>
                                    <tr>
                                        <td>{{ $i}}</td>
                                        <td>Invc# {{ $item->id}}</td>
                                    <td>{{ isset($item->user) ? $item->user->name : ""}}</td>
                
                                    <td>{{isset($item->doctor_details) ? $item->doctor_details->user->name : ""}}</td>
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{$item->total}}</td>
                                    @php
                                    $summ += ($item->doctor_details->doctor_share /100 ) * $item->Share->sum;
                                    @endphp
                                    @if($item->Share)
                                    <td>{{ isset($currency) ? $currency->symbol : ""}}{{ (($item->doctor_details->doctor_share /100 ) * $item->Share->sum); }}</td>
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
                            <?php $i++ ?>
                            <tr>
                                <td>{{ $i}}</td>
                                <td>App# {{ $paid->appointment_id}}</td>
                            <td>{{ isset($paid->user) ? $paid->user->name : ""}}</td>
        
                            <td>{{isset($paid->doctor_details->user) ? $paid->doctor_details->user->name : ""}}</td>
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{$paid->paid}}</td>
                            @php
                            $summ += ($paid->doctor_details->doctor_share /100 ) * $paid->paid;
                            @endphp
                            
                            <td>{{ isset($currency) ? $currency->symbol : ""}}{{ (($paid->doctor_details->doctor_share /100 ) * $paid->paid); }}</td>
                           
                                                                         {{-- <td>{{ $item->doctor_details->doctor_share }}%</td> --}}
                           
                           
    
                            <td>
                               
                               
                            
                            </td>
                        </tr>
                            @endforeach
                            @endif
                        {{--/ </tbody>  --}}
                    </table>
             
              
                
                

                <div class="card-header">
                    <h2 class="">@lang('Total')</h2>
                   
                    <div class="card-tools">
              
        
                        </div>
                    
                </div>
                <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group" style="padding: 25px">
                          <label for="total">@lang('Credit')</label>
                          <p>{{$currency->symbol. ' '}}{{ isset($summary->sum) ? $summary->sum : '0'}}</p>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group" style="padding: 25px">
                          <label for="Paid">@lang('Debit')</label>
                          <p>{{$currency->symbol. ' '}}{{ isset($debit->debit) ? $debit->debit : '0'}}</p>
                      </div>
                    </div>
                   
                  </div> 


                  <div class="card-header">
                    <h2 class="">@lang('Summary')</h2>
                    <div class="card-tools">
                        </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group" style="padding: 25px">
                        <label for="total">@lang('Owner Share')</label>
                        <p>{{$currency->symbol. ' '}}{{ isset($summary->sum) ? $summary->sum - $summ : '0'}}</p>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group" style="padding: 25px">
                        <label for="Paid">@lang('Doctor Share')</label>
                        <p>{{$currency->symbol. ' '}}{{ isset($summ) ? $summ : '0'}}</p>
                    </div>
                  </div>
                </div> 

            </div>

            </div>
        </div>
    </div>
@endsection
