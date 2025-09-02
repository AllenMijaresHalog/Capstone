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

function viewSubscriptionDetails(premiums) {
    const fields = {
        "view-name": premiums.user.username,
        "view-role": premiums.user.role,
        "view-status": premiums.status,
        "view-start-date": premiums.start_date || "N/A",
        "view-end-date": premiums.end_date || "N/A",
        "view-duration": premiums.duration || "N/A",
        "view-location": premiums.location || "N/A",
        "view-email": premiums.email || "N/A",
        "view-phone-number": premiums.phone_number || "N/A",
        "view-amount": premiums.amount || "N/A",
        "view-payment-date": premiums.payment_date || "N/A",
        "view-reciever": premiums.reciever_name || "N/A",
    };

    for (const [id, value] of Object.entries(fields)) {
        document.getElementById(id).innerText = value;
    }
    const modalElement = document.getElementById("viewSubscriptionModal");
    showModal(modalElement);
}

function showModal(modalElement) {
    let modal = bootstrap.Modal.getInstance(modalElement);
    if (!modal) {
        modal = new bootstrap.Modal(modalElement);
    }
    modal.show();
}
function renewSubscription(premiums) {
    const modal = document.getElementById("renewSubscriptionModal");
    const baseUrl = modal.dataset.baseUrl;
    const form = document.getElementById("renewSubscriptionForm");
    form.action = `${baseUrl}/${premiums.id}`;
    document.getElementById("renew-funeral-name").value = premiums.user.username;

    const currentDate = new Date().toISOString().split("T")[0];
    const endDate = premiums.end_date;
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