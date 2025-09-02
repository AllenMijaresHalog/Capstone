document.addEventListener('DOMContentLoaded', function () {
    var careServiceModal = document.getElementById('careServiceModal');
    var careServiceForm = document.getElementById('careServiceForm'); // Not present in the Blade template
    var viewCareServiceContent = document.getElementById('viewCareServiceContent');
    var modalTitle = document.getElementById('careServiceModalLabel');
    var saveButton = document.getElementById('saveButton');
    var updateButton = document.getElementById('updateButton');

    // Retrieve routes from data attributes
    var storeUrl = careServiceModal.getAttribute('data-store-url');
    var updateUrlTemplate = careServiceModal.getAttribute('data-update-url-template');

    careServiceModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var action = button.getAttribute('data-action');
        var modalTitleText = '';

        // Hide all sections initially
        var careServiceTabs = document.getElementById('careServiceTabs');
        var careServiceTabsContent = document.getElementById('careServiceTabsContent');
        var editCareServiceForm = document.getElementById('editCareServiceForm');
        var viewCareServiceContent = document.getElementById('viewCareServiceContent');

        if (careServiceTabs) careServiceTabs.classList.add('d-none');
        if (careServiceTabsContent) careServiceTabsContent.classList.add('d-none');
        if (editCareServiceForm) editCareServiceForm.style.display = 'none';
        if (viewCareServiceContent) viewCareServiceContent.style.display = 'none';

        if (action === 'add') {
            modalTitleText = 'Add New Care Service';
            // Show tabs and forms
            if (careServiceTabs) careServiceTabs.classList.remove('d-none');
            if (careServiceTabsContent) careServiceTabsContent.classList.remove('d-none');

            // Reset forms
            var tombCareForm = document.getElementById('tombCareForm');
            var nicheCareForm = document.getElementById('nicheCareForm');
            if (tombCareForm) tombCareForm.reset();
            if (nicheCareForm) nicheCareForm.reset();

            // Activate Tomb Care tab by default
            var tombCareTab = document.getElementById('tomb-care-tab');
            if (tombCareTab) {
                var bootstrapTab = new bootstrap.Tab(tombCareTab);
                bootstrapTab.show();
            }

            // Show Save button
            if (saveButton) saveButton.classList.remove('d-none');

            // Set Save button action
            if (saveButton) {
                saveButton.onclick = function () {
                    var activeTab = document.querySelector('#careServiceTabs .nav-link.active');
                    if (activeTab) {
                        var target = activeTab.getAttribute('data-bs-target');
                        if (target === '#tomb-care') {
                            var form = document.getElementById('tombCareForm');
                            if (form) form.submit();
                        } else if (target === '#niche-care') {
                            var form = document.getElementById('nicheCareForm');
                            if (form) form.submit();
                        }
                    }
                };
            }
        } else if (action === 'edit') {
            modalTitleText = 'Edit Care Service';

            // Show edit form
            if (editCareServiceForm) editCareServiceForm.style.display = 'block';

            // Show Update button
            if (updateButton) updateButton.classList.remove('d-none');

            // Populate edit form with data
            var careId = button.getAttribute('data-id');
            var careType = button.getAttribute('data-care-type');
            var description = button.getAttribute('data-description');
            var priceDescription = button.getAttribute('data-price-description');

            var editServiceId = document.getElementById('editServiceId');
            var editCareType = document.getElementById('editCareType');
            var editDescription = document.getElementById('editDescription');
            var editPriceDescription = document.getElementById('editPriceDescription');

            if (editServiceId) editServiceId.value = careId;
            if (editCareType) editCareType.value = careType;
            if (editDescription) editDescription.value = description;
            if (editPriceDescription) editPriceDescription.value = priceDescription;

            // Update form action using the update URL template
            var updateAction = updateUrlTemplate.replace(':id', careId);
            editCareServiceForm.setAttribute('action', updateAction);

            // Add method spoofing for PUT if not already present
            var existingMethodInput = editCareServiceForm.querySelector('input[name="_method"]');
            if (!existingMethodInput) {
                var methodInput = document.createElement('input');
                methodInput.setAttribute('type', 'hidden');
                methodInput.setAttribute('name', '_method');
                methodInput.setAttribute('value', 'PUT');
                editCareServiceForm.appendChild(methodInput);
            }

            // Set Update button action
            if (updateButton) {
                updateButton.onclick = function () {
                    editCareServiceForm.submit();
                };
            }
        } else if (action === 'view') {
            modalTitleText = 'View Care Service';

            // Show view content
            if (viewCareServiceContent) viewCareServiceContent.style.display = 'block';

            // Populate view content
            var careType = button.getAttribute('data-care-type');
            var description = button.getAttribute('data-description');
            var priceDescription = button.getAttribute('data-price-description');

            var viewCareType = document.getElementById('view-care-type');
            var viewDescription = document.getElementById('view-description');
            var viewPriceDescription = document.getElementById('view-price-description');

            if (viewCareType) viewCareType.innerText = careType;
            if (viewDescription) viewDescription.innerText = description;
            if (viewPriceDescription) viewPriceDescription.innerText = priceDescription;
        }

        // Update modal title
        if (modalTitleText) {
            modalTitle.innerText = modalTitleText;
        }
    });

    // Reset the modal when hidden
    careServiceModal.addEventListener('hidden.bs.modal', function () {
        // Hide all sections
        var careServiceTabs = document.getElementById('careServiceTabs');
        var careServiceTabsContent = document.getElementById('careServiceTabsContent');
        var editCareServiceForm = document.getElementById('editCareServiceForm');
        var viewCareServiceContent = document.getElementById('viewCareServiceContent');
        var saveButton = document.getElementById('saveButton');
        var updateButton = document.getElementById('updateButton');

        if (careServiceTabs) careServiceTabs.classList.add('d-none');
        if (careServiceTabsContent) careServiceTabsContent.classList.add('d-none');
        if (editCareServiceForm) editCareServiceForm.style.display = 'none';
        if (viewCareServiceContent) viewCareServiceContent.style.display = 'none';
        if (saveButton) saveButton.classList.add('d-none');
        if (updateButton) updateButton.classList.add('d-none');

        // Reset forms
        var tombCareForm = document.getElementById('tombCareForm');
        var nicheCareForm = document.getElementById('nicheCareForm');
        var editCareServiceFormElement = document.getElementById('editCareServiceForm');
        if (tombCareForm) tombCareForm.reset();
        if (nicheCareForm) nicheCareForm.reset();
        if (editCareServiceFormElement) editCareServiceFormElement.reset();

        // Remove hidden _method fields if any
        var methodInputs = document.querySelectorAll('#editCareServiceForm input[name="_method"]');
        methodInputs.forEach(function(input) {
            input.remove();
        });

        // Reset form action and method
        if (tombCareForm) tombCareForm.setAttribute('action', storeUrl);
        if (nicheCareForm) nicheCareForm.setAttribute('action', storeUrl);
        if (editCareServiceFormElement) {
            editCareServiceFormElement.setAttribute('action', '');
            editCareServiceFormElement.setAttribute('method', 'POST');
        }

        // Reset careType hidden inputs
        var tombCareCareType = tombCareForm.querySelector('input[name="careType"]');
        var nicheCareCareType = nicheCareForm.querySelector('input[name="careType"]');
        if (tombCareCareType) tombCareCareType.value = 'Tomb Care';
        if (nicheCareCareType) nicheCareCareType.value = 'Niche Care';
    });
});