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
                        <a href="{{ route('payments.index') }}">@lang('Payment')</a></li>
                    <li class="breadcrumb-item active">@lang('Payment Info')</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Patient Payment Info')</h3>
                <div class="card-tools">
                    {{-- @can('payment-update')
                        <a href="{{ route('payments.edit', $paidPayment) }}" class="btn btn-info">@lang('Edit')</a>
                    @endcan --}}
                </div>
            </div>
            <div class="card-body">
               
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="receiver_name">@lang('Total Amount')</label>
                            <p>{{$currency->symbol. ' '}}{{ $paidPayment->payment }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="account_name">@lang('Doctor')</label>
                            <p>{{ $paidPayment->doctor->name }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="account_name">@lang('Invoice')</label>
                            <p>{{ $paidPayment->invoice_id }}</p>
                        </div>
                    </div>
                </div>
                

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="account_name">@lang('Patient')</label>
                            <p>{{ $paidPayment->user->name }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="account_name">@lang('Collected By')</label>
                            <p>{{ $paidPayment->collected->name}}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            @php
                                if($paidPayment->status == 1){
                                    $statusText =  __('Paid');
                                }
                                else{
                                    $statusText =  __('Pending');
                                }
                            @endphp
                            <label for="receiver_name">@lang('Status')</label>
                            <p>{{ $statusText }}</p>
                        </div>
                    </div>
                </div>
               
                           
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="receiver_name">@lang('Payment')</label>
                               <p>{{$currency->symbol. ' '}}{{ $paidPayment->paid }}</p>
                            </div>
                        </div>
                        @if ($paidPayment->status == 0)
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="receiver_name">@lang('Due')</label>
                               <p>{{$currency->symbol. ' '}}{{ $paidPayment->unpaid }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
          
                
              
              
            </div>
        </div>
    </div>
</div>
@endsection
