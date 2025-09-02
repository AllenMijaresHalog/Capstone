// public/js/admin-services.js

document.addEventListener('DOMContentLoaded', function () {
    console.log('admin-services.js is loaded and running'); // Debugging log

    // Select necessary elements
    const serviceModal = document.getElementById('serviceModal');
    const serviceForm = document.getElementById('serviceForm');
    const modalTitleElement = document.getElementById('serviceModalLabel');
    const submitButton = document.getElementById('modal-submit-button');
    const currentImageContainer = document.getElementById('current-image');

    const viewContent = document.getElementById('viewContent');
    const viewImage = document.getElementById('view-service-image');
    const viewName = document.getElementById('view-service-name');
    const viewDescription = document.getElementById('view-description');
    const viewPriceDescription = document.getElementById('view-price-description');

    serviceModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Button that triggered the modal
        const action = button.getAttribute('data-action'); // 'add', 'edit', 'view'
        const baseUrl = serviceModal.getAttribute('data-base-url'); // Base URL for services

        console.log('Action:', action); // Debugging log

        // Reset the form and hide viewContent on each modal opening
        serviceForm.reset();
        viewContent.style.display = 'none';
        serviceForm.style.display = 'block';
        currentImageContainer.style.display = 'none';
        submitButton.style.display = 'inline-block';

        // Remove any existing hidden _method field (for PUT requests during edits)
        let methodField = serviceForm.querySelector('input[name="_method"]');
        if (methodField) {
            methodField.remove();
        }

        // Ensure all form fields are enabled (in case they were disabled in view mode)
        document.getElementById('service_name').removeAttribute('disabled');
        document.getElementById('description').removeAttribute('disabled');
        document.getElementById('price_description').removeAttribute('disabled');
        document.getElementById('image').removeAttribute('disabled');

        if (action === 'add') {
            // Configure modal for adding a new service
            modalTitleElement.textContent = 'Add New Service';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Add Service';

            // Show form and hide viewContent
            serviceForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Set form action for adding
            serviceForm.setAttribute('action', baseUrl); // URL for creating a new service
            serviceForm.setAttribute('method', 'POST');
        } else if (action === 'edit') {
            // Configure modal for editing an existing service
            const serviceId = button.getAttribute('data-service-id');
            const serviceName = button.getAttribute('data-service-name');
            const description = button.getAttribute('data-description');
            const priceDescription = button.getAttribute('data-price-description');
            const image = button.getAttribute('data-image');

            modalTitleElement.textContent = 'Edit Service';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Update Service';

            // Show form and hide viewContent
            serviceForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Populate form fields with existing data
            document.getElementById('service_id').value = serviceId;
            document.getElementById('service_name').value = serviceName;
            document.getElementById('description').value = description;
            document.getElementById('price_description').value = priceDescription;

            // If there's an image, display it
            if (image) {
                currentImageContainer.style.display = 'block';
                currentImageContainer.querySelector('img').src = '/images/services/' + image;
            }

            // Set form action for updating (include the hidden _method field for PUT)
            serviceForm.setAttribute('action', `${baseUrl}/${serviceId}`);
            serviceForm.setAttribute('method', 'POST'); // Use POST, but Laravel will treat it as PUT with _method

            // Add hidden _method field for PUT request
            methodField = document.createElement('input');
            methodField.setAttribute('type', 'hidden');
            methodField.setAttribute('name', '_method');
            methodField.setAttribute('value', 'PUT');
            methodField.setAttribute('id', 'method_field');
            serviceForm.appendChild(methodField);
        } else if (action === 'view') {
            // Configure modal for viewing a service
            const serviceName = button.getAttribute('data-service-name');
            const description = button.getAttribute('data-description');
            const priceDescription = button.getAttribute('data-price-description');
            const image = button.getAttribute('data-image');

            modalTitleElement.textContent = 'View Service';
            submitButton.style.display = 'none'; // Hide submit button in view mode

            // Hide form and show viewContent
            serviceForm.style.display = 'none';
            viewContent.style.display = 'block';

            // Populate viewContent section
            viewName.textContent = serviceName;
            viewDescription.textContent = description;
            viewPriceDescription.textContent = priceDescription || 'N/A';

            // Handle image display
            if (image) {
                viewImage.src = '/images/services/' + image;
                viewImage.style.display = 'block';
            } else {
                viewImage.src = '';
                viewImage.style.display = 'none';
            }
        }

        // **Remove or Comment Out the Following Line**
        // This line is incorrect because it tries to set the textContent to a DOM element.
        // serviceModalLabel.textContent = modalTitle;
    });

    // Reset the modal when hidden
    serviceModal.addEventListener('hidden.bs.modal', function () {
        // Reset the form
        serviceForm.reset();
        serviceForm.style.display = 'block';
        viewContent.style.display = 'none';
        currentImageContainer.style.display = 'none';
        submitButton.style.display = 'block';
        submitButton.textContent = 'Add Service'; // Reset to default

        // Remove any hidden _method field
        const methodField = document.getElementById('method_field');
        if (methodField) {
            methodField.remove();
        }

        // Ensure all form fields are enabled
        document.getElementById('service_name').removeAttribute('disabled');
        document.getElementById('description').removeAttribute('disabled');
        document.getElementById('price_description').removeAttribute('disabled');
        document.getElementById('image').removeAttribute('disabled');

        // Reset Bootstrap validation states
        serviceForm.classList.remove('was-validated');
    });

    // Bootstrap Validation
    (function () {
        'use strict'

        const forms = document.querySelectorAll('.needs-validation')

        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
    })()
});