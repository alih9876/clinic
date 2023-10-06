$(document).ready(function() {
    "use strict";
    $(document).on('click', '#header-logout', function () {
        event.preventDefault();
        $('#logout-form').submit();
    });

    $('#newPatient').on('hidden.bs.modal', function () {
        if ($(this).is(':visible')) {
            console.log("show modal")
            $('.modal-backdrop').show();
         }else{
             console.log("hidden modal");
             $('.modal-backdrop').remove();
         }
    });
});
