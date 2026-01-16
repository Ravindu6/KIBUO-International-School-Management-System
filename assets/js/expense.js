document.getElementById('expenseForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission

    let expenseType = document.getElementById('expense_type').value;
    let voucherNo = document.getElementById('voucher_no').value;
    let amount = document.getElementById('amount').value;
    let expenseDate = document.getElementById('expense_date').value;

    if (!expenseType || !voucherNo || !amount || !expenseDate) {
        alert("Please fill in all required fields.");
        return;
    }

    // If all fields are valid, submit the form
    this.submit();
});
