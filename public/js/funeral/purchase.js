document.addEventListener("DOMContentLoaded", function () {
    console.log("funeral-purchase.js is loaded and running"); // Debugging log

    // Select necessary elements
    const funeralPurchaseModal = document.getElementById("funeralPurchaseModal");
    const funeralPurchaseForm = document.getElementById("funeralPurchaseForm");
    const modalTitleElement = document.getElementById("funeralPurchaseModalLabel");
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

    funeralPurchaseModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute("data-action");
        const baseUrl = funeralPurchaseModal.getAttribute("data-base-url");

        console.log("Action:", action);

        // Reset form state
        funeralPurchaseForm.reset();
        viewContent.style.display = "none";
        funeralPurchaseForm.style.display = "block";
        currentImageContainer.style.display = "none";
        submitButton.style.display = "inline-block";

        // Remove existing hidden _method field if present
        let methodField = funeralPurchaseForm.querySelector('input[name="_method"]');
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
    funeralPurchaseModal.addEventListener("hidden.bs.modal", resetModal);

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
        modalTitleElement.textContent = "Add New Service/Product";
        submitButton.textContent = "Add Service/Product";
        // Ensure the image field is required during add
        document.getElementById("image").setAttribute("required", "required");
        funeralPurchaseForm.setAttribute("action", baseUrl);
        funeralPurchaseForm.setAttribute("method", "POST");
    }

    function configureModalForEdit(button, baseUrl) {
        modalTitleElement.textContent = "Edit Service/Product";
        submitButton.textContent = "Update Service/Product";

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

        funeralPurchaseForm.setAttribute("action", `${baseUrl}/${itemId}`);
        addHiddenMethodField("PUT");

        // **Remove the 'required' attribute from the image field during edit**
        document.getElementById("image").removeAttribute("required");
    }

    function configureModalForView(button) {
        modalTitleElement.textContent = "View Service/Product";
        submitButton.style.display = "none";
        funeralPurchaseForm.style.display = "none";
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
        funeralPurchaseForm.appendChild(methodField);
    }

    function resetModal() {
        funeralPurchaseForm.reset();
        funeralPurchaseForm.style.display = "block";
        viewContent.style.display = "none";
        currentImageContainer.style.display = "none";
        submitButton.style.display = "block";
        submitButton.textContent = "Add Service/Product";

        const methodField = funeralPurchaseForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        enableFormFields();
        funeralPurchaseForm.classList.remove("was-validated");

        // **Ensure the image field is required only during add operations**
        const action = funeralPurchaseModal.getAttribute("data-action");
        if (action === "add") {
            document.getElementById("image").setAttribute("required", "required");
        } else {
            document.getElementById("image").removeAttribute("required");
        }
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