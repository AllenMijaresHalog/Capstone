document.addEventListener('DOMContentLoaded', function () {
    console.log('caretaker-deceased-record.js is loaded and running'); // Debugging log

    // Select necessary elements
    const deceasedModal = document.getElementById('deceasedModal');
    const deceasedForm = document.getElementById('deceasedForm');
    const modalTitleElement = document.getElementById('deceasedModalLabel');
    const submitButton = document.getElementById('modal-submit-button');

    const viewContent = document.getElementById('viewContent');
    const viewFName = document.getElementById('view-fname');
    const viewMName = document.getElementById('view-mname');
    const viewLName = document.getElementById('view-lname');
    const viewBirthDate = document.getElementById('view-birthdate');
    const viewDeathDate = document.getElementById('view-deathdate');
    const viewLocation = document.getElementById('view-location');
    const viewNumber = document.getElementById('view-number');
    const viewAddress = document.getElementById('view-address');

    // Ensure routes are defined
    if (!window.deceasedRoutes || !window.deceasedRoutes.index || !window.deceasedRoutes.store) {
        console.error('Deceased routes are not defined.');
        return;
    }

    deceasedModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Button that triggered the modal
        const action = button.getAttribute('data-action'); // 'add', 'edit', 'view'

        console.log('Action:', action); // Debugging log

        // Reset the form and hide viewContent on each modal opening
        deceasedForm.reset();
        viewContent.style.display = 'none';
        deceasedForm.style.display = 'block';
        submitButton.style.display = 'inline-block';

        // Remove any existing hidden _method field (for PUT requests during edits)
        let methodField = deceasedForm.querySelector('input[name="_method"]');
        if (methodField) {
            methodField.remove();
        }

        // Ensure all form fields are enabled (in case they were disabled in view mode)
        document.getElementById('first_dname').removeAttribute('disabled');
        document.getElementById('middle_dname').removeAttribute('disabled');
        document.getElementById('last_dname').removeAttribute('disabled');
        document.getElementById('birth_date').removeAttribute('disabled');
        document.getElementById('death_date').removeAttribute('disabled');
        document.getElementById('location').removeAttribute('disabled');

        if (action === 'add') {
            // Configure modal for adding a new deceased record
            modalTitleElement.textContent = 'Add Record';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Add Deceased';

            // Show form and hide viewContent
            deceasedForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Set form action for adding
            deceasedForm.setAttribute('action', window.deceasedRoutes.store); // URL for creating a new deceased record
            deceasedForm.setAttribute('method', 'POST');
        } else if (action === 'edit') {
            // Configure modal for editing an existing deceased record
            const deceasedId = button.getAttribute('data-deceased-id');
            const first_dname = button.getAttribute('data-fname');
            const middle_dname = button.getAttribute('data-mname');
            const last_dname = button.getAttribute('data-lname');
            const birth_date = button.getAttribute('data-birthdate');
            const death_date = button.getAttribute('data-deathdate');
            const location = button.getAttribute('data-location');

            modalTitleElement.textContent = 'Edit Deceased';
            submitButton.style.display = 'block';
            submitButton.textContent = 'Update Deceased';

            // Show form and hide viewContent
            deceasedForm.style.display = 'block';
            viewContent.style.display = 'none';

            // Populate form fields with existing data
            document.getElementById('deceased_id').value = deceasedId;
            document.getElementById('first_dname').value = first_dname;
            document.getElementById('middle_dname').value = middle_dname;
            document.getElementById('last_dname').value = last_dname;
            document.getElementById('birth_date').value = birth_date;
            document.getElementById('death_date').value = death_date;
            document.getElementById('location').value = location;

            // Disable fields except Location
            document.getElementById('first_dname').setAttribute('disabled', 'disabled');
            document.getElementById('middle_dname').setAttribute('disabled', 'disabled');
            document.getElementById('last_dname').setAttribute('disabled', 'disabled');
            document.getElementById('birth_date').setAttribute('disabled', 'disabled');
            document.getElementById('death_date').setAttribute('disabled', 'disabled');
            document.getElementById('location').removeAttribute('disabled');

            // Set form action for updating (append the deceased ID)
            deceasedForm.setAttribute('action', `${window.deceasedRoutes.update}/${deceasedId}`);
            deceasedForm.setAttribute('method', 'POST'); // Use POST, but Laravel will treat it as PUT with _method

            // Add hidden _method field for PUT request
            methodField = document.createElement('input');
            methodField.setAttribute('type', 'hidden');
            methodField.setAttribute('name', '_method');
            methodField.setAttribute('value', 'PUT');
            methodField.setAttribute('id', 'method_field');
            deceasedForm.appendChild(methodField);
        } else if (action === 'view') {
            // Configure modal for viewing a deceased record
            const first_dname = button.getAttribute('data-fname');
            const middle_dname = button.getAttribute('data-mname');
            const last_dname = button.getAttribute('data-lname');
            const birth_date = button.getAttribute('data-birthdate');
            const death_date = button.getAttribute('data-deathdate');
            const location = button.getAttribute('data-location');
            const Number = button.getAttribute('data-number');
            const Address = button.getAttribute('data-address');

            modalTitleElement.textContent = 'View Deceased';
            submitButton.style.display = 'none'; // Hide submit button in view mode

            // Hide form and show viewContent
            deceasedForm.style.display = 'none';
            viewContent.style.display = 'block';

            // Populate viewContent section
            viewFName.textContent = first_dname;
            viewMName.textContent = middle_dname;
            viewLName.textContent = last_dname;
            viewBirthDate.textContent = birth_date;
            viewDeathDate.textContent = death_date;
            viewLocation.textContent = location;
            viewNumber.textContent = Number;
            viewAddress.textContent = Address;
        }
    });

    // Reset the modal when hidden
    deceasedModal.addEventListener('hidden.bs.modal', function () {
        // Reset the form
        deceasedForm.reset();
        deceasedForm.style.display = 'block';
        viewContent.style.display = 'none';
        submitButton.style.display = 'block';
        submitButton.textContent = 'Add Deceased'; // Reset to default

        // Remove any hidden _method field
        const methodField = document.getElementById('method_field');
        if (methodField) {
            methodField.remove();
        }

        // Ensure all form fields are enabled
        document.getElementById('first_dname').removeAttribute('disabled');
        document.getElementById('middle_dname').removeAttribute('disabled');
        document.getElementById('last_dname').removeAttribute('disabled');
        document.getElementById('birth_date').removeAttribute('disabled');
        document.getElementById('death_date').removeAttribute('disabled');
        document.getElementById('location').removeAttribute('disabled');

        // Reset Bootstrap validation states
        deceasedForm.classList.remove('was-validated');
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

    // Real-time search handler
    $('#search').on('keyup', function() {
        var search = $(this).val();

        // Send an AJAX request to the server as the user types
        $.ajax({
            url: window.deceasedRoutes.index, // Use the global route variable
            type: "GET", // HTTP method
            data: {
                search: search // Data sent to the server: the current search input
            },
            success: function(data) {
                var results = $('#results');
                results.empty(); // Clear the current search results

                if (data.length > 0) {
                    // If matching records are found, loop through them and display in the table
                    $.each(data, function(index, deceased) {
                        var phoneNumber = 'No deceased family phone number available';
                        var address = 'No deceased family address available';

                        // Check if familyInfo exists and then assign phone number and address
                        if (deceased.users && deceased.users[0]?.familyInfo) {
                            phoneNumber = deceased.users[0].familyInfo.phone_number || phoneNumber;
                            address = deceased.users[0].familyInfo.address || address;
                        }

                        results.append(
                            '<tr>' +
                                '<td class="text-center font-body">' + deceased.first_dname + ' ' + deceased.middle_dname + ' ' + deceased.last_dname + '</td>' +
                                '<td class="text-center font-body">' + deceased.birth_date + '</td>' +
                                '<td class="text-center font-body">' + deceased.death_date + '</td>' +
                                '<td class="text-center font-body">' + deceased.location + '</td>' +
                                '<td class="text-center">' +
                                    // View Button
                                    '<a href="#" class="text-dark me-2" style="text-decoration: none" ' +
                                    'data-bs-toggle="modal" ' +
                                    'data-bs-target="#deceasedModal" ' +
                                    'data-action="view" ' +
                                    'data-deceased-id="' + deceased.id + '" ' +
                                    'data-fname="' + deceased.first_dname + '" ' +
                                    'data-mname="' + deceased.middle_dname + '" ' +
                                    'data-lname="' + deceased.last_dname + '" ' +
                                    'data-birthdate="' + deceased.birth_date + '" ' +
                                    'data-deathdate="' + deceased.death_date + '" ' +
                                    'data-location="' + deceased.location + '" ' +
                                    'data-number="' + phoneNumber + '" ' +
                                    'data-address="' + address + '" ' +
                                    'title="View Deceased">' +
                                        '<i class="bi bi-eye-fill"></i>' +
                                    '</a>' +

                                    // Edit Button
                                    '<a href="#" class="text-warning me-2" style="text-decoration: none" ' +
                                    'data-bs-toggle="modal" ' +
                                    'data-bs-target="#deceasedModal" ' +
                                    'data-action="edit" ' +
                                    'data-deceased-id="' + deceased.id + '" ' +
                                    'data-fname="' + deceased.first_dname + '" ' +
                                    'data-mname="' + deceased.middle_dname + '" ' +
                                    'data-lname="' + deceased.last_dname + '" ' +
                                    'data-birthdate="' + deceased.birth_date + '" ' +
                                    'data-deathdate="' + deceased.death_date + '" ' +
                                    'data-location="' + deceased.location + '" ' +
                                    'title="Edit Deceased">' +
                                        '<i class="bi bi-pencil-square"></i>' +
                                    '</a>' +

                                    // Delete Button
                                    '<form action="' + window.deceasedRoutes.destroy + '/' + deceased.id + '" method="POST" class="d-inline">' +
                                        '<input type="hidden" name="_token" value="' + window.csrfToken + '">' +
                                        '<input type="hidden" name="_method" value="DELETE">' +
                                        '<button type="submit" onclick="return confirm(\'Are you sure you want to delete this deceased record?\');" class="btn btn-link text-danger p-0" title="Delete Deceased">' +
                                            '<i class="bi bi-trash-fill"></i>' +
                                        '</button>' +
                                    '</form>' +
                                '</td>' +
                            '</tr>'
                        );
                    });
                } else {
                    // If no matching records are found, show a "No records found" message
                    results.append('<tr><td colspan="5" class="text-center font-body" style="font-size: 19px">No records found.</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching deceased records:', error);
            }
        });
    });
});