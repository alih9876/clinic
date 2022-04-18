@extends('layouts.layout')
@section('one_page_css')
    <link href="{{ asset('assets/css/quill.snow.css') }}" rel="stylesheet">
@endsection
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('inventory-allotment.index') }}">@lang('inventory allotment')</a></li>
                        <li class="breadcrumb-item active">@lang('inventory allotment')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('inventory allotment')</h3>
                    @can('hospital-department-update')
                        <div class="card-tools">
                            {{-- <a href="{{ route('hospital-inventory.edit', $hospitalInventorys) }}" class="btn btn-info">@lang('Edit')</a> --}}
                        </div>
                    @endcan
                </div>
                <div class="card-body">
                   <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('inventory_name')</label>
                                <div class="col-md-12">
                                    {!! $inventoryAllotment->inventory->name !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('doctor_id')</label>
                                <div class="col-md-12">
                                    {!! $inventoryAllotment->doctor_id !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="name">@lang('location')</label>
                                <div class="form-group input-group mb-3">
                                    {!! $inventoryAllotment->location !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('quantity')</label>
                                <div class="col-md-12">
                                    
                                    {!! $inventoryAllotment->quantity !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('date')</label>
                                <div class="col-md-12">
                                    {!! $inventoryAllotment->date !!}
                                </div>
                            </div>
                        </div>
                    </div>
                  
                   
                </div>
            </div>
        </div>
    </div>
@endsection
