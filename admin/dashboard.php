<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$stats = [];
$stats['branches'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Branches"))['count'];
$stats['staff'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Staff"))['count'];
$stats['customers'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Customer"))['count'];
$stats['vehicles'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Vehicles"))['count'];

$recent_staff = mysqli_query($conn, "SELECT s.*, b.name as branch_name
                                     FROM Staff s
                                     LEFT JOIN Branches b ON s.Branches_idBranches = b.idBranches
                                     ORDER BY s.idStaff DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Courier MS</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="manage_branches.php">Manage Branches</a></li>
                <li><a href="manage_staff.php">Manage Staff</a></li>
                <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
                <li><a href="manage_customers.php">View Customers</a></li>
                <div class="sidebar-section">
                    <h4>Financial Management</h4>
                    <li><a href="manage_budget.php">General Budget</a></li>
                    <li><a href="manage_expenses.php">Expenses</a></li>
                    <li><a href="manage_salaries.php">Salary Records</a></li>
                </div>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h1>Admin Dashboard</h1>
            <p class="welcome-text">Welcome back, <?php echo $_SESSION['username']; ?>! Here's your system overview.</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Branches</h3>
                    <p class="stat-number"><?php echo $stats['branches']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Staff</h3>
                    <p class="stat-number"><?php echo $stats['staff']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Customers</h3>
                    <p class="stat-number"><?php echo $stats['customers']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Vehicles</h3>
                    <p class="stat-number"><?php echo $stats['vehicles']; ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>Recent Staff Members</h3>
                <?php if (mysqli_num_rows($recent_staff) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Branch</th>
                            <th>Phone</th>
                            <th>CNIC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($staff = mysqli_fetch_assoc($recent_staff)): ?>
                        <tr>
                            <td><?php echo $staff['idStaff']; ?></td>
                            <td><?php echo $staff['first_name'] . ' ' . $staff['last_name']; ?></td>
                            <td><?php echo ucfirst($staff['role']); ?></td>
                            <td><?php echo $staff['branch_name']; ?></td>
                            <td><?php echo $staff['phone']; ?></td>
                            <td><?php echo $staff['CNIC']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No staff members found.</p>
                <?php endif; ?>
            </div>

            <div class="info-card">
                <h3>Quick Actions</h3>
                <div class="quick-actions">
                    <a href="manage_branches.php" class="quick-action-card">
                        <div>+</div>
                        <h4>Add Branch</h4>
                    </a>
                    <a href="manage_vehicles.php" class="quick-action-card">
                        <div>+</div>
                        <h4>Add Vehicle</h4>
                    </a>
                    <a href="manage_staff.php" class="quick-action-card">
                        <div>+</div>
                        <h4>View Staff</h4>
                    </a>
                    <a href="manage_customers.php" class="quick-action-card">
                        <div>+</div>
                        <h4>View Customers</h4>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>