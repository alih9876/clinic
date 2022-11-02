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
                            <a href="{{ route('inventory-allotment.index') }}">@lang('Inventory Allotment')</a></li>
                        <li class="breadcrumb-item active">@lang('Inventory Allotment')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">@lang('Inventory Allotment')</h3>
                    @can('hospital-department-update')
                        <div class="card-tools">
                            {{-- <a href="{{ route('hospital-inventory.edit', $hospitalInventorys) }}" class="btn btn-info">@lang('Edit')</a> --}}
                        </div>
                    @endcan
                </div>
                <div class="card-body">
                   <div class="form-group">
                        <div class="row">
                            <div class="col-md-6 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('Inventory')</label>
                                <div class="col-md-6">
                                    {!! $inventoryAllotment->inventory->name !!}
                                </div>
                            </div>
                            <div class="col-md-6 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('Doctor')</label>
                                <div class="col-md-6">
                                    {!! $inventoryAllotment->doctor->user->name !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                         
                            <div class="col-md-6">
                                <label for="name">@lang('Location')</label>
                                <div class="form-group input-group mb-3">
                                    {!! $inventoryAllotment->location !!}
                                </div>
                            </div>
                            <div class="col-md-6 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('Quantity')</label>
                                <div class="col-md-6">
                                    
                                    {!! $inventoryAllotment->quantity !!}
                                </div>
                            </div>

                        </div>
                    </div>
                   
                  
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6 description_padding_left">
                                <label for="description" class="col-md-12 col-form-label">@lang('Date')</label>
                                <div class="col-md-6">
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
