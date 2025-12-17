<?php
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$tableQuery = "CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    expense_date DATE NOT NULL,
    vendor VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $tableQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_expense'])) {
        $amount = floatval($_POST['amount']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $expense_date = mysqli_real_escape_string($conn, $_POST['expense_date']);
        $branch_id = 1;

        $query = "INSERT INTO expenses (amount, description, date, Branches_idBranches)
                  VALUES ($amount, '$description', '$expense_date', $branch_id)";

        if (mysqli_query($conn, $query)) {
            $success = "Expense entry added successfully!";
        } else {
            $error = "Error adding expense entry: " . mysqli_error($conn);
        }
    }
}

$expenses_query = "SELECT * FROM expenses ORDER BY date DESC";
$expenses_result = mysqli_query($conn, $expenses_query);

$total_expenses = 0;
$total_expenses_query = "SELECT SUM(amount) as total FROM expenses";
$total_expenses_result = mysqli_query($conn, $total_expenses_query);
if ($total_expenses_result && mysqli_num_rows($total_expenses_result) > 0) {
    $total_expenses_data = mysqli_fetch_assoc($total_expenses_result);
    $total_expenses = $total_expenses_data['total'] ?: 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses Management - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
                <div class="user-info">Welcome, <?php echo $_SESSION['username']; ?></div>
            </div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_branches.php">Manage Branches</a></li>
                <li><a href="manage_staff.php">Manage Staff</a></li>
                <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
                <li><a href="manage_customers.php">View Customers</a></li>
                <div class="sidebar-section">
                    <h4>Financial Management</h4>
                    <li><a href="manage_budget.php">General Budget</a></li>
                    <li><a href="manage_expenses.php" class="active">Expenses</a></li>
                    <li><a href="manage_salaries.php">Salary Records</a></li>
                </div>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>Expenses Management</h1>
            <p class="welcome-text">Track and manage all business expenses.</p>

            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Expenses</h3>
                    <p class="stat-number">PKR <?php echo number_format($total_expenses, 2); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Expense Entries</h3>
                    <p class="stat-number"><?php echo mysqli_num_rows($expenses_result); ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>Add New Expense</h3>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Amount (PKR)</label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="expense_date">Expense Date</label>
                            <input type="date" name="expense_date" id="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="3" maxlength="100"></textarea>
                    </div>
                    <button type="submit" name="add_expense" class="btn btn-primary">Add Expense</button>
                </form>
            </div>

            <div class="info-card">
                <h3>Expense Records</h3>
                <?php if (mysqli_num_rows($expenses_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($expense = mysqli_fetch_assoc($expenses_result)): ?>
                        <tr>
                            <td><?php echo $expense['idExpenses']; ?></td>
                            <td><strong>PKR <?php echo number_format($expense['amount'], 2); ?></strong></td>
                            <td><?php echo htmlspecialchars($expense['description']); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($expense['date'])); ?></td>
                            <td><?php echo $expense['Branches_idBranches']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No expense entries found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>