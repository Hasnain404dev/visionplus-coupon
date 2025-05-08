// Quick View Modal AJAX
$(document).on("click", 'a[data-bs-target="#quickViewModal"]', function (e) {
    e.preventDefault();
    const url = $(this).attr("href");

    console.log("Quick view clicked, fetching from URL:", url);

    // Show loading spinner
    $("#quickview-content").html(
        '<div class="text-center py-5"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>'
    );

    // Show the modal
    $("#quickViewModal").modal("show");

    // Fetch the product data
    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
        },
        success: function (response) {
            console.log("Quick view response received:", response);

            // Check if HTML is in the response
            if (response.html) {
                // Update modal content with the returned HTML
                $("#quickview-content").html(response.html);

                console.log("HTML content updated in modal");

                // Initialize slick slider after content is loaded
                setTimeout(function () {
                    console.log("Initializing sliders");

                    // Destroy existing sliders if they exist
                    if (
                        $(".product-image-slider").hasClass("slick-initialized")
                    ) {
                        $(".product-image-slider").slick("unslick");
                    }
                    if (
                        $(".slider-nav-thumbnails").hasClass(
                            "slick-initialized"
                        )
                    ) {
                        $(".slider-nav-thumbnails").slick("unslick");
                    }

                    // Initialize sliders
                    $(".product-image-slider").slick({
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: false,
                        fade: false,
                        asNavFor: ".slider-nav-thumbnails",
                    });

                    $(".slider-nav-thumbnails").slick({
                        slidesToShow: 5,
                        slidesToScroll: 1,
                        asNavFor: ".product-image-slider",
                        dots: false,
                        focusOnSelect: true,
                        prevArrow:
                            '<button type="button" class="slick-prev"><i class="fi-rs-angle-left"></i></button>',
                        nextArrow:
                            '<button type="button" class="slick-next"><i class="fi-rs-angle-right"></i></button>',
                    });

                    // Apply zoom to the active slide
                    $(".product-image-slider .slick-active img").elevateZoom({
                        zoomType: "inner",
                        cursor: "crosshair",
                        zoomWindowFadeIn: 500,
                        zoomWindowFadeOut: 750,
                    });

                    // Handle slide change to apply zoom to the new active slide
                    $(".product-image-slider").on(
                        "beforeChange",
                        function (event, slick, currentSlide, nextSlide) {
                            // Remove existing zoom elements
                            $(".zoomContainer").remove();

                            // Get the next slide's image
                            var img = $(slick.$slides[nextSlide]).find("img");

                            // Apply zoom to the next slide's image
                            $(img).elevateZoom({
                                zoomType: "inner",
                                cursor: "crosshair",
                                zoomWindowFadeIn: 500,
                                zoomWindowFadeOut: 750,
                            });
                        }
                    );

                    // Handle color button clicks
                    $(".color-button").on("click", function () {
                        var index = $(this).data("index");
                        var colorName = $(this).data("color");

                        console.log(
                            "Color button clicked:",
                            colorName,
                            "index:",
                            index
                        );

                        // Go to the slide with the corresponding color image
                        $(".product-image-slider").slick("slickGoTo", index);

                        // Highlight the selected color button
                        $(".color-button").removeClass("active");
                        $(this).addClass("active");
                    });

                    console.log("Sliders and zoom initialized");
                }, 200);
            } else {
                console.error("Response missing HTML content:", response);
                $("#quickview-content").html(
                    '<div class="alert alert-danger">Error: Invalid response format</div>'
                );
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX error:", status, error);
            console.log("Response:", xhr.responseText);
            $("#quickview-content").html(
                '<div class="alert alert-danger">Error loading product information. Please try again.</div>'
            );
        },
    });
});

// Cleanup when modal closes
$(document).on("hidden.bs.modal", "#quickViewModal", function () {
    $(".zoomContainer").remove();
});


document.addEventListener("DOMContentLoaded", function () {
    // Fetch active popup
    fetchActivePopup();
});

function fetchActivePopup() {
    fetch("/get-active-popup")
        .then((response) => response.json())
        .then((data) => {
            if (data.success && data.popup) {
                // Show the modal with popup content
                showPopupModal(data.popup);
            }
            // If no active popup, don't show the modal
        })
        .catch((error) => {
            console.error("Error fetching popup:", error);
        });
}

function showPopupModal(popupData) {
    // Create the popup HTML content
    const popupContent = `
        <div class="deal" style="background-image: url('${popupData.image_url}');">
            <div class="deal-top">
                <h2 class="text-brand">${popupData.title}</h2>
                <h5>${popupData.description}</h5>
            </div>
            <div class="deal-content">
                <div class="product-price">
                    <span class="new-price fw-bold">Just ${popupData.formatted_new_price} PKR!</span>
                    ${popupData.old_price ? `<span class="old-price fw-bold">${popupData.formatted_old_price}/-</span>` : ''}
                </div>
            </div>
            <div class="deal-bottom">
                <p>Hurry Up! Offer End In:</p>
                <div class="deals-countdown" data-countdown="${popupData.offer_ends_at}"></div>
                <a href="${popupData.offer_link}" class="btn hover-up">Shop Now <i class="fi-rs-arrow-right"></i></a>
            </div>
        </div>
    `;

    // Insert content into modal
    document.getElementById('popup-content').innerHTML = popupContent;

    // Show modal after 3 seconds
    setTimeout(() => {
        const popupModal = new bootstrap.Modal(document.getElementById('onloadModal'));
        popupModal.show();
    }, 3000);

    // Initialize countdown timer
    initializeCountdown();
}

function initializeCountdown() {
    $('.deals-countdown').each(function() {
        const $this = $(this);
        const finalDate = $this.data('countdown');

        $this.countdown(finalDate, function(event) {
            $(this).html(event.strftime(''
                + '<span class="countdown-section"><span class="countdown-amount">%D</span><span class="countdown-period"> days </span></span>'
                + '<span class="countdown-section"><span class="countdown-amount">%H</span><span class="countdown-period"> hours </span></span>'
                + '<span class="countdown-section"><span class="countdown-amount">%M</span><span class="countdown-period"> mins </span></span>'
                + '<span class="countdown-section"><span class="countdown-amount">%S</span><span class="countdown-period"> sec </span></span>'
            ));
        });
    });
}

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


