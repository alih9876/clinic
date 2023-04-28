@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                     @can('stock-create')
                        <h3><a href="{{ route('stock.create',$inventory_id) }}" class="btn btn-outline btn-info">Add Stock</a>
                            <span class="pull-right"></span>
                        </h3>
                     @endcan
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">@lang('Dashboard')</a></li>
                        <li class="breadcrumb-item active">Stock List</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Stock List/{{$data->name}}</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Quantity')</th>
                                <th>Price</th>
                                <th>Cost</th>
                                <th>Sale Price</th>
                                {{-- <th>Inventory</th> --}}
                                <th>Date</th>
                                {{-- <th>@lang('location')</th> --}}
                                {{-- <th>@lang('assignto')</th> --}}


                                {{-- <th>@lang('Status')</th> --}}
                                <th data-orderable="false">@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stocks as $stock)
                         
                                <tr>
                                    <td>{{ $stock->id }}</td>
                                    <td>{{ $stock->quantity }}</td>
                                    <td>{{ $stock->price }}</td>
                                    <td>{{ $stock->cost }}</td>
                                    <td>{{ $stock->sale_price }}</td>
                                    {{-- @if ( $stock->inventory != null)
                                    <td>{{ $stock->inventory->name }}</td>
                                    @endif --}}
                                    <td>{{ $stock->date }}</td>
                                   
                                    <td>
                                        {{-- <a href="{{ route('hospital-inventory.show', $Inventory) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp; --}}
                                        
                                        @can('stock-update')
                                            <a href="{{ route('stock.edit',['id'=>$stock->id,'inventory_id'=>$stock->inventory->id])}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                            @endcan
                                            {{-- @can('stock-delete') --}}
                                            @can('stock-delete')
                                            <a href="#" data-href="{{ route('stock.destroy', ['id'=>$stock->id,'inventory_id'=>$stock->inventory->id]) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                            @endcan
                                            {{-- @endcan --}}
                                    </td>
                                </tr>
                        
                            @endforeach
                        </tbody>
                    </table>
                    {{-- {{ $hospitalInventorys->withQueryString()->links() }} --}}
                </div>
                
            </div>
        </div>
    </div>
@include('layouts.stock_delete_modal')
@endsection
