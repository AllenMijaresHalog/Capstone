// JS FOR IMPORTANT NEWS & UPDATES
document.addEventListener("DOMContentLoaded", function () {
    const newsItems = document.querySelectorAll(".news-item");
    let visibleItems = getVisibleItems(); // Get the initial number of visible items based on screen size
    let currentNewsIndex = 0;
    const totalNewsItems = newsItems.length;
    let isAnimating = false;

    // Function to determine the number of visible items based on screen size
    function getVisibleItems() {
        if (window.innerWidth >= 992) {
            return 3; // Large screens: show 3 items
        } else if (window.innerWidth >= 768) {
            return 2; // Medium screens: show 2 items
        } else {
            return 1; // Small screens: show 1 item
        }
    }

    // Function to show the visible items with fade effect
    function fadeNewsItems(direction) {
        if (isAnimating) return;
        isAnimating = true;

        // Hide all items first
        newsItems.forEach((item) => {
            item.style.opacity = "0";
            setTimeout(() => {
                item.style.display = "none";
            }, 300);
        });

        // Calculate the new index based on the direction
        if (direction === "next") {
            currentNewsIndex = (currentNewsIndex + 1) % totalNewsItems;
        } else {
            currentNewsIndex = (currentNewsIndex - 1 + totalNewsItems) % totalNewsItems;
        }

        // Show the correct items with fade-in effect
        setTimeout(() => {
            for (let i = 0; i < visibleItems; i++) {
                const itemIndex = (currentNewsIndex + i) % totalNewsItems;
                const newsItem = newsItems[itemIndex];
                if (!newsItem) return;
                newsItem.style.display = "block";
                setTimeout(() => {
                    newsItem.style.opacity = "1";
                }, 100);
            }
            isAnimating = false;
        }, 300);
    }

    // Initialize by showing the first items
    fadeNewsItems();

    // Handle next button click
    document.getElementById("next-news").addEventListener("click", function () {
        fadeNewsItems("next");
    });

    // Handle previous button click
    document.getElementById("prev-news").addEventListener("click", function () {
        fadeNewsItems("prev");
    });

    // Update visible items on window resize
    window.addEventListener("resize", function () {
        visibleItems = getVisibleItems(); // Update visibleItems based on the new screen size
        fadeNewsItems(); // Re-render visible items to adapt to new screen size
    });
});

// FOR DISPLAYING MODAL
document.addEventListener("DOMContentLoaded", function () {
    const newsItems = document.querySelectorAll(".news-item, .news-grid-item");
    newsItems.forEach(function (item) {
        item.addEventListener("click", function () {
            const date = this.getAttribute("data-date");
            const title = this.getAttribute("data-title");
            const description = this.getAttribute("data-description");
            const imageSrc = this.querySelector("img").getAttribute("src");

            document.getElementById("newsModalLabel").innerText = date;
            document.getElementById("newsModalImage").setAttribute("src", imageSrc);
            document.getElementById("newsModalTitle").innerText = title;
            document.getElementById("newsModalDescription").innerText = description;

            const modal = new bootstrap.Modal(document.getElementById("newsModal"));
            modal.show();
        });
    });

    const modalElement = document.getElementById("newsModal");
    if (modalElement) {
        modalElement.addEventListener("hidden.bs.modal", function () {
            document.body.classList.remove("modal-open");
            document.querySelector(".modal-backdrop")?.remove();
            document.body.style.overflow = "";
        });

        modalElement.addEventListener("shown.bs.modal", function () {
            document.body.style.overflow = "hidden";
        });
    }
    
});