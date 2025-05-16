    // Wishlist functionality
$(document).on('click', '.add-to-wishlist', function(e) {
    e.preventDefault();
    const form = $(this).next('form');
    const url = form.attr('action');

    $.ajax({
        url: url,
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                // Update wishlist count
                $.get('/wishlist/count', function(data) {
                    $('.wishlist-count').text(data.count);
                });

                // Show success message
                toastr.success('Product added to wishlist');
            }
        },
        error: function(xhr) {
            toastr.error('Error adding product to wishlist');
        }
    });
});
