document.addEventListener("DOMContentLoaded", function () {
    console.log("funeral-caskets-urns.js is loaded and running"); // Debugging log

    // Select necessary elements
    const casketUrnModal = document.getElementById("casketUrnModal");
    const casketUrnForm = document.getElementById("casketUrnForm");
    const modalTitleElement = document.getElementById("casketUrnModalLabel");
    const submitButton = document.getElementById("modal-submit-button");
    const currentImageContainer = document.getElementById("current-image");

    const viewContent = document.getElementById("viewContent");
    const viewImage = document.getElementById("view-image");
    const viewName = document.getElementById("view-name");
    const viewType = document.getElementById("view-type");
    const viewDescription = document.getElementById("view-description");
    const viewPriceDescription = document.getElementById("view-price-description");
    const viewPrice = document.getElementById("view-price");
    const viewDate = document.getElementById("view-date");

    casketUrnModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute("data-action");
        const baseUrl = casketUrnModal.getAttribute("data-base-url");

        console.log("Action:", action);

        // Reset form state
        casketUrnForm.reset();
        viewContent.style.display = "none";
        casketUrnForm.style.display = "block";
        submitButton.style.display = "inline-block";
        currentImageContainer.style.display = "none";

        // Remove existing hidden _method field if present
        let methodField = casketUrnForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        // Ensure all form fields are enabled
        enableFormFields();

        if (action === "add") {
            configureModalForAdd(baseUrl);
        } else if (action === "edit") {
            configureModalForEdit(button, baseUrl);
        } else if (action === "view") {
            configureModalForView(button);
        }
    });

    // Modal reset on hide
    casketUrnModal.addEventListener("hidden.bs.modal", resetModal);

    // Bootstrap form validation
    initializeBootstrapValidation();

    function enableFormFields() {
        document.getElementById("name").removeAttribute("disabled");
        document.getElementById("type").removeAttribute("disabled");
        document.getElementById("description").removeAttribute("disabled");
        document.getElementById("price_description").removeAttribute("disabled");
        document.getElementById("price").removeAttribute("disabled");
        document.getElementById("image").removeAttribute("disabled");
    }

    function configureModalForAdd(baseUrl) {
        modalTitleElement.textContent = "Add New Casket/Urn";
        submitButton.textContent = "Add Casket/Urn";
        document.getElementById("image").setAttribute("required", "required"); // Only required for new entries
        casketUrnForm.setAttribute("action", baseUrl);
        casketUrnForm.setAttribute("method", "POST");
    }

    function configureModalForEdit(button, baseUrl) {
        modalTitleElement.textContent = "Edit Casket/Urn";
        submitButton.textContent = "Update Casket/Urn";

        // Remove required attributes for all fields in edit mode
        removeRequiredAttributes();

        const itemId = button.getAttribute("data-item-id");
        const name = button.getAttribute("data-name");
        const type = button.getAttribute("data-type");
        const description = button.getAttribute("data-description");
        const priceDescription = button.getAttribute("data-price-description");
        const price = button.getAttribute("data-price");
        const image = button.getAttribute("data-image");

        document.getElementById("item_id").value = itemId;
        document.getElementById("name").value = name;
        document.getElementById("type").value = type;
        document.getElementById("description").value = description;
        document.getElementById("price_description").value = priceDescription;
        document.getElementById("price").value = price;

        if (image) {
            currentImageContainer.style.display = "block";
            currentImageContainer.querySelector("img").src = "/storage/" + image;
        }

        casketUrnForm.setAttribute("action", `${baseUrl}/${itemId}`);
        addHiddenMethodField("PUT");
    }

    function configureModalForView(button) {
        modalTitleElement.textContent = "View Casket/Urn";
        submitButton.style.display = "none";
        casketUrnForm.style.display = "none";
        viewContent.style.display = "block";

        viewName.textContent = button.getAttribute("data-name");
        viewType.textContent = ucfirst(button.getAttribute("data-type"));
        viewDescription.textContent = button.getAttribute("data-description");
        viewPriceDescription.textContent = button.getAttribute("data-price-description");
        viewPrice.textContent = parseFloat(button.getAttribute("data-price")).toFixed(2);
        viewDate.textContent = button.getAttribute("data-date");

        const image = button.getAttribute("data-image");
        if (image) {
            viewImage.src = "/storage/" + image;
            viewImage.style.display = "block";
        } else {
            viewImage.style.display = "none";
        }
    }

    function addHiddenMethodField(method) {
        const methodField = document.createElement("input");
        methodField.setAttribute("type", "hidden");
        methodField.setAttribute("name", "_method");
        methodField.setAttribute("value", method);
        casketUrnForm.appendChild(methodField);
    }

    function resetModal() {
        casketUrnForm.reset();
        casketUrnForm.style.display = "block";
        viewContent.style.display = "none";
        submitButton.style.display = "inline-block";
        currentImageContainer.style.display = "none";
        submitButton.textContent = "Add Casket/Urn";

        const methodField = casketUrnForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        enableFormFields();
        removeRequiredAttributes(); // Ensure required attributes are removed for editing
        casketUrnForm.classList.remove("was-validated");
    }

    function removeRequiredAttributes() {
        document.getElementById("name").removeAttribute("required");
        document.getElementById("type").removeAttribute("required");
        document.getElementById("description").removeAttribute("required");
        document.getElementById("price_description").removeAttribute("required");
        document.getElementById("price").removeAttribute("required");
        document.getElementById("image").removeAttribute("required");
    }

    function initializeBootstrapValidation() {
        "use strict";
        const forms = document.querySelectorAll(".needs-validation");

        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener(
                "submit",
                function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }

                    form.classList.add("was-validated");
                },
                false
            );
        });
    }

    function ucfirst(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
});