<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$customers = mysqli_query($conn, "SELECT c.*, u.username
                                  FROM Customer c
                                  LEFT JOIN Users u ON c.Users_idUsers = u.idUsers
                                  ORDER BY c.idCustomer DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Customers</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_branches.php">Manage Branches</a></li>
                <li><a href="manage_staff.php">Manage Staff</a></li>
                <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
                <li><a href="manage_customers.php" class="active">View Customers</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>All Customers</h1>

            <div class="info-card">
                <h3>Customer List</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Street</th>
                            <th>City</th>
                            <th>Province</th>
                            <th>Postal Code</th>
                            <th>Username</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($customer = mysqli_fetch_assoc($customers)): ?>
                        <tr>
                            <td><?php echo $customer['idCustomer']; ?></td>
                            <td><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></td>
                            <td><?php echo $customer['phone']; ?></td>
                            <td><?php echo $customer['street_address']; ?></td>
                            <td><?php echo $customer['city']; ?></td>
                            <td><?php echo $customer['state']; ?></td>
                            <td><?php echo $customer['postal_code']; ?></td>
                            <td><?php echo $customer['username']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>