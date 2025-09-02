document.addEventListener('DOMContentLoaded', function () {
    const announcementModal = document.getElementById('announcementModal');
    const announcementForm = document.getElementById('announcementForm');
    const viewContent = document.getElementById('viewContent');
    const modalSubmitButton = document.getElementById('modal-submit-button');
    const announcementModalLabel = document.getElementById('announcementModalLabel');
    const currentImageContainer = document.getElementById('current-image');

    // Elements within viewContent
    const viewImage = document.getElementById('view-announcement-image');
    const viewTitle = document.getElementById('view-announcement-title');
    const viewDescription = document.getElementById('view-announcement-content');
    const viewType = document.getElementById('view-announcement-type');
    const viewDate = document.getElementById('view-announcement-date');

    announcementModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute('data-action');
        const baseUrl = announcementModal.getAttribute('data-base-url');

        // Reset the form and view content
        announcementForm.reset();
        viewContent.style.display = 'none';
        announcementForm.style.display = 'block';
        currentImageContainer.style.display = 'none';
        modalSubmitButton.style.display = 'inline-block';

        // Remove any existing hidden _method field
        let methodField = document.getElementById('method_field');
        if (methodField) {
            methodField.remove();
        }

        if (action === 'add') {
            // Configure modal for adding a new announcement
            announcementModalLabel.textContent = 'Create New Announcement';
            modalSubmitButton.textContent = 'Create Announcement';
            announcementForm.setAttribute('action', baseUrl);
            announcementForm.setAttribute('method', 'POST');

            // Ensure the form is visible and view content is hidden
            announcementForm.style.display = 'block';
            viewContent.style.display = 'none';
            modalSubmitButton.style.display = 'inline-block';
        } else if (action === 'edit') {
            // Configure modal for editing an existing announcement
            announcementModalLabel.textContent = 'Edit Announcement';
            modalSubmitButton.textContent = 'Update Announcement';

            // Retrieve data attributes from the clicked button
            const announceId = button.getAttribute('data-announcement-id');
            const announceTitle = button.getAttribute('data-announcement-title');
            const announceContent = button.getAttribute('data-announcement-content');
            const announceType = button.getAttribute('data-announcement-type');
            const announceImg = button.getAttribute('data-announcement-img');
            const createdAt = button.getAttribute('data-created-at');

            // Populate the form fields with existing data
            document.getElementById('announcement_id').value = announceId;
            document.getElementById('announce_title').value = announceTitle;
            document.getElementById('content').value = announceContent;
            document.getElementById('type').value = announceType;

            // Handle current image display
            if (announceImg) {
                currentImageContainer.style.display = 'block';
                currentImageContainer.querySelector('img').src = '/images/announcements/' + announceImg;
            } else {
                currentImageContainer.style.display = 'none';
            }

            // Set form action and method for editing
            announcementForm.setAttribute('action', `${baseUrl}/${announceId}`);
            announcementForm.setAttribute('method', 'POST');

            // Add hidden _method field for PUT request
            methodField = document.createElement('input');
            methodField.setAttribute('type', 'hidden');
            methodField.setAttribute('name', '_method');
            methodField.setAttribute('value', 'PUT');
            methodField.setAttribute('id', 'method_field');
            announcementForm.appendChild(methodField);

            // Ensure the form is visible and view content is hidden
            announcementForm.style.display = 'block';
            viewContent.style.display = 'none';
            modalSubmitButton.style.display = 'inline-block';
        } else if (action === 'view') {
            // Configure modal for viewing an announcement
            announcementModalLabel.textContent = 'View Announcement';
            modalSubmitButton.style.display = 'none'; // Hide submit button in view mode

            // Hide form and show viewContent
            announcementForm.style.display = 'none';
            viewContent.style.display = 'block';

            // Retrieve data attributes from the clicked button
            const announceTitle = button.getAttribute('data-announcement-title');
            const announceContent = button.getAttribute('data-announcement-content');
            const announceType = button.getAttribute('data-announcement-type');
            const announceImg = button.getAttribute('data-announcement-img');
            const createdAt = button.getAttribute('data-created-at');

            // Populate the view fields
            viewTitle.textContent = announceTitle;
            viewDescription.textContent = announceContent;
            viewType.textContent = announceType;
            viewDate.textContent = createdAt || 'N/A';

            // Handle the announcement image in view mode
            if (announceImg) {
                viewImage.src = '/images/announcements/' + announceImg;
                viewImage.style.display = 'block';
            } else {
                viewImage.src = '';
                viewImage.style.display = 'none';
            }
        }
    });

    // Reset the modal when hidden
    announcementModal.addEventListener('hidden.bs.modal', function () {
        announcementForm.reset();
        viewContent.style.display = 'none';
        announcementForm.style.display = 'block';
        currentImageContainer.style.display = 'none';
        modalSubmitButton.style.display = 'inline-block';
        announcementModalLabel.textContent = 'Create New Announcement';
        modalSubmitButton.textContent = 'Create Announcement';

        // Remove the hidden _method field if it exists
        const methodField = document.getElementById('method_field');
        if (methodField) {
            methodField.remove();
        }

        // Reset Bootstrap validation states
        announcementForm.classList.remove('was-validated');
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