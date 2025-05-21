// Wishlist functionality
$(document).on("click", ".add-to-wishlist", function (e) {
    e.preventDefault();
    const form = $(this).next("form");
    const url = form.attr("action");

    $.ajax({
        url: url,
        type: "POST",
        data: form.serialize(),
        dataType: "json",
        success: function (response) {
            if (response.success) {
                // Update wishlist count
                $.get("/wishlist/count", function (data) {
                    $(".wishlist-count").text(data.count);
                });

                // Show success message
                toastr.success("Product added to wishlist");
            }
        },
        error: function (xhr) {
            toastr.error("Error adding product to wishlist");
        },
    });
});

// Search functionality
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-input");
    const searchDropdown = document.getElementById("search-results-dropdown");
    const searchForm = document.querySelector(".search-style-2 form");
    let searchTimeout;

    // Live search on input
    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimeout);

        const query = this.value.trim();

        if (query.length < 2) {
            searchDropdown.style.display = "none";
            return;
        }

        searchTimeout = setTimeout(() => {
            const category = document.querySelector(".select-active").value;

            fetch(
                `${window.location.origin}/search?query=${query}&category=${category}`,
                {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                    },
                }
            )
                .then((response) => response.text())
                .then((html) => {
                    searchDropdown.innerHTML = html;
                    searchDropdown.style.display = "block";
                })
                .catch((error) => {
                    console.error("Search error:", error);
                });
        }, 300);
    });

    // Hide dropdown when clicking outside
    document.addEventListener("click", function (e) {
        if (!searchForm.contains(e.target)) {
            searchDropdown.style.display = "none";
        }
    });

    // Prevent form submission if we're showing dropdown results
    searchForm.addEventListener("submit", function (e) {
        if (searchDropdown.style.display === "block") {
            e.preventDefault();
            // You could redirect to the first result here if needed
        }
    });
});
