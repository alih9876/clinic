@extends('layouts.layout')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6"></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('patient-appointments.index') }}">@lang('Patient Appointment')</a></li>
                    <li class="breadcrumb-item active">@lang('Add Patient Appointment')</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('Add Patient Appointment')</h3>
            </div>
            <div class="card-body">
                <form id="scheduleForm" class="form-material form-horizontal" action="{{ route('patient-appointments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf


                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">@lang('Patient') <b class="ambitious-crimson">*</b></label>
                                {{-- <div class="form-group input-group mb-3"> --}}

                                    <!-- Group of default radios - option 1 -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="check" id="check1" value="1" checked>
                                        <label class="form-check-label" style="margin-left: 20px" for="check1">
                                          New
                                        </label>
                                      </div>
                                      <div class="form-check">
                                        <input class="form-check-input" type="radio" name="check" id="check2" value="0" >
                                        <label class="form-check-label" style="margin-left: 20px" for="check2">
                                          Existing
                                        </label>
                                      </div>  
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="followup_id" name="followup_id" value="{{$id}}" class="form-control"  >
                    <div class="row mr_no" >
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">@lang('MR_No/CNIC') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    </div>
                                    <input type="text" id="mr_no" name="mr_no" style=" text-transform: uppercase;" value="{{ old('mr_no') }}" class="form-control @error('mr_no') is-invalid @enderror" placeholder="@lang('mr_no/CNIC')" >
                                    
                                    @error('mr_no')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div> --}}
                        <p  id="record_check"  style=" text-transform: uppercase;" value="" class="text-danger">
                        
                    {{-- </div> --}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">@lang('Name') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    </div>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="@lang('Name')" required>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cnic">@lang('Cnic') <b class="ambitious-crimson"></b></label>
                                <div class="input-group mb-3">
                                  
                                    <input type="text" id="cnic" name="cnic" value="{{ old('cnic') }}" class="form-control @error('cnic') is-invalid @enderror" placeholder="@lang('Cnic')">
                                    @error('cnic')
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
                                {{-- <label for="date_of_birth">@lang('Date of Birth')</label> --}}
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="text" name="date_of_birth" id="date_of_birth" class="form-control flatpickr @error('date_of_birth') is-invalid @enderror" placeholder="@lang('Date of Birth')" value="{{ old('date_of_birth') }}"><b class="ambitious-crimson"> </b>
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <label for="date_of_birth" style="margin-right: 10px">@lang('OR')</label>
                                    <label style="margin-right: 10px">@lang('Age:')</label>
                                    <input  style="margin-right: 10px" type="number" id="age" name="age" value="{{ old('age') }}" class="form-control @error('age') is-invalid @enderror">
                                    {{-- <label style="margin-right: 10px">@lang('Y')</label> --}}
                                   
                                </div>
                                <div id="error-div">

                                </div>
                            </div>
                        </div>
            
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="blood_group">@lang('Blood Group')</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-heartbeat"></i></span>
                                    </div>
                                    <select name="blood_group" class="form-control @error('gender') is-invalid @enderror" id="blood_group">
                                        <option value="">--@lang('Select')--</option>
                                        <option value="A+" {{ old('blood_group') === 'A+' ? 'selected' : '' }}>A+</option>
                                        <option value="A-" {{ old('blood_group') === 'A-' ? 'selected' : '' }}>A-</option>
                                        <option value="B+" {{ old('blood_group') === 'B+' ? 'selected' : '' }}>B+</option>
                                        <option value="B-" {{ old('blood_group') === 'B-' ? 'selected' : '' }}>B-</option>
                                        <option value="O+" {{ old('blood_group') === 'O+' ? 'selected' : '' }}>O+</option>
                                        <option value="O-" {{ old('blood_group') === 'O-' ? 'selected' : '' }}>O-</option>
                                        <option value="AB+" {{ old('blood_group') === 'AB+' ? 'selected' : '' }}>AB+</option>
                                        <option value="AB-" {{ old('blood_group') === 'AB-' ? 'selected' : '' }}>AB-</option>
                                    </select>
                                    @error('blood_group')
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
                                <label for="phone">@lang('Phone')</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="@lang('Phone')">
                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gender">@lang('Gender')</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    </div>
                                    <select name="gender" class="form-control @error('gender') is-invalid @enderror" id="gender">
                                        <option value="">--@lang('Select')--</option>
                                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>@lang('Male')</option>
                                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>@lang('Female')</option>
                                    </select>
                                    @error('gender')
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
                                <label for="doctor_id">@lang('Select Doctor') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <select name="doctor_id" class="form-control select2 @error('doctor_id') is-invalid @enderror" id="doctor_id" required>
                                        <option value="">--@lang('Select')--</option>
                                        @foreach ($doctors as $doctor)
                                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('doctor_id')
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
                                <label for="name">@lang('payment') </b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-signature"></i></span>
                                    </div>

                                   
                                    <input type="integer" id="name" name="payment" value="{{ old('payment') }}" class="payment form-control @error('payment') is-invalid @enderror" placeholder="@lang('payment')" required>
                                   
                                    @error('payment')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="email">@lang('Email') <b class="ambitious-crimson">*</b></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-at"></i></span>
                                    </div>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="@lang('Email')" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="appointment_date">@lang('Appointment Date') <b class="ambitious-crimson">*</b></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="text" name="appointment_date" id="appointment_date" class="form-control appointment_pickr @error('appointment_date') is-invalid @enderror" placeholder="@lang('Appointment Date')" value="<?php echo date('Y-m-d'); ?>">
                                    @error('appointment_date')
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
                                <label for="appointment_date">@lang('Followup Date') <b class="ambitious-crimson">*</b></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" name="followup_date" id="followup_date" class="form-control followup_pickr @error('followup_date') is-invalid @enderror" placeholder="@lang('Followup Date')" value="">
                                    @error('followup_date')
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
                                <label for="appointment_slot">@lang('Available Appointment Slots') <b class="ambitious-crimson">*</b></label>
                                <div class="form-group input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-clock"></i></span>
                                    </div>
                                    <select class="form-control @error('appointment_slot') is-invalid @enderror" name="appointment_slot" id="appointment_slot" required>
                                    </select>
                                    @error('appointment_slot')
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
                                <label for="status">@lang('Status') <b class="ambitious-crimson">*</b></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-bell"></i></span>
                                    </div>
                                    <select class="form-control ambitious-form-loading @error('status') is-invalid @enderror" required name="status" id="status">
                                        <option value="1" {{ old('status') === '1' ? 'selected' : '' }}>@lang('paid')</option>
                                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>@lang('Unpaid')</option>
                                    </select>
                                    @error('status')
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
                                <label for="name">@lang('Payment Mode') <b class="ambitious-crimson">*</b></label>
                                {{-- <div class="form-group input-group mb-3"> --}}

                                    <!-- Group of default radios - option 1 -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode1" value="Cash" checked>
                                        <label class="form-check-label" style="margin-left: 20px" for="payment_mode1">
                                          Cash
                                        </label>
                                      </div>
                                      <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode2" value="Card" >
                                        <label class="form-check-label" style="margin-left: 20px" for="payment_mode2">
                                          Card
                                        </label>
                                      </div>  

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_mode" id="payment_mode3" value="Online/Bank Transfer" >
                                        <label class="form-check-label" style="margin-left: 20px" for="payment_mode3">
                                          Online/Bank Transfer
                                        </label>
                                      </div>  

                            </div>
                        </div>
                    </div>



                    <div class="row"> <div class="col-md-12">
                        <div class="form-group">
                            <label for="address">@lang('Address')</label>
                            <div class="input-group mb-3">
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="4" placeholder="@lang('Address')">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div></div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="problem">@lang('Problem')</label>
                                <div class="input-group mb-3">
                                    <textarea name="problem" id="problem" class="form-control @error('problem') is-invalid @enderror" rows="4" placeholder="@lang('Problem')">{{ old('problem') }}</textarea>
                                    @error('problem')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-3 col-form-label"></label>
                        <div class="col-md-8">
                            <input type="submit" value="{{ __('Submit') }}" class="btn btn-outline btn-info btn-lg"/>
                            <a href="{{ route('patient-appointments.index') }}" class="btn btn-outline btn-warning btn-lg">{{ __('Cancel') }}</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('footer')
    <script src="{{ asset('assets/js/custom/patient-appointment.js') }}"></script>

    <script>


$(document).on('change', '#date_of_birth', function(e){
    e.preventDefault();
  var date=$(this).val();
 
  $.ajax({
               type: "POST",
               dataType: "JSON",
               headers: {
                  'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
              },
              url: '/get-age-from-date',
              data:{date:date},

              success: function (response) {
                $('#age').val(response.age);        
           }  
       }); 
});




$(document).on('change', '#age', function(e){
    e.preventDefault();
  var age = parseInt($(this).val());
  if(age < 0){
    age  = 0;
  }

  var currentDate = new Date();
  var birthDate = new Date(currentDate.getFullYear() - age, currentDate.getMonth(), currentDate.getDate());
  var formattedBirthDate = birthDate.toLocaleDateString();
  var parts = formattedBirthDate.split('/'); // Split the date into parts (day, month, year)
  var formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0]; // Rearrange and format the date
//   alert("Your date of birth is: " + formattedDate);
  $('#date_of_birth').val(formattedDate);    

});



        $(document).on('change', '#doctor_id', function () {
  var id = $(this).find(':selected').val();
   $.ajax({
            method: "GET",
            url: '/payment',
            data: {
                id: id,
            },

            success: function (data) {

                $('.payment').val(data);
            }
        });
})
    </script>
@endpush
