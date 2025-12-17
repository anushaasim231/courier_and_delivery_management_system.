<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_budget'])) {
        $allocated = floatval($_POST['allocated']);
        $used = floatval($_POST['used']);
        $remaining = $allocated - $used;
        $month = mysqli_real_escape_string($conn, $_POST['month']);
        $branch_id = intval($_POST['branch_id']);

        $query = "INSERT INTO Budget (allocated, used, remaining, month, Branches_idBranches)
                  VALUES ($allocated, $used, $remaining, '$month', $branch_id)";

        if (mysqli_query($conn, $query)) {
            $success = "Budget entry added successfully!";
        } else {
            $error = "Error adding budget entry: " . mysqli_error($conn);
        }
    }
}

$budget_query = "SELECT b.*, br.name as branch_name
                 FROM Budget b
                 LEFT JOIN Branches br ON b.Branches_idBranches = br.idBranches
                 ORDER BY b.month DESC";
$budget_result = mysqli_query($conn, $budget_query);

$total_budget = 0;
$total_budget_query = "SELECT SUM(remaining) as total FROM Budget";
$total_budget_result = mysqli_query($conn, $total_budget_query);
if ($total_budget_result && mysqli_num_rows($total_budget_result) > 0) {
    $total_budget_data = mysqli_fetch_assoc($total_budget_result);
    $total_budget = $total_budget_data['total'] ?: 0;
}

$branches_query = "SELECT idBranches, name FROM Branches ORDER BY name";
$branches_result = mysqli_query($conn, $branches_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Management - Admin Dashboard</title>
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
                    <li><a href="manage_budget.php" class="active">General Budget</a></li>
                    <li><a href="manage_expenses.php">Expenses</a></li>
                    <li><a href="manage_salaries.php">Salary Records</a></li>
                </div>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>General Budget Management</h1>
            <p class="welcome-text">Manage and monitor general budget entries (income and expenses).</p>

            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Net Budget</h3>
                    <p class="stat-number">PKR <?php echo number_format($total_budget, 2); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Budget Entries</h3>
                    <p class="stat-number"><?php echo $budget_result ? mysqli_num_rows($budget_result) : 0; ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>Add New Budget Entry</h3>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="branch_id">Branch</label>
                            <select name="branch_id" id="branch_id" required>
                                <option value="">Select Branch</option>
                                <?php mysqli_data_seek($branches_result, 0); // Reset pointer
                                while ($branch = mysqli_fetch_assoc($branches_result)): ?>
                                    <option value="<?php echo $branch['idBranches']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="month">Month & Year</label>
                            <select name="month" id="month" required>
                                <option value="">Select Month</option>
                                <option value="October 2024">October 2024</option>
                                <option value="November 2024">November 2024</option>
                                <option value="December 2024">December 2024</option>
                                <option value="January 2025">January 2025</option>
                                <option value="February 2025">February 2025</option>
                                <option value="March 2025">March 2025</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="allocated">Allocated Amount (PKR)</label>
                            <input type="number" name="allocated" id="allocated" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="used">Used Amount (PKR)</label>
                            <input type="number" name="used" id="used" step="0.01" min="0" value="0" required>
                        </div>
                    </div>
                    <button type="submit" name="add_budget" class="btn btn-primary">Add Budget Entry</button>
                </form>
            </div>

            <div class="info-card">
                <h3>Budget Entries</h3>
                <?php if (mysqli_num_rows($budget_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Branch</th>
                            <th>Allocated</th>
                            <th>Used</th>
                            <th>Remaining</th>
                            <th>Month</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($budget = mysqli_fetch_assoc($budget_result)): ?>
                        <tr>
                            <td><?php echo $budget['idBudget']; ?></td>
                            <td><?php echo htmlspecialchars($budget['branch_name'] ?? 'N/A'); ?></td>
                            <td>PKR <?php echo number_format($budget['allocated'], 2); ?></td>
                            <td>PKR <?php echo number_format($budget['used'], 2); ?></td>
                            <td>PKR <?php echo number_format($budget['remaining'], 2); ?></td>
                            <td><?php echo $budget['month']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No budget entries found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>