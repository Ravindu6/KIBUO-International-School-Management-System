<?php 
include('partials/_header.php'); 
include('config.php'); // Ensure database connection is included
?>

<!-- Sidebar -->
<?php include('partials/_sidebar.php'); ?>
<input type="hidden" value="6" id="checkFileName">
<!-- End of Sidebar -->

<!-- Main Content -->
<div class="content">
    <!-- Navbar -->
    <?php include("partials/_navbar.php"); ?>
    <!-- End of Navbar -->

    <main>
        <div class="header">
            <div class="left">
                <h1>Financials</h1>
                <ul class="breadcrumb">
                    <li><a href="#"></a></li>
                </ul>
            </div>
        </div>

        <div class="bottom-data">
            <div class="orders">

                <!-- Nav tabs -->
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="income-tab" data-bs-toggle="tab" data-bs-target="#income"
                            type="button" role="tab" aria-controls="income" aria-selected="true">Income Type</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expense"
                            type="button" role="tab" aria-controls="expense" aria-selected="false">Expense Type</button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Income Form -->
                    <div class="tab-pane active" id="income" role="tabpanel" aria-labelledby="income-tab">
                        <br>
                        <div class="form-container">
                            <h3>Income Details</h3>
                            <hr><br>
                            <div class="container">
                                <label for="income_code">Code</label>
                                <input type="text" class="form-control" id="income_code" placeholder="Enter Code" required>
                            </div>
                            <br>
                            <div class="container">
                                <label for="income_description">Description</label>
                                <textarea class="form-control" id="income_description" rows="3" placeholder="Enter Description"></textarea>
                            </div>
                            <br>
                            <div class="container">
                                <button class="btn btn-success" id="submit-income-btn">Submit</button>
                            </div>
                        </div>
                    </div>

                    <!-- Expense Form -->
                    <div class="tab-pane" id="expense" role="tabpanel" aria-labelledby="expense-tab">
                        <br>
                        <div class="form-container">
                            <h3>Expense Details</h3>
                            <hr><br>
                            <div class="container">
                                <label for="expense_code">Code</label>
                                <input type="text" class="form-control" id="expense_code" placeholder="Enter Code" required>
                            </div>
                            <br>
                            <div class="container">
                                <label for="expense_description">Description</label>
                                <textarea class="form-control" id="expense_description" rows="3" placeholder="Enter Description"></textarea>
                            </div>
                            <br>
                            <div class="container">
                                <button class="btn btn-success" id="submit-expense-btn">Submit</button>
                            </div>
                        </div>
                    </div>

                </div> <!-- End of tab-content -->
            </div> <!-- End of orders -->
        </div> <!-- End of bottom-data -->
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("submit-income-btn").addEventListener("click", function () {
        submitFinancialData("income");
    });

    document.getElementById("submit-expense-btn").addEventListener("click", function () {
        submitFinancialData("expense");
    });

    function submitFinancialData(type) {
        let code = document.getElementById(type + "_code").value.trim();
        let description = document.getElementById(type + "_description").value.trim();

        if (code === "" || description === "") {
            alert("All fields are required!");
            return;
        }

        let formData = new FormData();
        formData.append("type", type);
        formData.append("code", code);
        formData.append("description", description);

        fetch("../assets/add_financial_type.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                alert("Successfully added!");
                location.reload();
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error("Error:", error));
    }
});
</script>

<?php include('partials/_footer.php'); ?>

 <!--CREATE TABLE financial_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('income', 'expense') NOT NULL,
    code VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);-->
