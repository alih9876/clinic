@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @can('inventory-create')
                        <h3><a href="{{ route('hospital-inventory.create') }}" class="btn btn-outline btn-info">+ @lang('Add Inventory')</a>
                            <span class="pull-right"></span>
                        </h3>
                    @endcan
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">@lang('Dashboard')</a></li>
                        <li class="breadcrumb-item active">@lang('Inventory List')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>@lang('Inventory List')</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Name')</th>
                                <th>Type</th>
                                <th>Unit Of Measurement</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Category')</th>
                                {{-- <th>@lang('location')</th> --}}
                                {{-- <th>@lang('assignto')</th> --}}


                                {{-- <th>@lang('Status')</th> --}}
                                <th data-orderable="false">@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hospitalInventorys as $Inventory)
                            @if ( $Inventory->category != null)
                                <tr>
                                    <td>{{ $Inventory->id }}</td>
                                    <td>{{ $Inventory->name }}</td>
                                    <td>{{ $Inventory->type }}</td>
                                    @if ( $Inventory->uom != null)
                                    <td>{{ $Inventory->uom->name }}</td>
                                    @else
                                    <td>{{""}}</td>
                                    @endif
                                    <td><a href="{{ route('stock.index',$Inventory->id)}}"><?php echo ucwords($Inventory->quantity) ; ?></a></td>
                                    <td>{{ $Inventory->category->name }}</td>
                                    <td>

                                        @can('inventory-read')
                                        <a href="{{ route('hospital-inventory.show', $Inventory) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                        @endcan
                                        @can('inventory-edit')
                                            <a href="{{ route('hospital-inventory.edit',$Inventory)}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                            @endcan
                                            @can('inventory-delete')
                                            <a href="#" data-href="{{ route('hospital-inventory.destroy', $Inventory) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                       @endcan
                                    </td>
                                </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                    {{-- {{ $hospitalInventorys->withQueryString()->links() }} --}}
                </div>
                
            </div>
        </div>
    </div>
@include('layouts.delete_modal')
@endsection
