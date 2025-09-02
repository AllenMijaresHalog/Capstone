var myCarousel = document.querySelector("#defaultImageSection");
var carousel = new bootstrap.Carousel(myCarousel, {
    interval: 3000,
    pause: false,
});

function hideAllSections() {
    document.getElementById("flowerSection").classList.add("hidden");
    document.getElementById("defaultImageSection").classList.add("hidden");
}

// Move active button to the right
function moveButtonRight(activeButton) {
    const buttons = document.querySelectorAll(".list-group-item");
    buttons.forEach((button) => {
        button.classList.remove("active");
    });
    activeButton.classList.add("active");
}

// Toggle section visibility on button click
function toggleSection(buttonId, sectionId) {
    const button = document.getElementById(buttonId);
    const section = document.getElementById(sectionId);
    const defaultImageSection = document.getElementById("defaultImageSection");

    button.addEventListener("click", function (e) {
        e.preventDefault();

        // Check if the section is already visible
        const isVisible = !section.classList.contains("hidden");

        // Hide all sections
        hideAllSections();

        if (isVisible) {
            // If visible, hide it and remove button styling
            section.classList.add("hidden");
            defaultImageSection.classList.remove("hidden");
            button.classList.remove("active");
        } else {
            // If not visible, show it and apply button styling
            section.classList.remove("hidden");
            defaultImageSection.classList.add("hidden");
            moveButtonRight(button);
        }
    });
}

// Show default items and handle "Show More"/"Show Less"
function showDefaultItems(containerId, showMoreButtonId, defaultItems) {
    const container = document.getElementById(containerId);
    const items = container.querySelectorAll(".col-md-6");
    const showMoreButton = document.getElementById(showMoreButtonId);

    // Initial display setup
    for (let i = 0; i < items.length; i++) {
        if (i >= defaultItems) {
            items[i].classList.add("hidden");
        } else {
            items[i].classList.remove("hidden");
        }
    }

    // Show more/less functionality
    showMoreButton.addEventListener("click", function () {
        const isShowingMore = showMoreButton.textContent === "Show More";
        if (isShowingMore) {
            // Show all items
            items.forEach((item) => item.classList.remove("hidden"));
            showMoreButton.textContent = "Show Less";
        } else {
            // Hide items beyond defaultItems
            for (let i = 0; i < items.length; i++) {
                if (i >= defaultItems) {
                    items[i].classList.add("hidden");
                }
            }
            showMoreButton.textContent = "Show More";
            // Scroll back to the top of the container
            container.scrollIntoView({
                behavior: "smooth",
            });
        }
    });
}

// Toggle between checkout and payment form
function toggleView() {
    const checkoutBody = document.getElementById("checkoutBody");
    const paymentFormBody = document.getElementById("paymentFormBody");
    const toggleButton = document.getElementById("toggleButton");

    if (checkoutBody.classList.contains("hidden")) {
        checkoutBody.classList.remove("hidden");
        paymentFormBody.classList.add("hidden");
        toggleButton.textContent = "Go for Payment";
    } else {
        checkoutBody.classList.add("hidden");
        paymentFormBody.classList.remove("hidden");
        toggleButton.textContent = "Back";
    }
}

// Initialize event listeners
document.addEventListener("DOMContentLoaded", function () {
    // Toggle sections
    toggleSection("flowerLink", "flowerSection");

    // Initialize item showing functionality for each section
    showDefaultItems("flowerItems", "showMoreFlowers", 6);

    // Handle More Details button functionality
    document.querySelectorAll(".show-details").forEach((button) => {
        button.addEventListener("click", function () {
            const name = this.getAttribute("data-name");
            const status = this.getAttribute("data-status");
            const description = this.getAttribute("data-description");
            const price = this.getAttribute("data-price");
            const image = this.getAttribute("data-image");

            document.getElementById("modalProductName").textContent = name;
            document.getElementById("modalStatus").textContent = status;
            document.getElementById("modalProductDescription").textContent = description;
            document.getElementById("modalProductPrice").textContent = price;
            document.getElementById("modalProductImage").setAttribute("src", image);

            // Trigger the modal
            const productModal = new bootstrap.Modal(document.getElementById("productModal"));
            productModal.show();
        });
    });
});