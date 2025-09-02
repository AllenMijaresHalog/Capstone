document.addEventListener('DOMContentLoaded', function () {
    // General toggle function
    function toggleDescription(toggleButtonId, descriptionId) {
        const toggleButton = document.getElementById(toggleButtonId);
        const description = document.getElementById(descriptionId);

        toggleButton.addEventListener('click', function () {
            if (description.style.display === "none") {
                description.style.display = "block";
                toggleButton.textContent = "-";
            } else {
                description.style.display = "none";
                toggleButton.textContent = "+";
            }
        });
    }

    // List of phase and twin elements to toggle
    const toggleItems = [
        { toggleButtonId: 'toggle-phase1', descriptionId: 'phase1-description' },
        { toggleButtonId: 'toggle-phase2', descriptionId: 'phase2-description' },
        { toggleButtonId: 'toggle-phase3', descriptionId: 'phase3-description' },
        { toggleButtonId: 'toggle-phase4', descriptionId: 'phase4-description' },
        { toggleButtonId: 'toggle-phase5', descriptionId: 'phase5-description' },
        { toggleButtonId: 'toggle-twingrave1', descriptionId: 'twingrave1-description' },
        { toggleButtonId: 'toggle-twingrave2', descriptionId: 'twingrave2-description' },
        { toggleButtonId: 'toggle-twingrave3', descriptionId: 'twingrave3-description' },
        { toggleButtonId: 'toggle-twingrave4', descriptionId: 'twingrave4-description' },
        { toggleButtonId: 'toggle-twingrave5', descriptionId: 'twingrave5-description' },
        { toggleButtonId: 'toggle-twingrave6', descriptionId: 'twingrave6-description' },
        { toggleButtonId: 'toggle-twingrave7', descriptionId: 'twingrave7-description' },
        { toggleButtonId: 'toggle-twingrave8', descriptionId: 'twingrave8-description' },
        { toggleButtonId: 'toggle-twingrave9', descriptionId: 'twingrave9-description' }
    ];

    // Apply the toggle function to each item
    toggleItems.forEach(item => {
        toggleDescription(item.toggleButtonId, item.descriptionId);
    });
});