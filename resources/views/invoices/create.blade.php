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
                                <label for="user_id">@lang('Select Patient') <b class="ambitious-crimson">*</b></label>   <a style="margin-left:15px"  href="javascript:void(0)" data-toggle="modal" data-target="#newPatient">  <i class="fas fa-plus"></i></a>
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
                                            {{-- <th scope="col" class="custom-th-width-20">Item Type</th> --}}
                                            <th scope="col" class="custom-th-width-20">Procedures <a style="margin-left:15px;color:white"  href="javascript:void(0)" data-toggle="modal" data-target="#newProcedure">  <i class="fas fa-plus"></i></a></th>
                                            {{-- <th scope="col" class="custom-th-width-12">Available</th> --}}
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
                                            {{-- <td>
                                                <select  id="account_name_0" data-id="0" name="account_name[]" class="form-control account_name" required>
                                                    <option value="">Select</option>
                                                    <option value="Procedures">Procedures</option>
                                                    <option value="Inventories">Inventories</option>
                                                </select>
                                            </td> --}}
                                            <td>
                                                <input  id="data_id_count" type="hidden"  name="data_id_count" class="form-control data_id_count" value="0">
                                                {{-- <input  id="check" type="hidden"  name="check" class="form-control check" value=""> --}}
                                                <input  id="check" type="hidden"  name="check" class="form-control check" value="Procedures">
                                                <select style="width: 80%" id="procedure_id_0" data-id="0" name="procedure_id[]" class="form-control custom-width-50 procedure_id procedure_id_0">
                                                    <option value="">Select</option>
                                                    @foreach($procedures as $procedure)
                                                    <option value="{{ $procedure->id }}">{{ $procedure->name}}</option>
                                                @endforeach
                                                </select>
                                                {{-- <select style="width: 80%" id="in_id_0" data-id="0" name="in_id[]" class="form-control custom-width-50 in_id in_id_0">
                                                    <option value="">Select</option>
                                            
                                                </select> --}}
                                                
                                            </td>

                                            
                                            {{-- <td>
                                                <input  id="check_consume_0" type="text"  name="check_consume[]" class="form-control check_consume_0" value="" readonly> 
                                            </td> --}}
                                            {{-- <td>
                                               
                                                
                                            </td> --}}
                                            <td>
                                            
                                                <input data_id="0"  id="quantity_0" type="number" step=".01" name="quantity[]" class="form-control quantity quantity_0" value="" placeholder="@lang('Quantity')" required>
                                                {{-- <input  id="uom_0" type="text" step=".01" name="uom[]" class="form-control uom_0" value="" disabled> --}}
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
                                            <td colspan="3"></td>
                                            <td class="ambitious-right">@lang('Total')</td>
                                            <td>
                                                <input id="total" type="number" step=".01" name="total" class="form-control total" value="{{ old('total', '0.00') }}" placeholder="@lang('Total')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"></td>
                                            <td class="text-right">@lang('Discount')</td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input type="number" step=".01" name="discount_percentage" value="{{ old('discount_percentage', '0.00') }}" class="form-control discount_percentage" placeholder="%" required>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" step=".01" name="total_discount" class="form-control discount" value="{{ old('total_discount', '0.00') }}" placeholder="@lang('Total Discount')" required>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr hidden>
                                            <td colspan="1"></td>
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
                                            <td colspan="3"></td>
                                            <td class="ambitious-right">@lang('Grand Total')</td>
                                            <td>
                                                <input id="grand_total" type="number" step=".01" name="grand_total" class="form-control grand_total" value="{{ old('grand_total', '0.00') }}" placeholder="@lang('Grand Total')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="ambitious-right">@lang('Paid')<b class="ambitious-crimson">*</b></td>
                                            <td>
                                                <input type="number" step=".01" name="paid" class="form-control paid" value="{{ old('paid') }}" placeholder="@lang('Paid')" required>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="ambitious-right">@lang('Due')</td>
                                            <td>
                                                <input id="due" type="number" step=".01" name="due" class="form-control due" value="{{ old('due') }}" placeholder="@lang('Due')" readonly>
                                            </td>
                                            <td></td>
                                        </tr>

                                       
                                        <tr id="card_row">
                                            <td colspan="3"></td>
                                            <td class="ambitious-right">@lang('Card_Payment')<span style="font-weight:bold">({{($card_tax)}}%)</span></td>
                                            <td>
                                                <input id="due" type="number" step=".01" name="due" class="form-control actual_card_payment" value="" readonly>
                                            </td>
                                            <td></td>
                                        </tr>
                                   

                                        <tr>
                                            <td colspan="2"></td>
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


                                              <td>
                                                <input id="mode3" class="form-control" type="radio" name="payment_mode" id="online_bank" value="Online/Bank Transfer"/>
                                                <label for="mode3">Online/Bank Transfer</label>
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






<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
    <div class="modal fade" id="newPatient">
        <div class="modal-dialog">
            <div style="height:600px;overflow:auto;" class="modal-content">
                <div class="modal-header">
                    <div class="card-header">
                    <h5 class="modal-title">@lang('Add New Patient')</h5>
                    </div>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div id="modal-body" class="modal-body">
                    <div class="card-body">
                        <form id="newpatientForm"  class="form-material form-horizontal" action="{{ route('new-patient.store') }}" method="POST">
                            <div class="row">
                                {{-- <input type="hidden" id="patient_id" name="patient_id" value="{{$id}}" class="form-control"> --}}
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name">@lang('Name') <b class="ambitious-crimson">*</b></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                            </div>
                                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="@lang('Name')" required>
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('Gender') <b class="ambitious-crimson">*</b></label>
                                    {{-- <div class="form-group input-group mb-3"> --}}
    
                                        <!-- Group of default radios - option 1 -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="male" value="male" checked>
                                            <label class="form-check-label" style="margin-left: 20px" for="male">
                                              Male
                                            </label>
                                          </div>
                                          <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="female" value="female" >
                                            <label class="form-check-label" style="margin-left: 20px" for="female">
                                              Female
                                            </label>
                                          </div>  
                                </div>
                            </div>
                        </div>
                     

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {{-- <label for="date_of_birth">@lang('Date of Birth')</label> --}}
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                        </div>
                                        <input type="text" name="date_of_birth" id="date_of_birth" class="form-control flatpickr @error('date_of_birth') is-invalid @enderror" placeholder="@lang('Date of Birth')" value="{{ old('date_of_birth') }}"><b class="ambitious-crimson"> </b>
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <label for="date_of_birth" style="margin-right: 10px">@lang('OR')</label>
                                        <label style="margin-right: 10px">@lang('Age:')</label>
                                        <input  style="margin-right: 10px" type="number" id="age" name="age" value="{{ old('age') }}" class="form-control @error('age') is-invalid @enderror">
                                        {{-- <label style="margin-right: 10px">@lang('Y')</label> --}}
                                       
                                    </div>
                                    <div id="error-div">

                                    </div>
                                </div>
                            </div>
                
                        </div>


                        <div class ="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="cnic">@lang('CNIC') <b class="ambitious-crimson"></b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input  data-inputmask="'mask': '99999-9999999-9'" type="text" id="cnic" name="cnic" value="{{ old('cnic') }}" class="form-control @error('cnic') is-invalid @enderror" placeholder="@lang('XXXXX-XXXXXXX-X')">
                                        @error('cnic')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="phone">@lang('Phone')</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="@lang('Phone')">
                                        @error('phone')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                    </div>




                  


                      


                <div align="center" class="result-response" id="result-response"></div>
                <br>
                <div class="modal-footer">
                
                    <div>
                    <button type="submit" value="" class="btn btn-primary" id="submit-btn">
                        {{__('Submit')}}
                      </button>
        
                    {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>






<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
    <div class="modal fade" id="newProcedure">
        <div class="modal-dialog">
            <div style="height:600px;overflow:auto;" class="modal-content">
                <div class="modal-header">
                    <div class="card-header">
                    <h5 class="modal-title">@lang('Add New Procedure')</h5>
                    </div>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div id="modal-body" class="modal-body">
                    <div class="card-body">
                        <form id="newprocedureForm"  class="form-material form-horizontal" action="{{ route('new-procedure.store') }}" method="POST">
                            <div class="row">
                                {{-- <input type="hidden" id="patient_id" name="patient_id" value="{{$id}}" class="form-control"> --}}
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name">@lang('Name') <b class="ambitious-crimson">*</b></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                            </div>
                                            <input type="text" id="procedure_name" name="procedure_name" value="{{ old('procedure_name') }}" class="form-control @error('procedure_name') is-invalid @enderror" placeholder="@lang('Name')" required>
                                            @error('procedure_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('Price') <b class="ambitious-crimson">*</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="price" name="price" value="" class="form-control @error('price') is-invalid @enderror" placeholder="@lang('Price')" required>
                                        @error('price')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            </div>
                     


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name">@lang('Doctor Share') <b class="ambitious-crimson">*</b></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                            </div>
                                            <input type="number" id="doctor_share" name="doctor_share" value="{{ old('doctor_share') }}" class="form-control @error('doctor_share') is-invalid @enderror" placeholder="@lang('Doctor Share')" required>
                                            @error('doctor_share')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name">@lang('UOM') <b class="ambitious-crimson">*</b></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                                </div>
                                                <select class="form-control" name="uom_id" id="uom_id" required>
                                                    <option value="">--Select UOM--</option>
                                                    @foreach($uoms as $uom)
                                                        <option value="{{ $uom->id }}">{{ $uom->name}}</option>
                                                    @endforeach
                                                </select>
                                                {{-- <input type="number" id="uom_id" name="uom_id" value="{{ old('uom_id') }}" class="form-control @error('uom_id') is-invalid @enderror" placeholder="@lang('UOM')" required> --}}
                                                @error('uom_id')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    </div>





                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name">@lang('Category') <b class="ambitious-crimson">*</b></label>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                                    </div>
                                                    <select class="form-control" name="category_id" id="category_id" required>
                                                        <option value="">--Select Category--</option>
                                                        @foreach($procedure_categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    {{-- <input type="number" id="uom_id" name="uom_id" value="{{ old('uom_id') }}" class="form-control @error('uom_id') is-invalid @enderror" placeholder="@lang('UOM')" required> --}}
                                                    @error('category_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        </div>






                  


                      


                <div align="center" class="result-response2" id="result-response2"></div>
                <br>
                <div class="modal-footer">
                
                    <div>
                    <button type="submit" value="" class="btn btn-primary" id="submit-btn">
                        {{__('Submit')}}
                      </button>
        
                    {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                </div>

                        </form>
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

@push('footer')

<script>
      $(":input").inputmask();
$("#newpatientForm").submit(function (e) {
    e.preventDefault();
    var attributeValue =  $("#submit-btn").attr('disabled');
if (attributeValue === "disabled") {
    return;
}
//  $("#submit-btn span").remove();
 $("#submit-btn").attr("disabled", "disabled");
 var formData = new FormData(this);

    $.ajax({
    type: "post",
    // data: $(this).serialize(),
    data: formData,
    url: $(this).attr("action"),
    contentType: false,
    cache: false,
    processData:false,
    dataType: "json",
    success: function (response) {
        // $("#submit-btn span").remove();
        $("#submit-btn").removeAttr("disabled");
        if (response.status) {
                    $("#result-response").html("");
                    $("#result-response").css("color", "green");
                    $("#result-response").html(response.message);
                    $("#result-response").show();
                
                    var patients = ' <option value="">Select</option>';
                    $.each(response.patients, function (i, patient) { 
            //             var option = $("<option>")
            // .val(patient.id)
            // .text(patient.name);
            if (patient.id === response.user_id) {
                     
                        var sel =' <option value="'+patient.id+'" selected>'+patient.name+'</option>';
            }
            else{
                var sel =' <option value="'+patient.id+'">'+patient.name+'</option>';
            }
                   patients += sel;
                  
                });
           
                    setTimeout(function () {
                        $("#newPatient").fadeOut();
                        $('#newPatient').modal('hide');
                    


                        $('#user_id').html(patients);
                        $('#user_id').select2();
                        $("#name").val("");
                        $("#cnic").val("");
                        $("#phone").val("");

                        // $("#age").val("");
                        // location.reload();
                        // $(".modal-body").empty();
                        $("#result-response").html("");
                        return;
                    }, 3000);
                  
                      
        }
       
    },
    error: function (jqXHR, exception) {
      
        // $("#submit-btn span").remove();
        $("#submit-btn").removeAttr("disabled");
        $("#result-response").html("");
        $("#result-response").css("color", "red");
        $("#result-response").show();
        // $("#login-response").show();
        // $(".login-response").css("color", "red");
        $.each(jqXHR.responseJSON, function (key, item) {
            $("#result-response").append("<span>" + item + "</span><br>");
        });
        $("#result-response").focus();
        // $('html, body').animate({
        //             scrollTop: $('#result-response').offset().top
        // }, 1000); 
        setTimeout(function () {
            $("#result-response").html("");
        }, 3000);
    },
});
});







$("#newprocedureForm").submit(function (e) {
    e.preventDefault();
    var attributeValue =  $("#submit-btn").attr('disabled');
if (attributeValue === "disabled") {
    return;
}
//  $("#submit-btn span").remove();
 $("#submit-btn").attr("disabled", "disabled");
 var formData = new FormData(this);

    $.ajax({
    type: "post",
    // data: $(this).serialize(),
    data: formData,
    url: $(this).attr("action"),
    contentType: false,
    cache: false,
    processData:false,
    dataType: "json",
    success: function (response) {
        // $("#submit-btn span").remove();
        $("#submit-btn").removeAttr("disabled");
        if (response.status) {
                    $("#result-response2").html("");
                    $("#result-response2").css("color", "green");
                    $("#result-response2").html(response.message);
                    $("#result-response2").show();
                var data_check =    $("#data_id_count").val();
            
                    var procedures = ' <option value="">Select</option>';
                    $.each(response.procedures, function (i, procedure) { 
                        // var sel =' <option value="'+procedure.id+'" selected>'+procedure.name+'</option>';
            if (procedure.id === response.procedure_id) {
                     
                        var sel =' <option value="'+procedure.id+'" selected>'+procedure.name+'</option>';
            }
            else{
                var sel =' <option value="'+procedure.id+'">'+procedure.name+'</option>';
            }
                   procedures += sel;
                  
                });




                // var procedures2 = ' <option value="">Select</option>';
                //     $.each(response.procedures, function (i, procedure) { 
                //         var sel =' <option value="'+procedure.id+'">'+procedure.name+'</option>';
                //    procedures2 += sel;
                  
                // });

           
                    setTimeout(function () {
                        $("#newProcedure").fadeOut();
                        $('#newProcedure').modal('hide');
                        // $('#procedure_id_'+data_check).html(procedures);
                        $('.procedure_id').html(procedures);
                        $('.price').val(response.procedure_price);
                        $('.quantity').prop('disabled', false);
                            $('.quantity').val(1);
                            $('.quantity').trigger('change');
                        // $('.procedure_id').select2();
                        $("#procedure_name").val("");
                        $("#price").val("");
                        $("#doctor_share").val("");
                        $("#uom_id").val("");
                        $("#category_id").val("");
                        // $("#age").val("");
                        // location.reload();
                        // $(".modal-body").empty();
                        $("#result-response2").html("");
                        return;
                    }, 3000);
                  
                      
        }
       
    },
    error: function (jqXHR, exception) {
      
        // $("#submit-btn span").remove();
        $("#submit-btn").removeAttr("disabled");
        $("#result-response2").html("");
        $("#result-response2").css("color", "red");
        $("#result-response2").show();
        // $("#login-response").show();
        // $(".login-response").css("color", "red");
        $.each(jqXHR.responseJSON, function (key, item) {
            $("#result-response2").append("<span>" + item + "</span><br>");
        });
        $("#result-response2").focus();
        // $('html, body').animate({
        //             scrollTop: $('#result-response').offset().top
        // }, 1000); 
        setTimeout(function () {
            $("#result-response2").html("");
        }, 3000);
    },
});
});


$(document).on('change', '#date_of_birth', function(e){
    e.preventDefault();
  var date=$(this).val();
 
  $.ajax({
               type: "POST",
               dataType: "JSON",
               headers: {
                  'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
              },
              url: '/get-age-from-date',
              data:{date:date},

              success: function (response) {
                $('#age').val(response.age);        
           }  
       }); 
});




$(document).on('change', '#age', function(e){
    e.preventDefault();
  var age = parseInt($(this).val());
  if(age < 0){
    age  = 0;
  }

  var currentDate = new Date();
  var birthDate = new Date(currentDate.getFullYear() - age, currentDate.getMonth(), currentDate.getDate());
  var formattedBirthDate = birthDate.toLocaleDateString();
  var parts = formattedBirthDate.split('/'); // Split the date into parts (day, month, year)
  var formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0]; // Rearrange and format the date
//   alert("Your date of birth is: " + formattedDate);
  $('#date_of_birth').val(formattedDate);    

});


</script>

    <script src="{{ asset('assets/js/custom/invoice.js') }}"></script>
@endpush
