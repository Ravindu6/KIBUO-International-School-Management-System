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
                <h1>Expenses</h1>
            </div>
        </div>
        <div class="bottom-data">
            <div class="orders">
                <div class="tab-content">
                    <div class="tab-pane active" id="profile" role="tabpanel" tabindex="0">
                        <div class="showAttendence">
                            <br>
                            <div class="header">
                                <i class='bx bx-wallet'></i>
                                <h3>Expenses</h3>
                            </div>
                            <hr><br>

                            <!-- Expense Form -->
                            <div class="container">
                                <form action="add_expenses.php" method="POST" id="expenseForm">
                                    <div class="row g-3 align-items-center">
                                        <!-- Expense Type (Dropdown) -->
                                        <div class="col-md-6">
                                            <label for="expense_type" class="form-label">Expense Type</label>
                                            <select class="form-select" name="expense_type" id="expense_type" required>
                                                <option value="">Select Expense Type</option>
                                                <?php
                                                $query = "SELECT code, description FROM financial_types WHERE type='expense'";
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
                                            <label for="expense_date" class="form-label">Select Date</label>
                                            <input type="date" id="expense_date" class="form-control" name="expense_date" required>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>

                            <hr class="text-danger">
                            
                            <!-- Expense List -->
                            <?php
include('config.php');
?>

<div class="container">
    <h4>Expenses Records</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Voucher No</th>
                <th>Expense Type</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $expenseQuery = "
                SELECT 
                    e.voucher_no, 
                    f.description AS expense_type, 
                    e.description, 
                    e.amount, 
                    e.expense_date
                FROM 
                    expense e
                INNER JOIN 
                    financial_types f ON e.expense_type = f.code
                WHERE 
                    f.type = 'expense'
                ORDER BY 
                    e.created_at DESC
            ";

            $expenseResult = mysqli_query($conn, $expenseQuery);
            if (mysqli_num_rows($expenseResult) > 0) {
                while ($row = mysqli_fetch_assoc($expenseResult)) {
                    echo "<tr>
                            <td>{$row['voucher_no']}</td>
                            <td>{$row['expense_type']}</td>
                            <td>{$row['description']}</td>
                            <td>RS {$row['amount']}</td>
                            <td>{$row['expense_date']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No expense records found.</td></tr>";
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

<script src="../assets/js/expense.js"></script>
<?php include('partials/_footer.php'); ?>


<!--CREATE TABLE expense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_type CHAR(50) NOT NULL,
    voucher_no CHAR(50) NOT NULL UNIQUE,
    description TEXT,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expense_type) REFERENCES financial_types(code) ON DELETE CASCADE
);
