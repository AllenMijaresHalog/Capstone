document.addEventListener('DOMContentLoaded', function () {
    console.log('flowershop-flowers.js is loaded and running');

    // Select necessary elements
    const flowerModal = document.getElementById('flowerModal');
    const flowerForm = document.getElementById('flowerForm');
    const modalTitleElement = document.getElementById('flowerModalLabel');
    const submitButton = document.getElementById('modal-submit-button');
    const currentImageContainer = document.getElementById('current-image');
    const statusFieldContainer = document.getElementById('status-field'); 
    const statusSelect = document.getElementById('status');

    const viewContent = document.getElementById('viewContent');
    const viewImage = document.getElementById('view-image');
    const viewName = document.getElementById('view-name');
    const viewDescription = document.getElementById('view-description');
    const viewPrice = document.getElementById('view-price');
    const viewDate = document.getElementById('view-date');

    flowerModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute('data-action');
        const baseUrl = flowerModal.getAttribute('data-base-url');

        console.log('Action:', action);

        flowerForm.reset();
        viewContent.style.display = 'none';
        flowerForm.style.display = 'block';
        submitButton.style.display = 'inline-block';
        currentImageContainer.style.display = 'none';
        statusFieldContainer.style.display = 'none'; 

        let methodField = flowerForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        enableFormFields();

        if (action === 'add') {
            configureModalForAdd(baseUrl);
        } else if (action === 'edit') {
            configureModalForEdit(button, baseUrl);
        } else if (action === 'view') {
            configureModalForView(button);
        }
    });

    flowerModal.addEventListener('hidden.bs.modal', resetModal);

    initializeBootstrapValidation();

    function enableFormFields() {
        document.getElementById('name').removeAttribute('disabled');
        document.getElementById('description').removeAttribute('disabled');
        document.getElementById('price').removeAttribute('disabled');
        document.getElementById('image').removeAttribute('disabled');
    }

    function configureModalForAdd(baseUrl) {
        modalTitleElement.textContent = 'Add New Flower';
        submitButton.textContent = 'Add Flower';
        document.getElementById('image').setAttribute('required', 'required'); 
        flowerForm.setAttribute('action', baseUrl);
        flowerForm.setAttribute('method', 'POST');
        
        statusFieldContainer.style.display = 'none';
    }

    function configureModalForEdit(button, baseUrl) {
        modalTitleElement.textContent = 'Edit Flower';
        submitButton.textContent = 'Update Flower';

        removeRequiredAttributes();

        const itemId = button.getAttribute('data-item-id');
        const name = button.getAttribute('data-name');
        const description = button.getAttribute('data-description');
        const price = button.getAttribute('data-price');
        const image = button.getAttribute('data-image');
        const status = button.getAttribute('data-status'); // Get status from data attribute

        document.getElementById('item_id').value = itemId;
        document.getElementById('name').value = name;
        document.getElementById('description').value = description;
        document.getElementById('price').value = price;
        statusSelect.value = status || 'Available'; 

        if (image) {
            currentImageContainer.style.display = 'block';
            currentImageContainer.querySelector('img').src = '/storage/' + image;
        }

        statusFieldContainer.style.display = 'block';

        flowerForm.setAttribute('action', `${baseUrl}/${itemId}`);
        addHiddenMethodField('PUT');
    }

    function configureModalForView(button) {
        modalTitleElement.textContent = 'View Flower';
        submitButton.style.display = 'none';
        flowerForm.style.display = 'none';
        viewContent.style.display = 'block';

        viewName.textContent = button.getAttribute('data-name');
        viewDescription.textContent = button.getAttribute('data-description');
        viewPrice.textContent = parseFloat(button.getAttribute('data-price')).toFixed(2);
        viewDate.textContent = button.getAttribute('data-date');

        const image = button.getAttribute('data-image');
        if (image) {
            viewImage.src = '/storage/' + image;
            viewImage.style.display = 'block';
        } else {
            viewImage.style.display = 'none';
        }
    }

    function addHiddenMethodField(method) {
        const methodField = document.createElement('input');
        methodField.setAttribute('type', 'hidden'); 
        methodField.setAttribute('name', '_method');
        methodField.setAttribute('value', method);
        flowerForm.appendChild(methodField);
    }

    function resetModal() {
        flowerForm.reset();
        flowerForm.style.display = 'block';
        viewContent.style.display = 'none';
        submitButton.style.display = 'inline-block';
        currentImageContainer.style.display = 'none';
        submitButton.textContent = 'Add Flower';

        const methodField = flowerForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        enableFormFields();
        removeRequiredAttributes();
        flowerForm.classList.remove('was-validated');
    }

    function removeRequiredAttributes() {
        document.getElementById('name').removeAttribute('required');
        document.getElementById('description').removeAttribute('required');
        document.getElementById('price').removeAttribute('required');
        document.getElementById('image').removeAttribute('required');
    }

    function initializeBootstrapValidation() {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation');

        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            }, false);
        });
    }

    function ucfirst(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
});