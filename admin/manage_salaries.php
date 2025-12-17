<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$tableQuery = "CREATE TABLE IF NOT EXISTS salary_record (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    basic_salary DECIMAL(10,2) NOT NULL,
    allowances DECIMAL(10,2) DEFAULT 0,
    deductions DECIMAL(10,2) DEFAULT 0,
    net_salary DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $tableQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_salary'])) {
        $staff_id = intval($_POST['staff_id']);
        $salary_amount = floatval($_POST['basic_salary']);
        $month = mysqli_real_escape_string($conn, $_POST['payment_date']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);

        $query = "INSERT INTO salary_record (salary_amount, month, status, Staff_idStaff)
                  VALUES ($salary_amount, '$month', '$status', $staff_id)";

        if (mysqli_query($conn, $query)) {
            $success = "Salary record added successfully!";
        } else {
            $error = "Error adding salary record: " . mysqli_error($conn);
        }
    }
}

$salaries_query = "SELECT sr.*, s.first_name, s.last_name, s.role
                   FROM salary_record sr
                   LEFT JOIN Staff s ON sr.Staff_idStaff = s.idStaff
                   ORDER BY sr.month DESC";
$salaries_result = mysqli_query($conn, $salaries_query);

$staff_result = false;
$staff_query = "SELECT idStaff, first_name, last_name, role FROM Staff ORDER BY first_name, last_name";
$staff_result_temp = mysqli_query($conn, $staff_query);
if ($staff_result_temp) {
    $staff_result = $staff_result_temp;
}
if ($staff_result_temp) {
    $staff_result = $staff_result_temp;
}

$total_salaries = 0;
$total_salaries_query = "SELECT SUM(salary_amount) as total FROM salary_record WHERE status = 'paid'";
$total_salaries_result = mysqli_query($conn, $total_salaries_query);
if ($total_salaries_result && mysqli_num_rows($total_salaries_result) > 0) {
    $total_salaries_data = mysqli_fetch_assoc($total_salaries_result);
    $total_salaries = $total_salaries_data['total'] ?: 0;
}

$current_month_salaries = 0;
$current_month = date('Y-m');
$current_month_salaries_query = "SELECT SUM(salary_amount) as total FROM salary_record WHERE status = 'paid' AND month LIKE '$current_month%'";
$current_month_salaries_result = mysqli_query($conn, $current_month_salaries_query);
if ($current_month_salaries_result && mysqli_num_rows($current_month_salaries_result) > 0) {
    $current_month_salaries_data = mysqli_fetch_assoc($current_month_salaries_result);
    $current_month_salaries = $current_month_salaries_data['total'] ?: 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Records - Admin Dashboard</title>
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
                    <li><a href="manage_expenses.php">Expenses</a></li>
                    <li><a href="manage_salaries.php" class="active">Salary Records</a></li>
                </div>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>Salary Records Management</h1>
            <p class="welcome-text">Manage and track employee salary payments and records.</p>

            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Salaries Paid</h3>
                    <p class="stat-number">PKR <?php echo number_format($total_salaries, 2); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Current Month Salaries</h3>
                    <p class="stat-number">PKR <?php echo number_format($current_month_salaries, 2); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Salary Records</h3>
                    <p class="stat-number"><?php echo $salaries_result ? mysqli_num_rows($salaries_result) : 0; ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>Add New Salary Record</h3>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="staff_id">Employee</label>
                            <select name="staff_id" id="staff_id" required>
                                <option value="">Select Employee</option>
                                <?php if ($staff_result): mysqli_data_seek($staff_result, 0); ?>
                                <?php while($staff = mysqli_fetch_assoc($staff_result)): ?>
                                <option value="<?php echo $staff['idStaff']; ?>">
                                    <?php echo $staff['first_name'] . ' ' . $staff['last_name'] . ' (' . ucfirst($staff['role']) . ')'; ?>
                                </option>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <option value="" disabled>No employees found</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="basic_salary">Salary Amount (PKR)</label>
                            <input type="number" name="basic_salary" id="basic_salary" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="payment_date">Payment Month</label>
                            <input type="month" name="payment_date" id="payment_date" value="<?php echo date('Y-m'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" required>
                                <option value="paid">Paid</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="add_salary" class="btn btn-primary">Add Salary Record</button>
                </form>
            </div>

            <div class="info-card">
                <h3>Salary Records</h3>
                <?php if ($salaries_result && mysqli_num_rows($salaries_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Salary Amount</th>
                            <th>Month</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($salary = mysqli_fetch_assoc($salaries_result)): ?>
                        <tr>
                            <td><?php echo $salary['idSalary_record']; ?></td>
                            <td><?php echo htmlspecialchars($salary['first_name'] . ' ' . $salary['last_name']); ?></td>
                            <td><?php echo ucfirst($salary['role']); ?></td>
                            <td><strong>PKR <?php echo number_format($salary['salary_amount'], 2); ?></strong></td>
                            <td><?php echo $salary['month']; ?></td>
                            <td><span class="status-badge status-<?php echo $salary['status'] == 'paid' ? 'delivered' : 'pending'; ?>"><?php echo ucfirst($salary['status']); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No salary records found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>