<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../index.php");
    exit();
}

$customer_sql = "SELECT * FROM Customer WHERE Users_idUsers = " . intval($_SESSION['user_id']);
$customer = mysqli_fetch_assoc(mysqli_query($conn, $customer_sql));

$orders = mysqli_query($conn, "
    SELECT p.*,
           b.name as branch_name,
           b.city as branch_city,
           (
                SELECT MAX(ph.updated_on)
                FROM Parcel_history ph
                WHERE ph.Parcels_idParcels = p.idParcels
           ) as last_update
    FROM Parcels p
    LEFT JOIN Branches b ON p.Branches_idBranches = b.idBranches
    WHERE p.Customer_idCustomer = {$customer['idCustomer']}
    ORDER BY COALESCE(last_update, p.idParcels) DESC, p.idParcels DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Parcels</title>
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
            <h2>Customer Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="create_order.php">Create Parcel</a></li>
                <li><a href="track_order.php" class="active">Track Parcels</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>My Parcels</h1>

            <div class="info-card">
                <h3>All Parcels</h3>
                <?php if (mysqli_num_rows($orders) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Parcel ID</th>
                            <th>Receiver</th>
                            <th>Parcel Type</th>
                            <th>Weight</th>
                            <th>Status</th>
                            <th>Last Update</th>
                            <th>Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?php echo $order['idParcels']; ?></td>
                            <td><?php echo $order['receiver_name']; ?></td>
                            <td><?php echo $order['parcel_type']; ?></td>
                            <td><?php echo $order['weight']; ?> kg</td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo $order['status']; ?>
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
                            <td><?php echo $order['branch_name'] ? $order['branch_name'] . ' (' . $order['branch_city'] . ')' : 'N/A'; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No parcels found. <a href="create_order.php">Create your first parcel</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>