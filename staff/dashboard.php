<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../index.php");
    exit();
}

$staff_sql = "SELECT s.*,
                     b.name as branch_name,
                     b.city as branch_city,
                     b.state as branch_state,
                     b.phone as branch_phone,
                     b.street_address as branch_street
              FROM Staff s
              LEFT JOIN Branches b ON s.Branches_idBranches = b.idBranches
              WHERE s.Users_idUsers = " . intval($_SESSION['user_id']);
$staff_result = mysqli_query($conn, $staff_sql);

if (!$staff_result) {
    echo "<div style='color: red; text-align: center; margin: 50px;'>
            <h2>Database Error</h2>
            <p>Query failed: " . mysqli_error($conn) . "</p>
            <a href='../logout.php'>Logout</a>
          </div>";
    exit();
}

$staff = mysqli_fetch_assoc($staff_result);

if (!$staff) {
    $user_check = mysqli_query($conn, "SELECT * FROM Users WHERE idUsers = " . intval($_SESSION['user_id']));
    $user_data = mysqli_fetch_assoc($user_check);

    if ($user_data) {
        $branch_query = mysqli_query($conn, "SELECT idBranches FROM Branches LIMIT 1");
        $branch_data = mysqli_fetch_assoc($branch_query);
        $default_branch_id = $branch_data ? $branch_data['idBranches'] : 1;

        $create_staff_sql = "INSERT INTO Staff (Users_idUsers, Branches_idBranches, first_name, last_name, phone, CNIC, street_address, city, state, postal_code, role)
                            VALUES (" . intval($_SESSION['user_id']) . ", $default_branch_id, 'Staff', 'User', 'N/A', 'N/A', 'N/A', 'N/A', 'N/A', 'N/A', 'staff')";

        if (mysqli_query($conn, $create_staff_sql)) {
            $staff_result = mysqli_query($conn, $staff_sql);
            $staff = mysqli_fetch_assoc($staff_result);
        } else {
            echo "<div style='color: red; text-align: center; margin: 50px;'>
                    <h2>Auto-Creation Failed</h2>
                    <p>Could not create staff profile automatically.</p>
                    <p>Please contact administrator.</p>
                    <a href='../logout.php'>Logout</a>
                  </div>";
            exit();
        }
    } else {
        echo "<div style='color: red; text-align: center; margin: 50px;'>
                <h2>User Not Found</h2>
                <p>Your user account was not found in the database.</p>
                <a href='../logout.php'>Logout</a>
              </div>";
        exit();
    }
}

$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels"))['count'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE status='created'"))['count'];
$in_transit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE status='in_transit'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Courier MS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Staff Panel</h2>
                <div class="user-info"><?php echo htmlspecialchars(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? '')); ?></div>
            </div>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="manage_deliveries.php">My Deliveries</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h1>Staff Dashboard</h1>
            <p class="welcome-text">Welcome back, <?php echo htmlspecialchars($staff['first_name'] ?? 'Staff'); ?>! Ready to manage deliveries?</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>My Role</h3>
                    <p class="stat-number" style="font-size: 28px;"><?php echo ucfirst($staff['role'] ?? 'staff'); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Parcels</h3>
                    <p class="stat-number"><?php echo $total_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Created Parcels</h3>
                    <p class="stat-number"><?php echo $pending_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>In Transit</h3>
                    <p class="stat-number"><?php echo $in_transit; ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>My Profile Information</h3>
                <table>
                    <tr>
                        <td style="width: 200px;"><strong>Full Name</strong></td>
                        <td><?php echo htmlspecialchars(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? '')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Position</strong></td>
                        <td><?php echo ucfirst($staff['role'] ?? 'staff'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone</strong></td>
                        <td><?php echo htmlspecialchars($staff['phone'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>CNIC</strong></td>
                        <td><?php echo htmlspecialchars($staff['CNIC'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Address</strong></td>
                        <td><?php echo htmlspecialchars(($staff['street_address'] ?? '') . ', ' . ($staff['city'] ?? '') . ', ' . ($staff['state'] ?? '') . ' - ' . ($staff['postal_code'] ?? '')); ?></td>
                    </tr>
                </table>
            </div>

            <div class="info-card">
                <h3>Branch Information</h3>
                <table>
                    <tr>
                        <td style="width: 200px;"><strong>Branch Name</strong></td>
                        <td><?php echo htmlspecialchars($staff['branch_name'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Location</strong></td>
                        <td><?php echo htmlspecialchars(($staff['branch_street'] ?? '') . ', ' . ($staff['branch_city'] ?? '') . ', ' . ($staff['branch_state'] ?? '')); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Branch Phone</strong></td>
                        <td><?php echo htmlspecialchars($staff['branch_phone'] ?? 'N/A'); ?></td>
                    </tr>
                </table>
            </div>

            <div class="info-card">
                <h3>Quick Actions</h3>
                <div class="quick-actions">
                    <a href="manage_deliveries.php" class="quick-action-card">
                        <div>+</div>
                        <h4>View All Parcels</h4>
                    </a>
                    <a href="manage_deliveries.php" class="quick-action-card">
                        <div>+</div>
                        <h4>Update Parcel Status</h4>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

