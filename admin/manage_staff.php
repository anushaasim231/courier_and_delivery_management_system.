<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = intval($_POST['id']);
    $user_id = intval($_POST['user_id']);

    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "DELETE FROM Staff WHERE idStaff=$id");
        mysqli_query($conn, "DELETE FROM Users WHERE idUsers=$user_id");
        mysqli_commit($conn);
        $success = "Staff deleted successfully!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Failed to delete staff!";
    }
}

$staff_list = mysqli_query($conn, "SELECT s.*, b.name as branch_name, u.username
                                    FROM Staff s
                                    LEFT JOIN Branches b ON s.Branches_idBranches = b.idBranches
                                    LEFT JOIN Users u ON s.Users_idUsers = u.idUsers
                                    ORDER BY s.idStaff DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_branches.php">Manage Branches</a></li>
                <li><a href="manage_staff.php" class="active">Manage Staff</a></li>
                <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
                <li><a href="manage_customers.php">View Customers</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Manage Staff</h1>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="info-card">
                <p><strong>Note:</strong> To add new staff members, use the <a href="../register.php">Registration Page</a> and select Staff or Admin role.</p>
            </div>

            <div class="info-card">
                <h3>All Staff Members</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>CNIC</th>
                            <th>Branch</th>
                            <th>Address</th>
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($staff = mysqli_fetch_assoc($staff_list)): ?>
                        <tr>
                            <td><?php echo $staff['idStaff']; ?></td>
                            <td><?php echo $staff['first_name'] . ' ' . $staff['last_name']; ?></td>
                            <td><?php echo ucfirst($staff['role']); ?></td>
                            <td><?php echo $staff['phone']; ?></td>
                            <td><?php echo $staff['CNIC']; ?></td>
                            <td><?php echo $staff['branch_name']; ?></td>
                            <td><?php echo $staff['street_address'] . ', ' . $staff['city']; ?></td>
                            <td><?php echo $staff['username']; ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $staff['idStaff']; ?>">
                                    <input type="hidden" name="user_id" value="<?php echo $staff['Users_idUsers']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>