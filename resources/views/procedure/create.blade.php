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
                            <a href="{{ route('hospital-departments.index') }}">@lang('Procedure ')</a></li>
                        <li class="breadcrumb-item active">@lang('Procedure Create')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Add Procedure')</h3>
                </div>
                <div class="card-body">
                    <form id="departmentForm" class="form-material form-horizontal" action="{{ route('procedure-store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">@lang('Procedure') <b class="ambitious-crimson">*</b></label>
                                    <div class="form-group input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                        </div>
                                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="@lang('Procedure Name')" required>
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
                                <label for="name">@lang('Price') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    </div>
                                    <input type="text" id="price" name="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" placeholder="@lang('Price')" required>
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
                                <label for="name">@lang('Doctor Share') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    </div>
                                    <input type="text" id="doctor_share" name="doctor_share" value="{{ old('doctor_share') }}" class="form-control @error('doctor_share') is-invalid @enderror" placeholder="@lang('Doctor Share')" required>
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
                                <label for="name">@lang('UOM')<b class="ambitious-crimson">*</b></label>

                                <select name="uom_id" id="uom_id" class="form-control  custom-width-100 generate_report_template @error('uom_id') is-invalid @enderror" required>
                                    <option value="">--@lang('Select UOM')--</option>
                                   @foreach ($Uom as $row)
                                   <option value="{{$row->id}} ">{{$row->name}}</option>
                                       
                                   @endforeach
                                   
                                </select>

                               
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">@lang('Category') <b class="ambitious-crimson">*</b></label>

                                <select name="category_id" id="category_id" class="form-control  custom-width-100 generate_report_template @error('category_id') is-invalid @enderror" required>
                                    <option value="">--@lang('Select Category')--</option>
                                   @foreach ($procedureCategory as $row)
                                   <option value="{{$row->id}} ">{{$row->name}}</option>
                                       
                                   @endforeach
                                   
                                </select>

                               
                            </div>
                        </div>
                    </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 col-form-label"></label>
                                    <div class="col-md-8">
                                        <input type="submit" value="@lang('Submit')" class="btn btn-outline btn-info btn-lg"/>
                                        <a href="{{ route('uom-index') }}" class="btn btn-outline btn-warning btn-lg">@lang('Cancel')</a>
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
