@extends('layouts.layout')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @can('inventory-allotment-create')
                        <h3><a href="{{ route('inventory-allotment.create') }}" class="btn btn-outline btn-info">+ @lang('Add Allotment')</a>
                            <span class="pull-right"></span>
                        </h3>
                    @endcan
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">@lang('Dashboard')</a></li>
                        <li class="breadcrumb-item active">@lang('Inventory Allotment List')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>@lang('Allotment List')</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="laravel_datatable">
                        <thead>
                            
                            <tr>
                                <th>@lang('ID')</th>
                                <th>@lang('Inventory')</th>
                                <th>@lang('Doctor')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Location')</th>
                                <th>@lang('Date')</th>
                                {{-- <th>@lang('assignto')</th> --}}


                                {{-- <th>@lang('Status')</th> --}}
                                <th data-orderable="false">@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventoryallotments as $Inventory)
                            @if($Inventory->inventory != null)
                            @if($Inventory->doctor != null)
                                <tr>
                                    <td>{{ $Inventory->id }}</td>
                                    <td>{{ $Inventory->inventory->name}}</td>
                                    <td>{{ $Inventory->doctor->user->name }}</td>
                                    <td>{{ $Inventory->quantity }}</td>
                                    <td>{{ $Inventory->location }}</td>
                                    <td>{{ $Inventory->date }}</td>
                                    {{-- <td>{{ $Inventory->category->name }}</td> --}}
                                    <td>
                                        @can('inventory-allotment-read')
                                        <a href="{{ route('inventory-allotment.show', $Inventory) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                        @endcan
                                        @can('inventory-allotment-edit')
                                            <a href="{{ route('inventory-allotment.edit',$Inventory)}}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                            @endcan
                                            @can('inventory-allotment-delete')
                                            <a href="#" data-href="{{ route('inventory-allotment.destroy',$Inventory) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                       @endcan
                                    </td>
                                </tr>
                                @endif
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
