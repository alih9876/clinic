$(document).ready(function() {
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
