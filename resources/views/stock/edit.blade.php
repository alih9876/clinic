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
                            
                            <a href="{{ route('stock.index',$inventory_id) }}">Hospital Stocks</a></li>
                        <li class="breadcrumb-item active">Edit Stock</li>
                    
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Stock</h3>
                </div>
                <div class="card-body">
                   
                    {{-- <form id="departmentForm" class="form-material form-horizontal" action="{{ route('hospital-departments.update', $hospitalDepartment) }}" method="POST" enctype="multipart/form-data"> --}}
                    <form id="stockForm" class="form-material form-horizontal" action="{{ route('stock.update',['id'=>$id,'inventory_id'=>$inventory_id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <input type="hidden" id="old_quantity" name="old_quantity" value="{{$stock->quantity}}" class="form-control">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="quantity">Quantity <b class="ambitious-crimson">*</b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="quantity" name="quantity" value="{{ old('quantity',$stock->quantity) }}" class="form-control @error('quantity') is-invalid @enderror" placeholder="Quantity" required>
                                        @error('quantity')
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
                                    <label for="price">Price <b class="ambitious-crimson">*</b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="price" name="price" value="{{ old('price',$stock->price) }}" class="form-control @error('price') is-invalid @enderror" placeholder="Price" required>
                                        @error('quantity')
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
                                    <label for="sale_price">Sale Price <b class="ambitious-crimson">*</b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="sale_price" name="sale_price" value="{{ old('sale_price',$stock->sale_price) }}" class="form-control @error('sale_price') is-invalid @enderror" placeholder="Sale Price" required>
                                        @error('quantity')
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
                        <label for="price">Unit of Measurement:</label>
                        @if($data->uom != null)
                        <h4>{{$data->uom->name}}</h4>
                        @else
                        <h4>{{"Not Set"}}</h4>
                        @endif
                        </div>
                    </div>
                </div>
                

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="date">Date <b class="ambitious-crimson">*</b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="date" id="date" name="date" value="{{ old('date',$stock->date) }}" class="form-control @error('date') is-invalid @enderror" placeholder="Date" required>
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
                                                
                                
          <input type="submit" value="Update" class="btn btn-outline btn-info btn-lg"/> 
         
          
          <a href="{{ route('stock.index',$inventory_id) }}" class="btn btn-outline btn-warning btn-lg">@lang('Cancel')</a>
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
