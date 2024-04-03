    <script src="{{ asset('front/assets/js/vendors/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/waypoints.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/wow.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/magnific-popup.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/select2.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/isotope.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/scrollup.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/noUISlider.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/slider.js') }}"></script>
    <!-- Count down-->
    <script src="{{ asset('front/assets/js/vendors/counterup.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/jquery.countdown.min.js') }}"></script>
    <!-- Count down--><script src="{{ asset('front/assets/js/vendors/jquery.elevatezoom.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendors/slick.js') }}"></script>
    <script src="{{ asset('front/assets/js/main.js?v=3.0.0') }}"></script>
    <script src="{{ asset('front/assets/js/shop.js?v=1.2.1') }}"></script>
    <script src="https://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
    <script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>



    <script>
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var isAuthenticated = @json(auth()->check());

        function changeQuantity(button, value) {
            var input = $(button).siblings('input[name="quantity"]');
            var currentValue = parseInt(input.val()) || 0;
            var newValue = currentValue + value >= 0 ? currentValue + value : 0;
            input.val(newValue);

            var quantities = {};
            $('input[data-product_id="' + $(button).attr('data-product_id') + '"]').each(function() {
                quantities[$(this).attr('data-attribute_id')] = $(this).siblings('input[name="quantity"]').val();
            });

            var productId = $(button).attr('data-product_id');

            // Send an AJAX request to the server
            $.ajax({
                type: "POST",
                url: '/update-quantity',
                data: {
                    "_token": csrfToken,
                    'product_id': productId,
                    'quantities': quantities,
                },
                success: function (resp) {
                    // Update the total price in the HTML
                    $('#totalPrice').text('$' + resp.totalPrice.toFixed(2));
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 422) {
                        toastr["error"]("Product stock not available");
                    } else {
                        toastr["error"]("An error occurred. Please try again later.");
                    }
                }
            });
        }

        $(".shipping_box").hide();

        $(".btn-request").click(function() {
            $(".shipping_box").toggle();
            if (!isAuthenticated) {
                window.location.href = "/login";
    }        else {
                $(".btn-request").replaceWith('<button class="btn btn-request" style="background-color: green; color: white;" type="submit" onclick="submitForm(event)">Submit Order Request</button>');
            }
        });


    //     function submitForm(event) {
    //     event.preventDefault(); // Prevent the default form submission

    //     var formData = new FormData($('#form')[0]);
    //     formData.append('_token', csrfToken);

    //     var quantities = {};
    //     $('input[name="quantity"]').each(function() {
    //         var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
    //         quantities[attributeId] = $(this).val();
    //     });
    //     formData.append('quantities', JSON.stringify(quantities));

    //     $.ajax({
    //         type: "POST",
    //         url: '/request-order',
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function(response) {
    //             toastr.success(response.success, 'Your Request Successfully Submited', { "positionClass": "toast-top-right" });
    //             // Redirect to the home page after successful submission
    //             window.location.href = '/';
    //         },
    //         error: function(xhr, status, error) {
    //             if (xhr.status === 422) {
    //                 var errorMessage = xhr.responseJSON.error;
    //                 if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
    //                     toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
    //                     toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else if (errorMessage.includes('Upgrade your quantity.')) {
    //                     toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else {
    //                     toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
    //                 }
    //             } else {
    //                 toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
    //             }
    //         }
    //     });

    // }


    function showLoadingIndicator() {
        // Show the loading overlay
        $('#loading-overlay').css('display', 'flex');
    }

    function hideLoadingIndicator() {
        // Hide the loading overlay
        $('#loading-overlay').css('display', 'none');
    }

    function submitForm(event) {
    event.preventDefault(); // Prevent the default form submission

    // Show loading indicator
    showLoadingIndicator();

    var formData = new FormData($('#form')[0]);
    formData.append('_token', csrfToken);

    var quantities = {};
    $('input[name="quantity"]').each(function () {
        var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
        quantities[attributeId] = $(this).val();
    });
    formData.append('quantities', JSON.stringify(quantities));

    $.ajax({
        type: "POST",
        url: '/request-order',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            // Hide loading indicator on success
            hideLoadingIndicator();

            toastr.success(response.success, 'Your Request Successfully Submitted', { "positionClass": "toast-top-right" });

            // Redirect to the home page after successful submission
            window.location.href = '/';
        },
        error: function (xhr, status, error) {
            // Hide loading indicator on error
            hideLoadingIndicator();

            if (xhr.status === 422) {
                var errorMessage = xhr.responseJSON.error;
                if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
                    toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-right" });
                } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
                    toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-right" });
                } else if (errorMessage.includes('Upgrade your quantity.')) {
                    toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-right" });
                } else {
                    toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
                }
            } else {
                toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
            }
        }
    });
}

    $(document).ready(function() {
        $('#product_search').keypress(function(e) {
        if (e.which === 13) { // 13 is the key code for Enter
            e.preventDefault(); // Prevent the default behavior (e.g., form submission)
            $('#searchForm').submit(); // Submit the form
                }
            });
    });

</script>


