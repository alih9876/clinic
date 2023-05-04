
$(document).ready(function () {

  $('#card_row').css('display', 'none');
  var check_card = 0;
  var previous_card_tax_payment = 0
  var grand_price = 0
  var payment_mode = ''
  var check_discount = 0;
  var check_discount_per = 0;
  var check_account_name = 0
  $("input[type=radio]").on("change", function() {
      //check if radio is checked and value of checked one is `others`
    var value = $(this).val();
payment_mode = value;
    var grand=$('.total').val();
    var card_tax_payment = 0;
    var card_tax = $('#app_card_tax').val()
      if(value == "Cash"){
        // $('.discount_percentage').val('0.00');
        // $('.discount').val('0.00');
        // $('.discount_percentage').prop('disabled', false);
        // $('.discount').prop('disabled', false);
        if(grand != '0.00'){
          // if(check_card != 0){
            grand = isNaN(grand) ? 0 : parseFloat(grand);
            grand = parseFloat(grand.toFixed(2));  
              // grand = grand-previous_card_tax_payment;
              grand_price = grand;
              $('.grand_total').val(grand.toFixed(2));
           
              // $('.total').val(grand.toFixed(2));
              calculateVat();
          // }
        
      }
      $('#card_row').css('display', 'none');
    }
      else if(value == "Card"){
        // $('.discount_percentage').val('0.00');
        // $('.discount').val('0.00');
        // $('.discount_percentage').prop('disabled', false);
        // $('.discount').prop('disabled', false);
         if(grand != '0.00' && card_tax != '0'){
     
          grand = isNaN(grand) ? 0 : parseFloat(grand);
          grand = parseFloat(grand.toFixed(2));
            var card_tax_percent = card_tax/100;
            card_tax_payment = card_tax_percent * grand;
            previous_card_tax_payment = card_tax_payment;
            grand = grand+card_tax_payment;
            grand_price = grand;
        
            // if(check_discount != 0){
           
            //   grand = grand-check_discount;
            //   grand_price=grand;
            // }
            $('.actual_card_payment').val(card_tax_payment);
      
            $('.grand_total').val(grand.toFixed(2));
            // $('.total').val(grand.toFixed(2));
            check_card = 1;
            calculateVat();
            // alert(grand)
         }
         $('#card_row').css('display', 'table-row');
      }
  })


   $('.procedure_id').hide();
   $('.in_id').hide();
   $('.quantity').prop('disabled', true);
   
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
       
        $('#invoice').append('<tr><td><select  id="account_name_'+i+'" data-id="'+i+'" name="account_name[]" class="form-control account_name" required>'+account_name+'</select></td> <td><select style="width: 80%" id="procedure_id_'+i+'" data-id="'+i+'" name="procedure_id[]" class="form-control custom-width-50 procedure_id procedure_id_'+i+'">'+procedures+'</select>  <select style="width: 80%" id="in_id_'+i+'" data-id="'+i+'" name="in_id[]" class="form-control custom-width-50 in_id in_id_'+i+'">'+inventories+'</select></td> </td> <td><input  id="check_consume_'+i+'" type="text"  name="check_consume[]" class="form-control check_consume_'+i+'" value="" readonly> </td>  <td><input  id="quantity_'+i+'" type="number" step=".01" name="quantity[]" class="form-control quantity quantity_'+i+'" value="" placeholder="Quantity" required>  <input  id="uom_'+i+'" type="text" step=".01" name="uom[]" class="form-control uom_'+i+'" value="" disabled></td> <td><input id="price_'+i+'" type="number" step=".01" name="price[]" class="form-control price price_'+i+'" value="" placeholder="Price" required></td> <td><input id="sub_total_'+i+'" type="number" step=".01" name="sub_total[]" class="form-control sub_total" value="0.00" placeholder="Sub Total" readonly></td> <td><button type="button" class="btn btn-info m-add"><i class="fas fa-plus"></i></button><button type="button" class="btn btn-info m-remove"><i class="fas fa-trash"></i></button></td></tr>');
        $('.procedure_id_'+i).hide();
        $('.in_id_'+i).hide();
        $('#quantity_'+i).prop('disabled', true);
        $('#account_name_'+i).val('');
        $('#procedure_id_'+i).val('');
        $('#in_id_'+i).val('');
        $('#check_consume_'+i).val('');
        $('#quantity_'+i).val('');
        $('#price_'+i).val('');
        $('#uom_'+i).val('');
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
        check_account_name =1;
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
                      $('.price_'+dataId).val('');
                      $('#sub_total_'+dataId).val('');
                      $('#quantity_'+dataId).val('');
                      $('#total').val('');
                      $('#grand_total').val('');
                      $('#due').val('');
                      $('#quantity_'+dataId).prop('disabled', true);
                        }
                        else{
                        $('.procedure_id_'+dataId).html(response.html);  
                        $('.procedure_id_'+dataId).show();   
                        $('.in_id_'+dataId).hide();  
                        $('#check').val(response.check); 
                        $('.check_stock_'+dataId).val('');
                        $('.check_consume_'+dataId).val('');
                        $('.price_'+dataId).val('');
                        $('#sub_total_'+dataId).val('');
                        $('#quantity_'+dataId).val('');
                        $('#total').val('');
                        $('#grand_total').val('');
                        $('#due').val('');
                        $('#quantity_'+dataId).prop('disabled', false);
                        }
                      }else{
                        $('.in_id_'+dataId).html('');
                        $('.procedure_id_'+dataId).html('');
                        $('#check').val('');
                        $('.check_stock_'+dataId).val('');
                        $('.check_consume_'+dataId).val('');
                        $('.price_'+dataId).val('');
                        $('#sub_total_'+dataId).val('');
                        $('#quantity_'+dataId).val('');
                        $('#total').val('');
                        $('#grand_total').val('');
                        $('#due').val('');
                        $('#quantity_'+dataId).prop('disabled', false);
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
                  $('.uom_'+dataId).val(response.uom);
                  $('.check_stock_'+dataId).val(response.stock);
                  $('.check_consume_'+dataId).val(response.available);
                  if(response.available == 0){
                    // alert("0");
                    $('#sub_total_'+dataId).val('');
                    $('#quantity_'+dataId).val('');
                    $('#total').val('');
                    $('#grand_total').val('');
                    $('#due').val('');
                    $('#quantity_'+dataId).attr('disabled',true);
                    $('.price_'+dataId).val('');
                  }
                  else{
                    // alert("1");
                    $('#quantity_'+dataId).removeAttr('disabled');
                    $('#sub_total_'+dataId).val('');
                    $('#quantity_'+dataId).val('');
                    $('#grand_total').val('');
                    $('#due').val('');
                    $('#total').val('');
                  }
                //   $('.executive_zone_id_'+dataId).val(response.zone);
                  }else{
                    $('.price_'+dataId).val('');
                    $('.check_stock_'+dataId).val('');
                    $('.check_consume_'+dataId).val('');
                    $('.uom_'+dataId).val('');
                    $('#sub_total_'+dataId).val('');
                    $('#quantity_'+dataId).val('');
                    $('#grand_total').val('');
                    $('#due').val('');
                    $('#total').val('');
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
                  $('.uom_'+dataId).val(response.uom);
                  $('#quantity_'+dataId).prop('disabled', false);
                  $('#sub_total_'+dataId).val('');
                  $('#quantity_'+dataId).val('');
                  $('#grand_total').val('');
                  $('#due').val('');
                  $('#total').val('');
                 
                //   $('.executive_zone_id_'+dataId).val(response.zone);
                  }else{
                    $('.price_'+dataId).val('');
                    $('.uom_'+dataId).val('');
                    $('#quantity_'+dataId).prop('disabled', false);
                    $('#sub_total_'+dataId).val('');
                    $('#quantity_'+dataId).val('');
                    $('#grand_total').val('');
                    $('#due').val('');
                    $('#total').val('');
                // $('.executive_zone_id_'+dataId).val('');
                  }
             
           }  
       }); 
});


// $(document).on('change keyup', '.quantity', function(e){
//   // e.preventDefault();
// var id=$(this).val();
// var dataId = $(this).data('id');
// var available = $('.check_consume_'+dataId).val();
//   alert(dataId);
// $.ajax({
//              type: "POST",
//              dataType: "JSON",
//              headers: {
//                 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
//             },
//             url: '/get-price',
//             data:{id:id,check:check},

//             success: function (response) {
//                 if(response){
//                 $('.price_'+dataId).val(response.price);
//                 $('.uom_'+dataId).val(response.uom);
               
//               //   $('.executive_zone_id_'+dataId).val(response.zone);
//                 }else{
//                   $('.price_'+dataId).val('');
//                   $('.uom_'+dataId).val('');
//               // $('.executive_zone_id_'+dataId).val('');
//                 }
           
//          }  
//      }); 
// });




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
    
      $('.discount').val(0.00);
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
          // if(grand_price == 0){
         
          // if(payment_mode == ''){
          //   let discount = (discount_percentage / 100) * total;
          //   $('.discount').val(discount.toFixed(2));
          // }
          // else if(payment_mode == 'Cash'){
          //   let discount = (discount_percentage / 100) * total;
          //   $('.discount').val(discount.toFixed(2));
          // }
          // else if(payment_mode == 'Card'){
            var tot = $('.total').val();
            let discount = (discount_percentage / 100) * tot;
            check_discount = discount;
            $('.discount').val(discount.toFixed(2));

            // var tot = $('.grand_total').val();
            // let discount = (discount_percentage / 100) * tot;
            // $('.discount').val(discount.toFixed(2));
          // }
          // }
          // else{
          //   let discount = (discount_percentage / 100) * grand_price;
          //   $('.discount').val(discount.toFixed(2)); 
          // }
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

        if(payment_mode == "Cash"){
        var tot = $('.total').val();
        grand_total = tot - discount;
        grand_total += vat;
        grand_price = grand_total;
        $('.grand_total').val(grand_total.toFixed(2));
        }
        else if(payment_mode == "Card"){
          var tot = $('.total').val();
          card_tax_payment2 = previous_card_tax_payment;
          grand_total = tot- discount;
          grand_total = grand_total+card_tax_payment2;
          // alert( grand_total)
          grand_total += vat;
          grand_price = grand_total;

          $('.grand_total').val(grand_total.toFixed(2));
        }
        else{
          var tot = $('.total').val();
          grand_total = tot - discount;
          grand_total += vat;
          grand_price = grand_total;
          $('.grand_total').val(grand_total.toFixed(2)); 
        }

        // }
        // else{
        //   grand_total = grand_price - discount;
        //   grand_total += vat;
        //   $('.grand_total').val(grand_total.toFixed(2));
        // }

        calculatePaid();
    }

    function calculatePaid() {
        let paid = $('.paid').val();
        paid = (!paid.length || isNaN(paid)) ? 0 : parseFloat(paid);
        paid = parseFloat(paid.toFixed(2));
        if(grand_price == 0){
        grand_total = parseFloat(grand_total.toFixed(2));
        let due = grand_total - paid;
        // alert("A")
        $('.due').val(due.toFixed(2));
        }
        else{
          grand_total = parseFloat(grand_price.toFixed(2));
          let due = grand_total - paid;
          // alert(grand_price)
          $('.due').val(due.toFixed(2));
        }
    }


  //   function calculatePaidWithCard() {
  //     let paid = $('.paid').val();
  //     paid = (!paid.length || isNaN(paid)) ? 0 : parseFloat(paid);
  //     paid = parseFloat(paid.toFixed(2));

  //     grand_total = parseFloat(grand_price.toFixed(2));
  //     let due = grand_total - paid;
  //     $('.due').val(due.toFixed(2));
  // }


   
});
