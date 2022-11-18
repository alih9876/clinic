@extends('layouts.layout')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('patient-details.index') }}">@lang('Patient')</a></li>
                    <li class="breadcrumb-item active">@lang('Patient Info')</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-md-3">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle" src="{{ $patientDetail->photo_url }}" alt="" />
                </div>
                <h3 class="profile-username text-center">{{ $patientDetail->name }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Patient Info')</h3>
                @can('patient-detail-update')
                    <div class="card-tools">
                        <a href="{{ route('patient-details.edit', $patientDetail) }}" class="btn btn-info">@lang('Edit')</a>
                    </div>
                @endcan
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name">@lang('Name')</label>
                            <p>{{ $patientDetail->name }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="email">@lang('Email')</label>
                            <p>{{ $patientDetail->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="phone">@lang('Phone')</label>
                            <p>{{ $patientDetail->phone }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="gender">@lang('Gender')</label>
                            <p>{{ ucfirst($patientDetail->gender) }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="blood_group">@lang('Blood Group')</label>
                            <p>{{ $patientDetail->blood_group }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="date_of_birth">@lang('Date of Birth')</label>
                            <p>{{ $patientDetail->date_of_birth }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="address">@lang('Address')</label>
                            <p>{!! $patientDetail->address !!}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">@lang('Status')</label>
                            <p>
                                @if($patientDetail->status == 1)
                                    <span class="badge badge-pill badge-success">@lang('Active')</span>
                                @else
                                    <span class="badge badge-pill badge-danger">@lang('Inactive')</span>
                                @endif
                            </p>
                        </div>
                       
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="cnic">@lang('Cnic')</label>
                            <p>{{ $patientDetail->cnic }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Appointments')</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="laravel_datatable_appointments">
                    <thead>
                        <tr>
                            <th>@lang('ID')</th>
                            <th>@lang('Doctor')</th>
                      
                            <th>@lang('Appointment Date')</th> 
                            <th>@lang('Appointment Time')</th>
                            <th data-orderable="false">@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @foreach ($patientappointments as $patientAppointment)
                        @if(isset($patientAppointment->patient))
                        
                            <tr>
                                <td>{{ $patientAppointment->id }}</td>
                                <td>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</td>
                                
                                {{-- <td>{{ isset($patientAppointment->patient) ? $patientAppointment->patient->name : ''}}</td> --}}
                                
                                <td>{{ date($companySettings->date_format, strtotime($patientAppointment->appointment_date)) }}</td>
                                <td>{{ $patientAppointment->start_time . ' - ' . $patientAppointment->end_time }}</td>
                                <td>

                                    @can('patient-appointment-read')
                                    <a href="{{ route('patient-appointments.show', $patientAppointment) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                    @endcan
                                    {{-- <a href="{{ route('print', [ $patientAppointment->id]) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('print')"><i class="fa fa-print ambitious-padding-btn"></i></a>&nbsp;&nbsp; --}}

                                 
                                                                 {{-- @endif --}}
                                </td>
                            </tr>
                            @endif
                        @endforeach
                        
                    </tbody>
                </table>
            </div>
        </div>


        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Invoices')</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="laravel_datatable">
                    <thead>
                        <tr>
                            <th>@lang('ID')</th>
                         
                            <th>@lang('Date')</th>
                            <th>@lang('Grand Total')</th>
                            <th>@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patientinvoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                {{-- <td>{{ $invoice->paidpayments }}</td> --}}
                              
                                <td> {{ date($companySettings->date_format ?? 'Y-m-d', strtotime($invoice->invoice_date)) }}</td>
                                <td>{{ $invoice->grand_total }}</td>
                                <td>
                                    @can('invoice-read')
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('View')"><i class="fa fa-eye ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                    @endcan
                                    @can('invoice-update')
                                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Edit')"><i class="fa fa-edit ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                    @endcan
                                    @can('invoice-delete')
                                        <a href="#" data-href="{{ route('invoices.destroy', $invoice) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="modal" data-target="#myModal" title="@lang('Delete')"><i class="fa fa-trash ambitious-padding-btn"></i></a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </table>
            </div>
        </div>



        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('FollowUp Date')</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="laravel_datatable_followup">
                    <thead>
                        <tr>
                            <th>@lang('ID')</th>
                            <th>@lang('Doctor')</th>
                      
                            <th>@lang('Followup Date')</th> 
                            {{-- <th>@lang('Appointment Time')</th> --}}
                            <th data-orderable="false">@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @foreach ($patientappointments as $patientAppointment)
                        @if(isset($patientAppointment->patient))
                        @if(isset($patientAppointment->followup_date))
                            <tr>
                                <td>{{ $patientAppointment->id }}</td>
                                <td>{{ isset($patientAppointment->doctor) ? $patientAppointment->doctor->name : '' }}</td>
                                
                                {{-- <td>{{ isset($patientAppointment->patient) ? $patientAppointment->patient->name : ''}}</td> --}}
                                
                                <td>{{ $patientAppointment->followup_date }}</td>
                                {{-- <td>{{ $patientAppointment->start_time . ' - ' . $patientAppointment->end_time }}</td> --}}
                                <td>

                                    @can('patient-appointment-read')
                                    <a href="{{ route('followup-appointments.create', $patientAppointment->id) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('Create Appointment')"><i class="fa fa-plus-circle ambitious-padding-btn"></i></a>&nbsp;&nbsp;
                                    @endcan
                                    {{-- <a href="{{ route('print', [ $patientAppointment->id]) }}" class="btn btn-info btn-outline btn-circle btn-lg" data-toggle="tooltip" title="@lang('print')"><i class="fa fa-print ambitious-padding-btn"></i></a>&nbsp;&nbsp; --}}

                                 
                                                                 {{-- @endif --}}
                                </td>
                            </tr>
                            @endif
                            @endif
                        @endforeach
                        
                    </tbody>
                </table>
            </div>
        </div>


    </div>
</div>
@endsection
