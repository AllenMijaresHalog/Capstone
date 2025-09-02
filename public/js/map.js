document.addEventListener("DOMContentLoaded", function() {
    // Custom map zoom functionality (zoom with buttons only)
    let zoomLevel = 100;
    let posX = 50;
    let posY = 50;
    const map = document.getElementById("custom-map");

    function updateMap() {
        if (map) {
            map.style.backgroundSize = `${zoomLevel}%`;
            map.style.backgroundPosition = `${posX}% ${posY}%`;
        }
    }

    // Zooming through buttons
    const zoomIn = document.getElementById("zoom-in");
    if (zoomIn) {
        zoomIn.addEventListener("click", function() {
            zoomLevel += 10;
            if (zoomLevel > 300) zoomLevel = 300; // Set a maximum zoom level
            updateMap();
        });
    }

    const zoomOut = document.getElementById("zoom-out");
    if (zoomOut) {
        zoomOut.addEventListener("click", function() {
            zoomLevel -= 10;
            if (zoomLevel < 100) zoomLevel = 100; // Set a minimum zoom level
            updateMap();
        });
    }

    if (map) {
        let isDragging = false;
        let startX, startY;

        // Enable panning by dragging with the mouse
        map.addEventListener('mousedown', function(e) {
            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            map.style.cursor = 'grabbing';
        });

        map.addEventListener('mousemove', function(e) {
            if (!isDragging) return;

            // Calculate how much the mouse has moved
            const deltaX = e.clientX - startX;
            const deltaY = e.clientY - startY;

            // Update the map position by reversing the direction
            posX -= (deltaX / map.offsetWidth) * (100 * 100 / zoomLevel); // Adjust for zoom level
            posY -= (deltaY / map.offsetHeight) * (100 * 100 / zoomLevel); // Adjust for zoom level

            // Clamp the position to avoid going out of boundaries
            posX = Math.max(0, Math.min(100, posX));
            posY = Math.max(0, Math.min(100, posY));

            // Update the starting point for the next mouse move event
            startX = e.clientX;
            startY = e.clientY;

            updateMap();
        });

        // Handle mouse up and leave events on the entire document to ensure dragging stops
        document.addEventListener('mouseup', function() {
            isDragging = false;
            map.style.cursor = 'grab';
        });

        map.addEventListener('mouseleave', function() {
            isDragging = false;
            map.style.cursor = 'grab';
        });
    }

    // Existing code for the 'confirm-download' button
    const confirmDownloadButton = document.getElementById('confirm-download');

    if (confirmDownloadButton) {
        confirmDownloadButton.addEventListener('click', function() {
            // Trigger the hidden download link
            const downloadLink = document.getElementById('download-link');

            if (downloadLink && downloadLink.href !== '#') {
                downloadLink.click(); // Only trigger the download if the link is valid
            } else {
                alert("No updated map available to download.");
            }

            // Close the modal after the download
            const modal = document.querySelector('#uploadMapModal');
            if (modal && bootstrap.Modal) {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                }
            }
        });
    }
});