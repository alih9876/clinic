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
                        <a href="{{ route('invoices.index') }}">@lang('Invoice')</a></li>
                    <li class="breadcrumb-item active">@lang('Invoice Info')</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Invoice Info')</h3>
                <div class="card-tools">
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info">@lang('Edit')</a>
                    <button id="doPrint" class="btn btn-default"><i class="fas fa-print"></i> Print</button>
                </div>
            </div>
            <div id="print-area" class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="invoice p-3 mb-3">
                            <div class="row">
                                <div class="col-12">

                                    <div class="text-center" style="text-align:center;">
                                    <h4 >
                                        <img  src="{{ asset('assets/images/'.$data->logo) }}" width="100px">
                                        {{-- <img src="{{ $company->company_logo }}" class="custom-wi-he" alt=""> {{ $company->company_name }} --}}
                                    </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="row invoice-info">
                                <div class="col-sm-4 invoice-col">
                                    <h5>From:</h5>
                                    <address>
                                        <strong>{{ $company->company_name }}</strong><br>
                                        @if ($company->company_address)
                                            {!! str_replace(["script"], ["noscript"], $company->company_address) !!}
                                        @endif
                                        @lang('Email'): {{ $company->company_email }}<br>
                                        @if ($company->company_phone)
                                            @lang('Phone'): {{ $company->company_phone }}
                                        @endif
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    <h5>To:</h5>
                                    <address>
                                        <strong>{{ $invoice->user->name }}</strong><br />
                                        @if ($invoice->user->address)
                                            {!! nl2br(str_replace(["script"], ["noscript"], $invoice->user->address)) !!}<br>
                                        @endif
                                        @lang('Email'): {{ $invoice->user->email }}<br>
                                        @if ($invoice->user->phone)
                                            @lang('Phone'): {{ $invoice->user->phone }}
                                        @endif
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    Invoice #{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}<br>
                                    @if($invoice->user->mr_no !=null)
                                    <p class="">@lang('MR#') {{isset($invoice->user) ? $invoice->user->mr_no : ''}}<br></p>
                                    @endif
                                    Invoice Date: {{ date($companySettings->date_format ?? 'Y-m-d', strtotime($invoice->invoice_date)) }}<br>
                                    @if ($invoice->doctor_details != null)
                                    <div style="font-weight: bold; float:left; padding-right:3px">Doctor:</div>   <div>{{ $invoice->doctor_details->user->name}}</div><br>
                                    @endif

                                  
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                {{-- <th scope="col" class="custom-th-width-20">Item Type</th> --}}
                                                <th scope="col" class="custom-th-width-25">Procedure Name</th>
                                                <th scope="col">@lang('Quantity')</th>
                                                <th scope="col">@lang('Price')</th>
                                                <th scope="col">@lang('GST')</th>
                                                {{-- <th scope="col">@lang('Gst Total')</th> --}}
                                                <th scope="col" class="custom-th-width-15">@lang('Sub Total')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($invoice->invoiceItems as $invoiceItem)
                                                <tr>
                                                    {{-- <td>{{ $invoiceItem->invoice_type }}</td> --}}
                                                    @if ($invoiceItem->invoice_type == "Procedures")
                                                        @if ($invoiceItem->procedure != null)
                                                          <td>{{ $invoiceItem->procedure->name }}</td>
                                                        @endif
                                                    @else
                                                         @if ($invoiceItem->inventory != null)
                                                          <td>{{ $invoiceItem->inventory->name }}</td>
                                                        @endif
                                                    @endif
                                                  @if ($invoiceItem->inventory != null)
                                                      @if ($invoiceItem->inventory->uom != null)
                                                      <td>{{ $invoiceItem->quantity }}{{" "}}{{$invoiceItem->inventory->uom->name}}</td>
                                                      @else
                                                      <td>{{ $invoiceItem->quantity }}{{" "}}{{""}}</td>
                                                      @endif
                                                  @else
                                                     {{-- @if ($invoiceItem->procedure>uom != null)
                                                     <td>{{ $invoiceItem->quantity }}{{" "}}{{$invoiceItem->procedure->uom->name}}</td>
                                                     @else --}}
                                                     <td>{{ $invoiceItem->quantity }}</td>
                                                    {{-- @endif --}}
                                                  @endif
                                                  {{-- <td>{{ $invoiceItem->price }}</td> --}}
                                                  <td>{{ $invoiceItem->total_minus_gst }}</td>
                                                  <td>{{ $invoiceItem->gst_price }}({{$invoiceItem->gst_tax}}%)</td>
                                               
                                                    <td>{{ $invoiceItem->total }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 offset-md-6">
                                    @if($invoice->insurance)
                                    <p class="lead">@lang('Insurance'): {{ $invoice->insurance->name ?? 'N/A' }}</p>
                                    @endif
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <th>@lang('Payment Mode')</th>
                                                    <td>{{ $invoice->payment_mode }}</td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('Total')</th>
                                                    {{-- <td>{{ $invoice->total }}</td> --}}
                                                    <td>{{ $invoice->GstTotal }}</td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('GST')({{($invoice->gst_tax)}}%)</th>
                                                    <td>{{ $invoice->GstPrice }}</td>
                                                </tr>
                                                @if ($invoice->payment_mode == "Card")
                                                    <tr>
                                                        <th>@lang('Card')({{($invoice->card_tax)}}%)</th>
                                                        <td>{{ $invoice->card_tax_payment }}</td>
                                                    </tr>
                                                @endif
                                                @if($invoice->total_discount > 0)
                                                <tr>
                                                    <th>@lang('Discount') ({{ $invoice->discount_percentage }}%)</th>
                                                    <td>{{ $invoice->total_discount }}</td>
                                                </tr>
                                                @endif
                                                <!-- <tr>
                                                    <th>@lang('Vat') ({{ $invoice->vat_percentage }}%)</th>
                                                    <td>{{ $invoice->total_vat }}</td>
                                                </tr> -->
                                                @if ($invoice->payment_mode == "Card")
                                                     <tr>
                                                         <th>@lang('Grand Total')</th>
                                                        <td>{{ $invoice->total_plus_card }}</td>
                                                        </tr>
                                                @else
                                                    <tr>
                                                        <th>@lang('Grand Total')</th>
                                                        <td>{{ $invoice->grand_total }}</td>
                                                    </tr>
                                                @endif
                                              
                                             
                                                {{-- <tr>
                                                    <th>@lang('Gst Total')</th>
                                                    <td>{{ $invoice->GstTotal }}</td>
                                                </tr> --}}
                                                <tr>
                                                    <th>@lang('Paid')</th>
                                                    <td>{{ $invoice->paid }}</td>
                                                </tr>
                                                <tr>
                                                    <th>@lang('Due')</th>
                                                    <td>{{ $invoice->due }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
