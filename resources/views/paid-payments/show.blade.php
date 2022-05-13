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
                <h3 class="card-title">@lang('Paid Payment Info')</h3>
                <div class="card-tools">
                    {{-- @can('payment-update')
                        <a href="{{ route('payments.edit', $paidPayment) }}" class="btn btn-info">@lang('Edit')</a>
                    @endcan --}}
                </div>
            </div>
            <div class="card-body">
               
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="receiver_name">@lang('Payment')</label>
                            <p>{{ $paidPayment->payment }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="account_name">@lang('Doctor_id')</label>
                            <p>{{ $paidPayment->doctor->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="account_name">@lang('appointment_id')</label>
                            <p>{{ $paidPayment->appointment_id }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="account_name">@lang('patient name')</label>
                            <p>{{ $paidPayment->user->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="account_name">@lang('collected_by')</label>
                            <p>{{ $paidPayment->collected->name}}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="receiver_name">@lang('appointment_date')</label>
                            <p>{{ $paidPayment->appointment_ids->appointment_date }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="receiver_name">@lang('start time')</label>
                            <p>{{ $paidPayment->appointment_ids->start_time }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="receiver_name">@lang('end_time')</label>
                            <p>{{ $paidPayment->appointment_ids->end_time }}</p>
                        </div>
                    </div>
                </div>
              
              
            </div>
        </div>
    </div>
</div>
@endsection
