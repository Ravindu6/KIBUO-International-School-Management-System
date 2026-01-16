<?php 
include('partials/_header.php'); 
include('partials/_sidebar.php'); 
include('config.php'); 
?>

<input type="hidden" value="9" id="checkFileName">

<div class="content">
    <?php include("partials/_navbar.php"); ?>
    <main>
        <div class="header">
            <div class="left">
                <h1>Income</h1>
            </div>
        </div>
        <div class="bottom-data">
            <div class="orders">
                <div class="tab-content">
                    <div class="tab-pane active" id="profile" role="tabpanel" tabindex="0">
                        <div class="showAttendence">
                            <br>
                            <div class="header">
                                <i class='bx bx-money'></i>
                                <h3>Income</h3>
                            </div>
                            <hr><br>

                            <!-- Income Form -->
                            <div class="container">
                                <form action="add_income.php" method="POST" id="incomeForm">
                                    <div class="row g-3 align-items-center">
                                        <!-- Income Type (Dropdown) -->
                                        <div class="col-md-6">
                                            <label for="income_type" class="form-label">Income Type</label>
                                            <select class="form-select" name="income_type" id="income_type" required>
                                                <option value="">Select Income Type</option>
                                                <?php
                                                $query = "SELECT code, description FROM financial_types WHERE type='income'";
                                                $result = mysqli_query($conn, $query);
                                                if ($result) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        echo "<option value='{$row['code']}'>{$row['description']}</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Voucher No -->
                                        <div class="col-md-6">
                                            <label for="voucher_no" class="form-label">Voucher No</label>
                                            <input type="text" class="form-control" id="voucher_no" name="voucher_no" required>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-md-12">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                        </div>

                                        <!-- Amount -->
                                        <div class="col-md-6">
                                            <label for="amount" class="form-label">Amount (RS)</label>
                                            <input type="number" id="amount" class="form-control" name="amount" min="0" step="1000" required>
                                        </div>

                                        <!-- Date -->
                                        <div class="col-md-6">
                                            <label for="income_date" class="form-label">Select Date</label>
                                            <input type="date" id="income_date" class="form-control" name="income_date" required>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>

                            <hr class="text-danger">
                            
                            <!-- Income List -->
                            <div class="container">
    <h4>Income Records</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query to join `income` and `financial_types` tables
            $incomeQuery = "
                SELECT 
                    f.code, 
                    i.description, 
                    i.amount, 
                    i.income_date AS created_at 
                FROM 
                    income i
                INNER JOIN 
                    financial_types f ON i.income_type = f.code
                WHERE 
                    f.type = 'income'
                ORDER BY 
                    i.created_at DESC
            ";

            $incomeResult = mysqli_query($conn, $incomeQuery);
            if (mysqli_num_rows($incomeResult) > 0) {
                while ($row = mysqli_fetch_assoc($incomeResult)) {
                    echo "<tr>
                            <td>{$row['code']}</td>
                            <td>{$row['description']}</td>
                            <td>RS {$row['amount']}</td>
                            <td>{$row['created_at']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4' class='text-center'>No income records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/income.js"></script>
<?php include('partials/_footer.php'); ?>

<!--CREATE TABLE income (
    id INT AUTO_INCREMENT PRIMARY KEY,
    income_type VARCHAR(50) NOT NULL,  -- Reduced size from 255 to 50
    voucher_no VARCHAR(100) NOT NULL UNIQUE,  -- Reduced from 255 to 100
    description TEXT,
    amount DECIMAL(10,2) NOT NULL,
    income_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (income_type) REFERENCES financial_types(code) ON DELETE CASCADE
);-->
