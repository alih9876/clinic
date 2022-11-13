$(document).ready(function () {

   $('.procedure_id').hide();
   $('.in_id').hide();
    "use strict";
    let invoice = $('#invoice').html();
    var i = 0;
    let clearInvoice = $('meta[name="clear-invoice-html"]').attr('content');
    if(clearInvoice)
        $('#invoice').html('');

    $(document).on('click', '.m-add', function () {
        ++i;
        var account_name= $('.account_name').html();
        var procedures= $('.procedure_id').html();
        var inventories= $('.in_id').html();
        // alert(procedures);
       
        $('#invoice').append('<tr><td><select  id="account_name_'+i+'" data-id="'+i+'" name="account_name[]" class="form-control account_name" required>'+account_name+'</select></td> <td><select style="width: 80%" id="procedure_id_'+i+'" data-id="'+i+'" name="procedure_id[]" class="form-control custom-width-50 procedure_id procedure_id_'+i+'">'+procedures+'</select>  <select style="width: 80%" id="in_id_'+i+'" data-id="'+i+'" name="in_id[]" class="form-control custom-width-50 in_id in_id_'+i+'">'+inventories+'</select></td>  <td><input  id="quantity_'+i+'" type="number" step=".01" name="quantity[]" class="form-control quantity" value="" placeholder="Quantity" required></td> <td><input id="price_'+i+'" type="number" step=".01" name="price[]" class="form-control price price_'+i+'" value="" placeholder="Price" required></td> <td><input id="sub_total_'+i+'" type="number" step=".01" name="sub_total[]" class="form-control sub_total" value="0.00" placeholder="Sub Total" readonly></td> <td><button type="button" class="btn btn-info m-add"><i class="fas fa-plus"></i></button><button type="button" class="btn btn-info m-remove"><i class="fas fa-trash"></i></button></td></tr>');
        $('.procedure_id_'+i).hide();
        $('.in_id_'+i).hide();
        $('#account_name_'+i).val('');
        $('#procedure_id_'+i).val('');
        $('#in_id_'+i).val('');
        $('#quantity_'+i).val('');
        $('#price_'+i).val('');
        $('#sub_total_'+i).val('');
      });

    // $(document).on('change', '.account_name', function () {
    //    let id= $(this).parent().parent().find('.account_name').val(); 
    //    $.ajax({
    //     type: "POST",
    //     dataType:'JSON',
    //     headers: {
    //            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    //        },
    //     url: '/get-data',
    //     data:{id:id},
       
    //     success: function (response) {
    //         // alert(response);
    //         $('.multiple_ids').html(response.html);
    //         // $('#zone_id').html(response.html);
    //        //  $('#na_id').html(response.html2);
    //     }  
    // });  
    // });


    $(document).on('change', '.account_name', function(e){
        // e.preventDefault();
      var id=$(this).val();
      var dataId = $(this).data('id');
      // alert(id);
      $.ajax({
                   type: "POST",
                   dataType: "JSON",
                   headers: {
                      'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                  },
                  url: '/get-data',
                  data:{id:id},

                  success: function (response) {
                      if(response){
                        if(response.check == 'Inventories'){
                      $('.in_id_'+dataId).html(response.html);
                      $('.in_id_'+dataId).show();
                      $('.procedure_id_'+dataId).hide();
                      $('#check').val(response.check);
                        }
                        else{
                        $('.procedure_id_'+dataId).html(response.html);  
                        $('.procedure_id_'+dataId).show();   
                        $('.in_id_'+dataId).hide();  
                        $('#check').val(response.check); 
                        }
                      }else{
                        $('.in_id_'+dataId).html('');
                        $('.procedure_id_'+dataId).html('');
                        $('#check').val('');
                      }
                 
               }  
           }); 
  });


  $(document).on('change', '.in_id', function(e){
    // e.preventDefault();
  var id=$(this).val();
  var dataId = $(this).data('id');
  var check = $('#check').val();
//   alert(check);
  $.ajax({
               type: "POST",
               dataType: "JSON",
               headers: {
                  'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
              },
              url: '/get-price',
              data:{id:id,check:check},

              success: function (response) {
                  if(response){
                  $('.price_'+dataId).val(response.price);
                //   $('.executive_zone_id_'+dataId).val(response.zone);
                  }else{
                    $('.price_'+dataId).val('');
                // $('.executive_zone_id_'+dataId).val('');
                  }
             
           }  
       }); 
});


  $(document).on('change', '.procedure_id', function(e){
    // e.preventDefault();
  var id=$(this).val();
  var dataId = $(this).data('id');
  var check = $('#check').val();
//   alert(check);
  $.ajax({
               type: "POST",
               dataType: "JSON",
               headers: {
                  'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
              },
              url: '/get-price',
              data:{id:id,check:check},

              success: function (response) {
                  if(response){
                  $('.price_'+dataId).val(response.price);
                //   $('.executive_zone_id_'+dataId).val(response.zone);
                  }else{
                    $('.price_'+dataId).val('');
                // $('.executive_zone_id_'+dataId).val('');
                  }
             
           }  
       }); 
});




    $(document).on('click', '.m-remove', function () {
        $(this).parent().parent().remove();
    });

    let total = parseFloat($('meta[name="invoice-total"]').attr('content'));
    let grand_total = parseFloat($('meta[name="invoice-grand-total"]').attr('content'));
    console.log(total,grand_total);
    $(document).on('change keyup', '.quantity, .price', function () {
        let quantity = $(this).parent().parent().find('.quantity').val();
        quantity = isNaN(quantity) ? 0 : parseFloat(quantity);
        quantity = parseFloat(quantity.toFixed(2));

        let price = $(this).parent().parent().find('.price').val();
        price = isNaN(price) ? 0 : parseFloat(price);
        price = parseFloat(price.toFixed(2));

        if (isNaN(price) || isNaN(quantity))
            $(this).parent().parent().find('.sub_total').val(null);
        else {
            let subTotal = quantity * price;
            $(this).parent().parent().find('.sub_total').val(subTotal.toFixed(2));
        }

        total = 0;
        $('.sub_total').each(function() {
            let st = $(this).val();
            if (st && !isNaN(st))
                total += parseFloat(st);
        });
        $('.total').val(total.toFixed(2));

        calculateDiscount();
    });

    $(document).on('change keyup', '.discount_percentage', function () {
        calculateDiscount();
    });

    $(document).on('change keyup', '.vat_percentage', function () {
        calculateVatPercentage();
    });

    $(document).on('change keyup', '.discount', function () {
        $('.discount_percentage').val(0.00);
        calculateVat();
    });

    $(document).on('change keyup', '.vat', function () {
        $('.vat_percentage').val(0.00);
        calculateVat();
    });

    $(document).on('change keyup', '.paid', function () {
        calculatePaid();
    });

    function calculateDiscount() {
        let discount_percentage = $('.discount_percentage').val();
        discount_percentage = (!discount_percentage.length || isNaN(discount_percentage)) ? 0 : parseFloat(discount_percentage);
        discount_percentage = parseFloat(discount_percentage.toFixed(2));

        if (discount_percentage > 0) {
            let discount = (discount_percentage / 100) * total;
            $('.discount').val(discount.toFixed(2));
        }

        calculateVat();
    }

    function calculateVatPercentage() {
        let discount = $('.discount').val();
        discount = (!discount.length || isNaN(discount)) ? 0 : parseFloat(discount);

        let vat_percentage = $('.vat_percentage').val();
        vat_percentage = (!vat_percentage.length || isNaN(vat_percentage)) ? 0 : parseFloat(vat_percentage);
        vat_percentage = parseFloat(vat_percentage.toFixed(2));

        total = parseFloat(total.toFixed(2));
        grand_total = total - discount;
        let vat = (vat_percentage / 100) * (grand_total);
        grand_total += vat;
        $('.vat').val(vat.toFixed(2));
        $('.grand_total').val(grand_total.toFixed(2));

        calculatePaid();
    }

    function calculateVat() {
        let discount = $('.discount').val();
        discount = (!discount.length || isNaN(discount)) ? 0 : parseFloat(discount);

        let vat = $('.vat').val();
        vat = (!vat.length || isNaN(vat)) ? 0 : parseFloat(vat);

        total = parseFloat(total.toFixed(2));
        grand_total = total - discount;
        grand_total += vat;
        $('.grand_total').val(grand_total.toFixed(2));

        calculatePaid();
    }

    function calculatePaid() {
        let paid = $('.paid').val();
        paid = (!paid.length || isNaN(paid)) ? 0 : parseFloat(paid);
        paid = parseFloat(paid.toFixed(2));

        grand_total = parseFloat(grand_total.toFixed(2));
        let due = grand_total - paid;
        $('.due').val(due.toFixed(2));
    }
});
