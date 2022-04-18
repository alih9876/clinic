@extends('layouts.layout')
@section('one_page_css')
    <link href="{{ asset('assets/css/quill.snow.css') }}" rel="stylesheet">
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            
                            <a href="{{ route('hospital-departments.index') }}">@lang('Hospital Inventory')</a></li>
                        <li class="breadcrumb-item active">@lang('Edit Department')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Edit Department')</h3>
                </div>
                <div class="card-body">
                    {{-- <form id="departmentForm" class="form-material form-horizontal" action="{{ route('hospital-departments.update', $hospitalDepartment) }}" method="POST" enctype="multipart/form-data"> --}}
                    <form id="departmentForm" class="form-material form-horizontal" action="{{ route('inventory-allotment.update',$inventoryAllotment) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('inventory_name') <b class="ambitious-crimson"></b></label>
                                    <select name="inventory_id" id="category_id" class="form-control select2 custom-width-100 generate_report_template @error('patient_id') is-invalid @enderror" required>
                                        {{-- <option value="">--@lang('Select')--</option> --}}
                                       @foreach ($pick as $row)
                                       <option @if($inventoryAllotment->inventory->name==$row->id) selected @endif value="{{$row->id}} ">{{$row->name}}</option>
                                           
                                       @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('doctor_id') <b class="ambitious-crimson"></b></label>
                                    <select name="doctor_id" id="category_id" class="form-control select2 custom-width-100 generate_report_template @error('patient_id') is-invalid @enderror" required>
                                        {{-- <option value="">--@lang('Select')--</option> --}}
                                       @foreach ($data as $row)
                                       <option @if($inventoryAllotment->doctor_id==$row->id) selected @endif value="{{$row->id}} ">{{$row->user->name}}</option>
                                           
                                       @endforeach
                                       
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('location') <b class="ambitious-crimson"></b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="name" name="location" value="{{ old('name', $inventoryAllotment->location) }}" class="form-control @error('name') is-invalid @enderror" placeholder="@lang('Inventory Name')" required>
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
                                    <label for="name">@lang('Quantity') <b class="ambitious-crimson"></b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="name" name="quantity" value="{{ old('name', $inventoryAllotment->quantity) }}" class="form-control @error('name') is-invalid @enderror" placeholder="@lang('Inventory Name')" required>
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
                                    <label for="date">@lang('Date')</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                        </div>
                                        <input type="text" name="date" id="date" class="form-control flatpickr @error('date') is-invalid @enderror" placeholder="@lang('Date')"value="{{ old('name', $inventoryAllotment->date) }}">
                                        @error('date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                     
                       
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 col-form-label"></label>
                                    <div class="col-md-8">
                                                
                                
          <input type="submit" value="@lang('Submit')" class="btn btn-outline btn-info btn-lg"/> 
         
          
          <a href="{{ route('hospital-inventory.index') }}" class="btn btn-outline btn-warning btn-lg">@lang('Cancel')</a>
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
    <script src="{{ asset('assets/js/quill.js') }}"></script>
    <script src="{{ asset('assets/js/custom/hospital-department/create.js') }}"></script>
@endpush
