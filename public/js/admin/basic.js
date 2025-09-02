document.addEventListener("DOMContentLoaded", function () {
    const paymentDateField = document.getElementById("payment_date");
    const startDateInput = document.getElementById("start_date_input");
    const endDateInput = document.getElementById("end_date_input");
    const durationField = document.getElementById("duration");

    function updateStartDate() {
        startDateInput.value = paymentDateField.value;
        calculateEndDate();
    }

    function calculateEndDate() {
        const startDateValue = paymentDateField.value;
        const durationValue = parseInt(durationField.value);

        if (startDateValue && durationValue) {
            const startDate = new Date(startDateValue);
            startDate.setMonth(startDate.getMonth() + durationValue);
            endDateInput.value = startDate.toISOString().split("T")[0];
        }
    }

    updateStartDate();

    paymentDateField.addEventListener("input", updateStartDate);
    durationField.addEventListener("change", calculateEndDate);
});

function showModal(modalId, data, fieldMappings) {
    for (const [fieldId, value] of Object.entries(fieldMappings)) {
        const element = document.getElementById(fieldId);
        if (element.tagName === "IMG") {
            element.src = value ? `/images/basic/${value}` : "";
            element.style.display = value ? "block" : "none";
        } else {
            element.innerText = value || "N/A";
        }
    }

    const modalElement = document.getElementById(modalId);
    const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    modal.show();
}

// View subscription details
function viewSubscriptionDetails(basics) {
    const fieldMappings = {
        "view-funeral-name": basics.funeral_name,
        "view-status": basics.status,
        "view-start-date": basics.start_date,
        "view-end-date": basics.end_date,
        "view-duration": basics.duration,
        "view-location": basics.location,
        "view-email": basics.email,
        "view-phone-number": basics.phone_number,
        "view-fb-page": basics.fb_page,
        "view-amount": basics.amount,
        "view-payment-date": basics.payment_date,
        "view-reciever": basics.reciever_name,
        "view-image": basics.image,
    };

    showModal("viewSubscriptionModal", basics, fieldMappings);
}

// Edit subscription details
function editSubscriptionDetails(basics) {
    const modal = document.getElementById("editSubscriptionModal");
    const baseUrl = modal.dataset.baseUrl;
    const form = document.getElementById("editSubscriptionForm");
    form.action = `${baseUrl}/${basics.id}`;

    document.getElementById("edit-funeral-name").value = basics.funeral_name;
    document.getElementById("edit-location").value = basics.location;
    document.getElementById("edit-email").value = basics.email;
    document.getElementById("edit-phone-number").value = basics.phone_number;
    document.getElementById("edit-fb-page").value = basics.fb_page;

    const currentImageContainer = document.getElementById("current-image");
    const currentImage = currentImageContainer.querySelector("img");
    currentImageContainer.style.display = basics.image ? "block" : "none";
    currentImage.src = basics.image ? `/images/basic/${basics.image}` : "";

    showModal("editSubscriptionModal");
}
function renewSubscription(basics) {
    const modal = document.getElementById("renewSubscriptionModal");
    const baseUrl = modal.dataset.baseUrl;
    const form = document.getElementById("renewSubscriptionForm");
    form.action = `${baseUrl}/${basics.id}`;
    document.getElementById("renew-funeral-name").value = basics.funeral_name;

    const currentDate = new Date().toISOString().split("T")[0];
    const endDate = basics.end_date;
    const renewStartDateInput = document.getElementById("renew_start_date_input");
    const renewPaymentDateInput = document.getElementById("renew_payment_date");
    const durationField = document.getElementById("renew_duration");
    const renewEndDateInput = document.getElementById("renew_end_date_input");

    if (currentDate <= endDate) {
        renewStartDateInput.value = endDate;
    } else {
        renewStartDateInput.value = "";
    }

    function calculateDates() {
        const paymentDateValue = renewPaymentDateInput.value;
        const durationValue = parseInt(durationField.value);

        if (currentDate <= endDate) {
            renewStartDateInput.value = endDate;
        } else if (paymentDateValue) {
            renewStartDateInput.value = paymentDateValue;
        }

        if (renewStartDateInput.value && durationValue) {
            const startDate = new Date(renewStartDateInput.value);
            startDate.setMonth(startDate.getMonth() + durationValue);
            renewEndDateInput.value = startDate.toISOString().split("T")[0];
        }
    }

    renewPaymentDateInput.addEventListener("input", calculateDates);
    durationField.addEventListener("change", calculateDates);

    calculateDates();

    showModal("renewSubscriptionModal");
}