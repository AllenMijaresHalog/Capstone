function updateLabel() {
    const dropdown = document.getElementById("type");
    const selectedText = dropdown.options[dropdown.selectedIndex].text + " Burial Name";
    document.getElementById("name-label").textContent = selectedText;
}

function updateRowPlaceOptions() {
    const burialSpaceType = document.getElementById("type").value;
    const rowPlaceSelect = document.getElementById("row_place");

    // Clear existing options
    rowPlaceSelect.innerHTML = '<option value="">Select Row Place</option>';

    if (burialSpaceType === "Columbarium" || burialSpaceType === "Renovated") {
        const options = [
            { value: "Top", text: "Top" },
            { value: "Middle", text: "Middle" },
            { value: "Bottom", text: "Bottom" },
            { value: "Double", text: "Double Row" },
        ];

        options.forEach((option) => {
            const opt = document.createElement("option");
            opt.value = option.value;
            opt.textContent = option.text;
            rowPlaceSelect.appendChild(opt);
        });
    } else if (burialSpaceType === "Rental") {
        const options = [
            { value: "Stacked", text: "Stacked" },
            { value: "Single", text: "Single/Standalone" },
        ];
        options.forEach((option) => {
            const opt = document.createElement("option");
            opt.value = option.value;
            opt.textContent = option.text;
            rowPlaceSelect.appendChild(opt);
        });
    } else if (burialSpaceType === "Other") {
        const option = document.createElement("option");
        option.value = "Single";
        option.textContent = "Single/Standalone";
        rowPlaceSelect.appendChild(option);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const costModal = document.getElementById("costModal");
    const costForm = document.getElementById("costForm");
    const modalTitleElement = document.getElementById("costModalLabel");
    const submitButton = document.getElementById("modal-submit-button");

    costModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const action = button.getAttribute("data-action");
        const baseUrl = costModal.getAttribute("data-base-url");

        // Remove existing hidden _method field, if any
        let methodField = costForm.querySelector('input[name="_method"]');
        if (methodField) methodField.remove();

        // Reset form fields
        ["name", "type", "row_place", "amount"].forEach((id) => {
            const field = document.getElementById(id);
            field.value = "";
            field.removeAttribute("disabled");
        });

        if (action === "add") {
            modalTitleElement.textContent = "Add Burial Cost";
            submitButton.textContent = "Add Cost";
            submitButton.style.display = "block";

            // Set form action for adding
            costForm.setAttribute("action", baseUrl);
            costForm.removeAttribute("data-method"); 
        } else if (action === "edit") {
            const costId = button.getAttribute("data-cost-id");
            const burialSpaceType = button.getAttribute("data-burialspace-type") || "";
            const typeName = button.getAttribute("data-type-name") || "";
            const rowName = button.getAttribute("data-row-name") || "";
            const amount = button.getAttribute("data-amount") || "";

            modalTitleElement.textContent = "Edit Burial Cost";
            submitButton.textContent = "Update Cost";
            submitButton.style.display = "block";

            const typeSelect = document.getElementById("type");
            typeSelect.value = burialSpaceType;

            updateRowPlaceOptions();

            const rowPlaceSelect = document.getElementById("row_place");
            rowPlaceSelect.value = rowName;

            const nameInput = document.getElementById("name");
            nameInput.value = typeName;

            const amountInput = document.getElementById("amount");
            amountInput.value = amount;

            costForm.setAttribute("action", `${baseUrl}/${costId}`);

            methodField = document.createElement("input");
            methodField.setAttribute("type", "hidden");
            methodField.setAttribute("name", "_method");
            methodField.setAttribute("value", "PUT");
            costForm.appendChild(methodField);
        }
    });
});