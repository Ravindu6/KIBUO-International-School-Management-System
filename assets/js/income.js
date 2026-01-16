document.addEventListener("DOMContentLoaded", function() {
    let today = new Date().toISOString().split('T')[0];
    document.getElementById("income_date").value = today;
});

document.getElementById("incomeForm").onsubmit = function() {
    let voucherNo = document.getElementById("voucher_no").value.trim();
    let amount = document.getElementById("amount").value;
    let date = document.getElementById("income_date").value;

    if (voucherNo === "") {
        alert("Voucher number is required!");
        return false;
    }
    if (amount === "" || amount <= 0) {
        alert("Please enter a valid income amount!");
        return false;
    }
    if (date === "") {
        alert("Please select a date!");
        return false;
    }

    return true; // Submit form if valid
};
