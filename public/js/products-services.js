
            // Function to hide all sections
            function hideAllSections() {
                document.getElementById('casketUrnsSection').classList.add('hidden');
                document.getElementById('forPurchaseSection').classList.add('hidden');
                document.getElementById('forRentSection').classList.add('hidden');
                document.getElementById('defaultImageSection').classList.add('hidden');
            }

            // Move active button slightly to the right
            function moveButtonRight(activeButton) {
                const buttons = document.querySelectorAll('.list-group-item');
                buttons.forEach(button => {
                    button.classList.remove('move-right');
                    button.classList.remove('active');
                });
                activeButton.classList.add('move-right');
                activeButton.classList.add('active');
            }

            // Function to toggle section visibility
            function toggleSection(buttonId, sectionId) {
                const button = document.getElementById(buttonId);
                const section = document.getElementById(sectionId);
                const defaultImageSection = document.getElementById('defaultImageSection');

                button.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Check if the section is already visible
                    const isVisible = !section.classList.contains('hidden');

                    // Hide all sections
                    hideAllSections();

                    if (isVisible) {
                        // If visible, hide it and remove button styling
                        section.classList.add('hidden');
                        defaultImageSection.classList.remove('hidden');
                        button.classList.remove('move-right');
                        button.classList.remove('active');
                    } else {
                        // If not visible, show it and apply button styling
                        section.classList.remove('hidden');
                        defaultImageSection.classList.add('hidden');
                        moveButtonRight(button);
                    }
                });
            }

            // Function to show default items and handle "Show More"/"Show Less"
            function showDefaultItems(containerId, showMoreButtonId, defaultItems) {
                const container = document.getElementById(containerId);
                const items = container.querySelectorAll('.col-md-4');
                const showMoreButton = document.getElementById(showMoreButtonId);

                // Initial display setup
                for (let i = 0; i < items.length; i++) {
                    if (i >= defaultItems) {
                        items[i].classList.add('hidden');
                    } else {
                        items[i].classList.remove('hidden');
                    }
                }

                // Show more/less functionality
                showMoreButton.addEventListener('click', function () {
                    const isShowingMore = showMoreButton.textContent === 'Show More';
                    if (isShowingMore) {
                        // Show all items
                        items.forEach(item => item.classList.remove('hidden'));
                        showMoreButton.textContent = 'Show Less';
                    } else {
                        // Hide items beyond defaultItems
                        for (let i = 0; i < items.length; i++) {
                            if (i >= defaultItems) {
                                items[i].classList.add('hidden');
                            }
                        }
                        showMoreButton.textContent = 'Show More';
                        // Scroll back to the top of the container
                        container.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            }

            // Initialize event listeners for each button and sections
            document.addEventListener('DOMContentLoaded', function () {
                // Toggle sections
                toggleSection('casketUrnsLink', 'casketUrnsSection');
                toggleSection('forPurchaseLink', 'forPurchaseSection');
                toggleSection('forRentLink', 'forRentSection');

                // Initialize item showing functionality for each section
                showDefaultItems('casketItems', 'showMoreCaskets', 6);
                showDefaultItems('urnItems', 'showMoreUrns', 6);
                showDefaultItems('productItems', 'showMoreProducts', 6);
                showDefaultItems('serviceItems', 'showMoreServices', 6);
                showDefaultItems('rentProductItems', 'showMoreRentProducts', 6);
                showDefaultItems('rentServiceItems', 'showMoreRentServices', 6);

                // Handle More Details button functionality
                document.querySelectorAll('.show-details').forEach(button => {
                    button.addEventListener('click', function () {
                        const name = this.getAttribute('data-name');
                        const description = this.getAttribute('data-description');
                        const price = this.getAttribute('data-price');

                        document.getElementById('modalProductName').textContent = name;
                        document.getElementById('modalProductDescription').textContent = description;
                        document.getElementById('modalProductPrice').textContent = price;

                        // Trigger the modal
                        const productModal = new bootstrap.Modal(document.getElementById('productModal'));
                        productModal.show();
                    });
                });
            });
        