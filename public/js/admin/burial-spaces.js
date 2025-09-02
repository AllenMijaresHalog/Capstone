// public/js/admin-burial-spaces.js

document.addEventListener('DOMContentLoaded', function () {
    console.log('burial-space.js is loaded and running'); // Debugging log

    // Select necessary elements
    const burialSpaceModal = document.getElementById('burialSpaceModal');
    const burialSpaceForm = document.getElementById('burialSpaceForm');
    const modalTitle = document.getElementById('burialSpaceModalLabel');
    const submitButton = document.getElementById('modal-submit-button');
    const currentImageSection = document.getElementById('current-image');

    const viewContent = document.getElementById('viewContent');
    const viewImage = document.getElementById('view-burial-space-image');
    const viewName = document.getElementById('view-burial-space-name');
    const viewType = document.getElementById('view-burial-space-type');
    const viewDescription = document.getElementById('view-burial-space-description');
    const viewDate = document.getElementById('view-burial-space-date');

    burialSpaceModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute('data-action');
        
        // Reset the form and hide viewContent on each modal opening
        burialSpaceForm.reset();
        currentImageSection.style.display = 'none'; // Hide image section by default
        viewContent.style.display = 'none'; // Hide view content by default

        // Remove any existing hidden _method field (for PUT requests during edits)
        const methodField = burialSpaceForm.querySelector('input[name="_method"]');
        if (methodField) {
            methodField.remove();
        }

        // Ensure all form fields are enabled (in case they were disabled in view mode)
        document.getElementById('name').removeAttribute('disabled');
        document.getElementById('type').removeAttribute('disabled');
        document.getElementById('description').removeAttribute('disabled');
        document.getElementById('image').removeAttribute('disabled');

        if (action === 'add') {
            // Add New Burial Space
            modalTitle.textContent = 'Add New Burial Space';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Add Burial Space';

            // Show form and hide viewContent
            burialSpaceForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Set form action for adding
            burialSpaceForm.setAttribute('action', '/admin/burial-spaces');
            burialSpaceForm.setAttribute('method', 'POST');
        } else if (action === 'edit') {
            // Edit Burial Space
            const burialSpaceId = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const type = button.getAttribute('data-type');
            const description = button.getAttribute('data-description');
            const image = button.getAttribute('data-image');

            modalTitle.textContent = 'Edit Burial Space';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Update Burial Space';

            // Show form and hide viewContent
            burialSpaceForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Populate form fields
            document.getElementById('burial_space_id').value = burialSpaceId;
            document.getElementById('name').value = name;
            document.getElementById('type').value = type;
            document.getElementById('description').value = description;

            // If there's an image, display it
            if (image) {
                currentImageSection.style.display = 'block';
                currentImageSection.querySelector('img').src = '/images/burial-spaces/' + image;
            }

            // Set form action for updating (include the hidden _method field for PUT)
            burialSpaceForm.setAttribute('action', '/admin/burial-spaces/' + burialSpaceId);
            const methodInput = document.createElement('input');
            methodInput.setAttribute('type', 'hidden');
            methodInput.setAttribute('name', '_method');
            methodInput.setAttribute('value', 'PUT');
            burialSpaceForm.appendChild(methodInput);
        } else if (action === 'view') {
            // View Burial Space
            const name = button.getAttribute('data-burial-space-name');
            const type = button.getAttribute('data-type');
            const description = button.getAttribute('data-description');
            const image = button.getAttribute('data-image');
            const createdAt = button.getAttribute('data-created-at');

            modalTitle.textContent = 'View Burial Space';
            submitButton.style.display = 'none'; // Hide submit button in view mode

            // Hide form and show viewContent
            burialSpaceForm.style.display = 'none';
            viewContent.style.display = 'block';

            // Populate viewContent section
            viewName.textContent = name;
            viewType.textContent = type;
            viewDescription.textContent = description;
            viewDate.textContent = createdAt;

            // Handle image display
            if (image) {
                viewImage.src = '/images/burial-spaces/' + image;
                viewImage.style.display = 'block';
            } else {
                viewImage.src = '';
                viewImage.style.display = 'none';
            }
        }
    });

    burialSpaceModal.addEventListener('hidden.bs.modal', function () {
        // Reset the form when the modal is hidden
        burialSpaceForm.reset();
        submitButton.style.display = 'block'; // Always show submit button after modal is hidden
        currentImageSection.style.display = 'none'; // Hide current image section
        viewContent.style.display = 'none'; // Hide view content section

        // Remove any disabled attributes in case of view mode
        document.getElementById('name').removeAttribute('disabled');
        document.getElementById('type').removeAttribute('disabled');
        document.getElementById('description').removeAttribute('disabled');
        document.getElementById('image').removeAttribute('disabled');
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