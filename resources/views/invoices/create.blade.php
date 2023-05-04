@extends('layouts.layout')
@push('header')
    @if (old('account_name') || isset($invoice->invoiceItems))
        <meta name="clear-invoice-html" content="clean">
    @endif
    <meta name="invoice-total" content="{{ old('total', $invoice->total ?? 0) }}">
    <meta name="invoice-grand-total" content="{{ old('grand_total', $invoice->grand_total ?? 0) }}">
@endpush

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
                    <li class="breadcrumb-item active">@lang('Add Invoice')</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Add Invoice')</h3>
            </div>
            <div class="card-body">
                <form class="form-material form-horizontal" action="{{ route('invoices.store') }}" method="POST">
                    <input type="hidden" id="app_card_tax" value="{{ $card_tax }}">
                    @csrf
                    {{-- @if($hospitalInventory->type=="Fixed") selected @endif --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="user_id">@lang('Select Patient') <b class="ambitious-crimson">*</b></label>
                                <select name="user_id" id="user_id" class="form-control custom-width-100 select2 @error('user_id') is-invalid @enderror" required>
                                    <option value="">--@lang('Select')--</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}" @if($patient->id == old('user_id')) selected @endif>{{ $patient->id.'. '.$patient->name }}</option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="doctor_id">@lang('Select Doctor')<b class="ambitious-crimson">*</b></label>
                                <select name="doctor_id" id="doctor_id" class="form-control custom-width-100 select2 @error('doctor_id') is-invalid @enderror" required>
                                    <option value="">--@lang('Select')--</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}" @if($doctor->id == old('doctor_id')) selected @endif>{{ $doctor->id.'. '.$doctor->name }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="doctor_id">@lang('Select Appointment')<b class="ambitious-crimson"></b></label>
                                <select name="appointment_id" id="appointment_id" class="form-control custom-width-100 select2 @error('appointment_id') is-invalid @enderror" >
                                    <option value="">--@lang('Select')--</option>
                                    @foreach($appointment as $appointments)
                                        <option value="{{ $appointments->id }}" @if($id==$appointments->id) selected @endif>{{ $appointments->id}}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>@lang('Invoice Date') <b class="ambitious-crimson">*</b></label>
                                <input type="text" name="invoice_date" id="invoice_date" class="form-control flatpickr @error('invoice_date') is-invalid @enderror" placeholder="@lang('Invoice Date')" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="t1" class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="custom-th-width-20">Item Type</th>
                                            <th scope="col" class="custom-th-width-20">Items</th>
                                            <th scope="col" class="custom-th-width-12">Available</th>
                                            <th scope="col" class="custom-th-width-15">@lang('Quantity')</th>
                                            <th scope="col" class="custom-th-width-15">@lang('Price')</th>
                                            <th scope="col" class="custom-th-width-15">@lang('Sub Total')</th>
                                            <th scope="col" class="custom-white-space">@lang('Add / Remove')</th>
                                        </tr>
                                    </thead>
                                    {{-- <tbody>
                                        @if (old('account_name'))
                                            @foreach (old('account_name') as $key => $value)
                                                <tr>
                                                    <td>
                                                        <select name="account_name[]" class="form-control select2" required>
                                                            <option value="">--@lang('Select')--</option>
                                                            @foreach ($accountHeaders as $accountHeader)
                                                                <option value="{{ $accountHeader->name }}" @if(old('account_name')[$key] == $accountHeader->name) selected @endif>{{ $accountHeader->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <textarea name="description[]" class="form-control" rows="1" placeholder="@lang('Description')">{{ old('description')[$key] }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="number" step=".01" name="quantity[]" class="form-control quantity" value="{{ old('quantity')[$key] }}" placeholder="@lang('Quantity')" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" step=".01" name="price[]" class="form-control price" value="{{ old('price')[$key] }}" placeholder="@lang('Price')" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" step=".01" name="sub_total[]" class="form-control sub_total" value="{{ old('sub_total')[$key] }}" placeholder="@lang('Sub Total')" readonly>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-info m-add"><i class="fas fa-plus"></i></button>
                                                        <button type="button" class="btn btn-info m-remove"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody> --}}
                                  
                                    <tbody id="invoice">
                                        <tr>
                                            <td>
                                                <select  id="account_name_0" data-id="0" name="account_name[]" class="form-control account_name" required>
                                                    <option value="">Select</option>
                                                    <option value="Procedures">Procedures</option>
                                                    <option value="Inventories">Inventories</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input  id="check" type="hidden"  name="check" class="form-control check" value="">
                                                <select style="width: 80%" id="procedure_id_0" data-id="0" name="procedure_id[]" class="form-control custom-width-50 procedure_id procedure_id_0">
                                                    <option value="">Select</option>
                                                    {{-- <option value="0">Procedures</option>
                                                    <option value="1">Inventories</option> --}}
                                                </select>
                                                <select style="width: 80%" id="in_id_0" data-id="0" name="in_id[]" class="form-control custom-width-50 in_id in_id_0">
                                                    <option value="">Select</option>
                                                    {{-- <option value="0">Procedures</option>
                                                    <option value="1">Inventories</option> --}}
                                                </select>
                                                
                                            </td>

                                            
                                            <td>
                                                <input  id="check_consume_0" type="text"  name="check_consume[]" class="form-control check_consume_0" value="" readonly> 
                                            </td>
                                            {{-- <td>
                                               
                                                
                                            </td> --}}
                                            <td>
                                            
                                                <input data_id="0"  id="quantity_0" type="number" step=".01" name="quantity[]" class="form-control quantity quantity_0" value="" placeholder="@lang('Quantity')" required>
                                                <input  id="uom_0" type="text" step=".01" name="uom[]" class="form-control uom_0" value="" disabled>
                                                {{-- <label style="display:inline">a</label> --}}
                                        
                                            </td>
                                            <td>
                                              
                                                <input id="price_0" type="number" step=".01" name="price[]" class="form-control price price_0" value="" placeholder="@lang('Price')" required>
                                             
                                            </td>
                                            <td>
                                                <input id="sub_total_0" type="number" step=".01" name="sub_total[]" class="form-control sub_total" value="0.00" placeholder="@lang('Sub Total')" readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-info m-add"><i class="fas fa-plus"></i></button>
                                                <button type="button" class="btn btn-info m-remove"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="ambitious-right">@lang('Total')</td>
                                            <td>
                                                <input id="total" type="number" step=".01" name="total" class="form-control total" value="{{ old('total', '0.00') }}" placeholder="@lang('Total')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td class="text-right">@lang('Discount')</td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input type="number" step=".01" name="discount_percentage" value="{{ old('discount_percentage', '0.00') }}" class="form-control discount_percentage" placeholder="%">
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" step=".01" name="total_discount" class="form-control discount" value="{{ old('total_discount', '0.00') }}" placeholder="@lang('Total Discount')">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr hidden>
                                            <td colspan="2"></td>
                                            <td class="text-right">@lang('Vat')</td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input type="number" step=".01" name="vat_percentage" value="{{ old('vat_percentage', '0.00') }}" class="form-control vat_percentage" placeholder="%">
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" step=".01" name="total_vat" class="form-control vat" value="{{ old('total_vat', '0.00') }}" placeholder="@lang('Total Vat')">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="ambitious-right">@lang('Grand Total')</td>
                                            <td>
                                                <input id="grand_total" type="number" step=".01" name="grand_total" class="form-control grand_total" value="{{ old('grand_total', '0.00') }}" placeholder="@lang('Grand Total')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="ambitious-right">@lang('Paid')<b class="ambitious-crimson">*</b></td>
                                            <td>
                                                <input type="number" step=".01" name="paid" class="form-control paid" value="{{ old('paid') }}" placeholder="@lang('Paid')" required>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td class="ambitious-right">@lang('Due')</td>
                                            <td>
                                                <input id="due" type="number" step=".01" name="due" class="form-control due" value="{{ old('due') }}" placeholder="@lang('Due')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>

                                       
                                        <tr id="card_row">
                                            <td colspan="5"></td>
                                            <td class="ambitious-right">@lang('Card_Payment')<span style="font-weight:bold">({{($card_tax)}}%)</span></td>
                                            <td>
                                                <input id="due" type="number" step=".01" name="due" class="form-control actual_card_payment" value="" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                   

                                        <tr>
                                            <td colspan="4"></td>
                                            <td  style="font-weight:bold" class="ambitious-right">@lang('Payment Mode'):</td>
                                            <td>
                                                <input id="mode1" class="form-control"  type="radio" name="payment_mode" id="cash" value="Cash" checked/>
                                                <label for="mode1">Cash</label>
                                                {{-- <input id="due" type="number" step=".01" name="due" class="form-control due" value="{{ old('due') }}" placeholder="@lang('Due')" readonly> --}}
                                            </td>
                                            <td>
                                                <input id="mode2" class="form-control" type="radio" name="payment_mode" id="card" value="Card"/>
                                                <label for="mode2">Card</label>
                                                {{-- <input id="due" type="number" step=".01" name="due" class="form-control due" value="{{ old('due') }}" placeholder="@lang('Due')" readonly> --}}
                                            </td>
                                            <td></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-3 col-form-label"></label>
                                <div class="col-md-8">
                                    <input type="submit" value="{{ __('Submit') }}" class="btn btn-outline btn-info btn-lg"/>
                                    <a href="{{ route('invoices.index') }}" class="btn btn-outline btn-warning btn-lg">{{ __('Cancel') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('footer')

    <script src="{{ asset('assets/js/custom/invoice.js') }}"></script>
@endpush
