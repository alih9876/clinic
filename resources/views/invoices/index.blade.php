@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @can('invoice-create')
                        <h3><a href="{{ route('invoices.create') }}" class="btn btn-outline btn-info">+ @lang('Invoice')</a>
                            <span class="pull-right"></span>
                        </h3>
                    @endcan
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">@lang('Invoice')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Invoice List')</h3>
                    <div class="card-tools">
                        <button class="btn btn-default" data-toggle="collapse" href="#filter"><i class="fas fa-filter"></i> @lang('Filter')</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="filter" class="collapse @if(request()->isFilterActive) show @endif">
                        <div class="card-body border">
                            <form action="" method="get" role="form" autocomplete="off">
                                <input type="hidden" name="isFilterActive" value="true">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>@lang('Patient')</label>
                                            <select name="user_id" class="form-control select2" id="user_id">
                                                <option value="">--@lang('Select')--</option>
                                                @foreach ($patients as $patient)
                                                    <option value="{{ $patient->id }}" {{ old('user_id', request()->user_id) == $patient->id ? 'selected' : '' }}>{{ $patient->id . '. ' . $patient->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>@lang('Invoice Date')</label>
                                            <input type="text" name="invoice_date" id="invoice_date" class="form-control flatpickr" placeholder="@lang('Invoice Date')" value="{{ old('invoice_date', request()->invoice_date) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <button type="submit" class="btn btn-info">@lang('Submit')</button>
                                        @if(request()->isFilterActive)
                                            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">@lang('Clear')</a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Patient Name')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Time')</th>
                                <th>@lang('Grand Total')</th>
                                <th>@lang('Due')</th>
                                <th>@lang('Payment Mode')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->id }}</td>
                                    {{-- <td>{{ $invoice->paidpayments }}</td> --}}
                                    <td>{{ $invoice->user->name }}</td>
                                    <td> {{ date($companySettings->date_format ?? 'Y-m-d', strtotime($invoice->invoice_date)) }}</td>
                                    <td> {{ date('h:i A', strtotime($invoice->created_at)) }}</td>
                                    <td>{{ $invoice->grand_total }}</td>
                                    <td>{{ $invoice->due }}</td>
                                    <td>{{ $invoice->payment_mode }}</td>
                                    <td>
                                        @can('invoice-read')
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                        @endcan
                                        @can('invoice-update')
                                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                        @endcan
                                        @can('invoice-delete')
                                            <a href="#" data-href="{{ route('invoices.destroy', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                        @endcan

                                        @if ($invoice->due > 0)
                                            <button 
                                                type="button" 
                                                class="btn btn-info btn-outline btn-circle btn-lg" 
                                                data-toggle="modal" 
                                                data-target="#payDueModal-{{ $invoice->id }}" 
                                                title="@lang('Invoice')"
                                            >
                                            <i class="fa fas fa-file-invoice-dollar ambitious-padding-btn"></i>
                                            </button>
                                        @endif
                                      
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>





                    @foreach ($invoices as $invoice)
                            <!-- Pay Due Modal -->
                            <div class="modal fade" id="payDueModal-{{ $invoice->id }}" tabindex="-1" role="dialog" aria-labelledby="payDueModalLabel-{{ $invoice->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form action="{{ route('invoice.pay_due.submit', $invoice->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">@lang('Pay Due for Invoice #'){{ $invoice->id }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="@lang('Close')">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="amount">@lang('Amount')</label>
                                                    <input type="number" 
                                                           name="amount" 
                                                           id="amount" 
                                                           class="form-control" 
                                                           value="{{ $invoice->due }}" 
                                                           min="1" 
                                                           max="{{ $invoice->due }}" 
                                                           step="0.01"
                                                           required>
                                                    <small class="text-muted">@lang('Due amount:') {{ $invoice->due }}</small>
                                                </div>

                                                <div class="form-group">
                                                    <label><strong>@lang('Payment Mode'):</strong></label><br>
                                                   
                                                


                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode_cash_{{ $invoice->id }}" value="Cash" checked>
                                                        <label class="form-check-label" for="payment_mode_cash_{{ $invoice->id }}">@lang('Cash')</label>
                                                    </div>
                                                
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode_card_{{ $invoice->id }}" value="Card">
                                                        <label class="form-check-label" for="payment_mode_card_{{ $invoice->id }}">@lang('Card')</label>
                                                    </div>
                                                
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode_online_bank_{{ $invoice->id }}" value="Online/Bank Transfer">
                                                        <label class="form-check-label" for="payment_mode_bank_{{ $invoice->id }}">@lang('Online/Bank Transfer')</label>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Close')</button>
                                                <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endforeach

                   
                    {{ $invoices->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@include('layouts.delete_modal')
@endsection
