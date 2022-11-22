@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @can('procedure-create')
                        <h3><a href="{{ route('procedure-create') }}" class="btn btn-outline btn-info">+ @lang('Add Procedure')</a>
                            <span class="pull-right"></span>
                        </h3>
                    @endcan
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">@lang('Dashboard')</a></li>
                        <li class="breadcrumb-item active">@lang('Procedure List')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>@lang('Procedure List')</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Name')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('UOM')</th>
                                <th>@lang('Category Procedure')</th>
                                <th>@lang('Doctor Share')</th>
                                <th data-orderable="false">@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $uoms)
                            @if($uoms->category)
                                <tr>
                                    <td>{{ $uoms->id }}</td>
                                    <td>{{ $uoms->name }}</td>
                                    <td>{{ $uoms->price }}</td>
                                    <td>{{ $uoms->uom->name }}</td>
                                    <td>{{ $uoms->category->name }}</td>
                                    <td>{{ $uoms->doctor_share }}</td>
                                    <td>
                                        {{-- <a href="{{ route('inventory-category.show', $uoms) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp; --}}
                                       
                                        @can('procedure-update')
                                        <a href="{{ route('procedure-edit',$uoms->id)}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                      @endcan
                                      @can('procedure-delete')
                                            <a href="#" data-href="{{ route('procedure-delete', $uoms->id) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                        @endcan
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                    {{-- {{ $Category->withQueryString()->links() }} --}}
                </div>
            </div>
        </div>
    </div>
    @include('layouts.uom_delete_modal')
@endsection
