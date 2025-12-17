<?php
require_once '../config/database.php';
require_once '../config/sms.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

$staff_sql = "SELECT * FROM Staff WHERE Users_idUsers = " . intval($_SESSION['user_id']);
$staff_res = mysqli_query($conn, $staff_sql);
$staff = $staff_res ? mysqli_fetch_assoc($staff_res) : null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed_statuses = ['created', 'in_transit', 'delivered', 'cancelled'];

    if (!in_array($new_status, $allowed_statuses, true)) {
        $error = "Invalid status selected.";
    } else {
        $sql = "UPDATE Parcels SET status='$new_status' WHERE idParcels=$order_id";

        if (mysqli_query($conn, $sql)) {
            mysqli_query($conn, "INSERT INTO Parcel_history (status, updated_on, Parcels_idParcels) VALUES ('$new_status', NOW(), $order_id)");

            if ($new_status === 'delivered') {
                $info_sql = "
                    SELECT p.idParcels, p.receiver_name, p.receiver_phone,
                           c.first_name, c.phone AS sender_phone
                    FROM Parcels p
                    LEFT JOIN Customer c ON p.Customer_idCustomer = c.idCustomer
                    WHERE p.idParcels = $order_id
                ";
                $info_res = mysqli_query($conn, $info_sql);
                if ($info_res && mysqli_num_rows($info_res) === 1) {
                    $info = mysqli_fetch_assoc($info_res);
                    if (!empty($info['sender_phone'])) {
                        $msgSender = "Dear {$info['first_name']}, your parcel (ID #{$info['idParcels']}) has been delivered.";
                        send_sms($info['sender_phone'], $msgSender);
                    }
                    if (!empty($info['receiver_phone'])) {
                        $msgReceiver = "Dear {$info['receiver_name']}, your parcel (ID #{$info['idParcels']}) has been delivered to you.";
                        send_sms($info['receiver_phone'], $msgReceiver);
                    }
                }
            }

            $success = "Parcel status updated successfully!";
        } else {
            $error = "Failed to update status!";
        }
    }
}

$orders = mysqli_query($conn, "
    SELECT p.*,
           c.first_name as customer_fname,
           c.last_name as customer_lname,
           c.city as customer_city,
           c.state as customer_state,
           b.name as branch_name,
           b.city as branch_city,
           (
                SELECT MAX(ph.updated_on)
                FROM Parcel_history ph
                WHERE ph.Parcels_idParcels = p.idParcels
           ) as last_update
    FROM Parcels p
    LEFT JOIN Customer c ON p.Customer_idCustomer = c.idCustomer
    LEFT JOIN Branches b ON p.Branches_idBranches = b.idBranches
    ORDER BY last_update DESC, p.idParcels DESC
");

if (!$orders) {
    $error = "Failed to fetch parcels list.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deliveries</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-created { background: #ffc107; color: #000; }
        .status-in_transit { background: #007bff; color: #fff; }
        .status-delivered { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Staff Panel</h2>
            <ul>
                <li><a href="staff_dashboard.php">Dashboard</a></li>
                <li><a href="manage_deliveries.php" class="active">My Deliveries</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Manage Deliveries</h1>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="info-card">
                <h3>All Parcels</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Parcel ID</th>
                            <th>Customer</th>
                            <th>Receiver</th>
                            <th>Parcel Type</th>
                            <th>Weight</th>
                            <th>Status</th>
                            <th>Last Update</th>
                            <th>Branch</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orders && mysqli_num_rows($orders) > 0): ?>
                        <?php while($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['idParcels']); ?></td>
                            <td><?php echo htmlspecialchars($order['customer_fname'] . ' ' . $order['customer_lname']); ?></td>
                            <td><?php echo htmlspecialchars($order['receiver_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['parcel_type']); ?></td>
                            <td><?php echo htmlspecialchars($order['weight']); ?> kg</td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($order['status']); ?>">
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                    if (!empty($order['last_update'])) {
                                        echo date('d M Y H:i', strtotime($order['last_update']));
                                    } else {
                                        echo 'N/A';
                                    }
                                ?>
                            </td>
                            <td>
                                <?php 
                                    if (!empty($order['branch_name'])) {
                                        echo htmlspecialchars($order['branch_name'] . ' (' . $order['branch_city'] . ')');
                                    } else {
                                        echo 'N/A';
                                    }
                                ?>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['idParcels']); ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="">Update Status</option>
                                        <option value="created" <?php echo ($order['status']=='created')?'selected':''; ?>>Created</option>
                                        <option value="in_transit" <?php echo ($order['status']=='in_transit')?'selected':''; ?>>In Transit</option>
                                        <option value="delivered" <?php echo ($order['status']=='delivered')?'selected':''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo ($order['status']=='cancelled')?'selected':''; ?>>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="9">No parcels found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>