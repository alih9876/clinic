$(document).ready(function() {
$('.mr_no').hide();
$('#record_check').hide();

$("input[type=radio]").on("change", function() {
    //check if radio is checked and value of checked one is `others`
    ($(this).val() == "0") ? $(".mr_no").show(): $(".mr_no").hide()

    if($(this).val() == "1"){
        $('#name').val('');
        $('#cnic').val('');
        $('#age').val('');
        $('#blood_group').val('');
        $('#phone').val('');
        $('#gender').val('');
        $('#address').val('');
        $('#record_check').hide();
    }
  })



//   $(document).on('keyup', '#mr_no', function () {
    $('#mr_no').keydown(function (e){
        if (e.keyCode == 13) {
    var val = $(this).val();
    // alert(val);
     $.ajax({
              type: "post",
              dataType: 'JSON',
              url: '/patientdata',
              headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
              data: {
                // "_token": "{{ csrf_token() }}",
              mr_no: val,
            },
              
  
              success: function (data) {
                
                  $('#name').val(data.name);
                  $('#cnic').val(data.cnic);
                  $('#age').val(data.age);
                  $('#blood_group').val(data.blood_group);
                  $('#phone').val(data.phone);
                  $('#gender').val(data.gender);
                  $('#address').val(data.address);
                  $('#record_check').hide();
              },
              error: function(data) {
                $('#name').val('');
                $('#cnic').val('');
                $('#age').val('');
                $('#blood_group').val('');
                $('#phone').val('');
                $('#gender').val('');
                $('#address').val('');
                $('#record_check').html("No Record Found!!!");
                $('#record_check').show();
                // console.log('An error occurred.');
                // console.log(xhr);
              }
          });
        }
  })

    // "use strict";
    $(document).on('change', '#doctor_id, #appointment_date', function() {
        let userId = $('#doctor_id').val();
        let appointmentDate = $('#appointment_date').val();
        let siteUrl = $('meta[name="site-url"]').attr('content');
        let url = siteUrl + '/patient-appointments/get-schedule/doctorwise';
        if (userId && appointmentDate)
            $.get(url, {userId, appointmentDate},function(data, status){
                $('#appointment_slot').html(data);
            });
    });

    // $(document).on('change', '#doctor_id', function() {
    //     let userId = $('#doctor_id').val();
        
    //     let siteUrl = $('meta[name="site-url"]').attr('content');
    //     console.log(siteUrl);
    //     let url = siteUrl + '/patient-appointments/get-schedule';
    //     if (userId)
    //         $.get(url, {userId},function(data, status){
    //             $('.appointment_flatpickr').html(data);
    //         });
    // });

    $(document).on('change', '#doctor_id', function () {
        let id = $(this).find(':selected').val();
         
         $.ajax({
                  method: "GET",
                  url: '/get-schedule',
                  data: {
                      id: id,
                  },
      
                  success: function (data) {
      

                    
                        $(".appointment_pickr").flatpickr({
                            "enable": [
                             
                        function(date) {
                var allday;
                            // $.each(data, function (key, data) {
                                if(allday= jQuery.inArray(date.getDay(), data)!== -1){
                            // return (date.getDay() === data);}
                            return (allday);    
                            
                        }
                      
                        }
                    
                    ],
                    
                        });
                
                  }
              });
      })

});
