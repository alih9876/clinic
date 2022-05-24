<table class="table table-striped" id="laravel_datatable">
    <thead>
        <tr>
            <th>@lang('ID')</th>
            <th>@lang('Doctor Name')</th>
            <th>@lang('Patient Name')</th>
            <th>@lang('Appointment time')</th>
            <th>@lang('Date')</th>
            <th>@lang('Problem')</th>
            <th>@lang('Phone')</th>
            <th>@lang('Gender')</th>
            <th>@lang('Payment')</th>
            <th>@lang('Address')</th>


        </tr>
    </thead>
    <tbody>
        @foreach ($appointments as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                <td>{{ $appointment->doctor->name }}</td>
                <td>{{ $appointment->name }}</td>
                <td>{{$appointment->start_time . ' - ' . $appointment->end_time  }}</td>
                 <td>{{ $appointment->appointment_date }}</td>
                <td>{{ $appointment->problem }}</td>
                <td>{{ $appointment->user->phone }}</td>
                <td>{{ $appointment->user->gender }}</td>
                <td>{{ $appointment->payment }}</td>
                <td>{{ $appointment->user->address }}</td>

               
            </tr>
        @endforeach
    </tbody>
</table>
