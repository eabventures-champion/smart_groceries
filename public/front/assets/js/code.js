function updateTotalPrice($input) {
    var qty = parseInt($input.val(), 10) || 1;
    var isModal = $input.attr('id') === 'qty';
    var priceEl, oldPriceEl;
    
    if (isModal) {
        priceEl = $('#pprice');
        oldPriceEl = $('#oldprice');
    } else {
        priceEl = $('.get_attribute_price .current-price');
        oldPriceEl = $('.get_attribute_price .old-price');
        if (!priceEl.length) {
            priceEl = $('#detail-current-price');
        }
        if (!oldPriceEl.length) {
            oldPriceEl = $('#detail-old-price');
        }
    }
    
    var basePrice = parseFloat(priceEl.attr('data-base-price'));
    if (isNaN(basePrice)) {
        var priceText = priceEl.text().replace(/[^\d.]/g, '');
        basePrice = parseFloat(priceText) || 0;
        priceEl.attr('data-base-price', basePrice);
    }
    
    if (basePrice > 0) {
        var total = basePrice * qty;
        if (isModal) {
            priceEl.text(total.toFixed(2));
        } else {
            priceEl.text('Gh ' + total.toFixed(2));
        }
    }
    
    if (oldPriceEl.length) {
        var baseOldPrice = parseFloat(oldPriceEl.attr('data-base-price'));
        if (isNaN(baseOldPrice)) {
            var oldPriceText = oldPriceEl.text().replace(/[^\d.]/g, '');
            baseOldPrice = parseFloat(oldPriceText) || 0;
            oldPriceEl.attr('data-base-price', baseOldPrice);
        }
        if (baseOldPrice > 0) {
            var totalOld = baseOldPrice * qty;
            if (isModal) {
                oldPriceEl.text(totalOld.toFixed(2));
            } else {
                oldPriceEl.text('Gh ' + totalOld.toFixed(2));
            }
        }
    }
}

$(document).ready(function(){

   $(document).on('change input', '.qty-val', function() {
       updateTotalPrice($(this));
   });

   $("#getPrice").change(function () {
        var size = $(this).val();
        var product_id = $(this).attr("product-id");

        var $sizeSelect = $(this);
        var $variantSelect = $("#dcolor");
        if (!$variantSelect.length) {
           $variantSelect = $('select[name="color"]');
        }
        var sizeValidOptions = $sizeSelect.find('option:not(:disabled)').filter(function() {
           var val = $(this).val();
           return val !== null && val !== undefined && $.trim(val) !== '';
        });
        var variantValidOptions = $variantSelect.find('option:not(:disabled)').filter(function() {
           var val = $(this).val();
           return val !== null && val !== undefined && $.trim(val) !== '';
        });

        if (variantValidOptions.length === 1) {
           $variantSelect.val(variantValidOptions.first().val());
        }

        $.ajax({
           headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
           type: 'post',
           url: '/get-product-price',
           data: {
              size: $.trim(size),
              product_id: product_id
           },
           success: function (resp) {
              if (resp['discount'] > 0) {
                 $(".get_attribute_price").html("<div class='product-price primary-color float-left'><span class='current-price text-brand' id='detail-current-price' data-base-price='" + resp['final_price'] + "'>Gh " + resp['final_price'].toFixed(2) + "</span><span><span class='save-price font-md color3 ml-15'>" + " " + resp['discount_percent'] + "% Off</span><span class='old-price font-md ml-15' id='detail-old-price' data-base-price='" + resp['selling_price'] + "'>Gh " + resp['selling_price'].toFixed(2) + "</span></span></div>");
              } else {
                 $(".get_attribute_price").html("<div class='product-price primary-color float-left'><span class='current-price text-brand' id='detail-current-price' data-base-price='" + resp['selling_price'] + "'>Gh " + resp['selling_price'].toFixed(2) + "</span></div>");
              }

              $(".qty-stock").html("<div class='d-inline-flex align-items-center' style='margin:0;'><button type='button' class='btn btn-primary position-relative' style='padding: 5px 12px; font-weight:600; font-size: 13px; line-height: 1.2; margin: 0;'>in stock<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary' style='background-color: #351313 !important; font-size: .85em;'>" + "" + resp['product_stock'] + "</span></button></div>");

              var sizeStock = parseInt(resp['product_stock'], 10);
              $('#dqty').attr('max', sizeStock).attr('data-stock', sizeStock);
              var currentQty = parseInt($('#dqty').val(), 10) || 1;
              if (currentQty > sizeStock) {
                 $('#dqty').val(sizeStock > 0 ? sizeStock : 1);
              }
              
              // Trigger price update after HTML replacement
              updateTotalPrice($('#dqty'));
           },
           error: function () {
              alert('Error');
           }
        });
   });

   function applyModalAttrPrice(resp) {
      if (resp['discount'] > 0) {
         $('#pprice').text(parseFloat(resp['final_price'] || 0).toFixed(2)).attr('data-base-price', resp['final_price']);
         $('#oldprice').text(parseFloat(resp['selling_price'] || 0).toFixed(2)).attr('data-base-price', resp['selling_price']);
         $('#hide_curreny').text('Gh');
         $('#qvOldPriceWrap').show();
      } else {
         $('#pprice').text(parseFloat(resp['selling_price'] || 0).toFixed(2)).attr('data-base-price', resp['selling_price']);
         $('#oldprice').text('').attr('data-base-price', '');
         $('#hide_curreny').text('');
         $('#qvOldPriceWrap').hide();
      }

      $("#modal-qty-stock").html("<div class='d-inline-flex align-items-center' style='margin:0;'><button type='button' class='btn btn-primary position-relative' style='padding: 6px 12px; font-weight:600; font-size: 13px; line-height: 1.2; margin: 0;'>in stock<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary' style='background-color: #351313 !important; font-size: .85em;'>" + "" + resp['product_stock'] + "</span></button></div>");

      // Trigger price update after HTML replacement
      updateTotalPrice($('#qty'));
   }

   $("#getPrice_modal").change(function () {
      var size = $(this).val();
      var product_id = $("#product_id").val();

      var $sizeSelect = $(this);
      var $variantSelect = $("#color");
      if (!$variantSelect.length) {
         $variantSelect = $('select[name="color"]');
      }
      var variantValidOptions = $variantSelect.find('option:not(:disabled)').filter(function() {
         var val = $(this).val();
         return val !== null && val !== undefined && $.trim(val) !== '';
      });

      if (variantValidOptions.length === 1) {
         $variantSelect.val(variantValidOptions.first().val());
      }

      // Compute price/stock locally from preloaded Quick View cache in 0ms when available
      var cached = window.__sgQuickViewCache ? window.__sgQuickViewCache.get(String(product_id)) : null;
      if (cached && cached.product && Array.isArray(cached.product_attribute) && cached.product_attribute.length > 0) {
         var trimmedSize = $.trim(size || '');
         var matchedAttr = null;
         for (var i = 0; i < cached.product_attribute.length; i++) {
            if ($.trim(cached.product_attribute[i].size || '') === trimmedSize) {
               matchedAttr = cached.product_attribute[i];
               break;
            }
         }
         if (!matchedAttr) {
            matchedAttr = cached.product_attribute[0];
         }
         if (matchedAttr) {
            var attrPrice = parseFloat(matchedAttr.price || 0);
            var discPct = parseFloat(cached.product.discount_price || 0);
            var finalPrice = discPct > 0 ? ((100 - discPct) / 100) * attrPrice : attrPrice;
            var discountAmt = discPct > 0 ? (attrPrice - finalPrice) : 0;
            applyModalAttrPrice({
               product_stock: parseInt(matchedAttr.stock || 0, 10),
               selling_price: attrPrice,
               final_price: finalPrice,
               discount: discountAmt,
               discount_percent: discPct
            });
            return;
         }
      }

      $.ajax({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         },
         type: 'post',
         url: '/get-product-price',
         data: {
            size: $.trim(size),
            product_id: product_id
         },
         success: function (resp) {
            applyModalAttrPrice(resp);
         },
         error: function () {
            alert('Error');
         }
      });
   });

});
