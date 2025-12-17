<?php
require_once '../config/database.php';

// Check if user is logged in and is customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../index.php");
    exit();
}

$customer_sql = "SELECT * FROM Customer WHERE Users_idUsers = " . intval($_SESSION['user_id']);
$customer_result = mysqli_query($conn, $customer_sql);
$customer = mysqli_fetch_assoc($customer_result);

$customer_id = intval($customer['idCustomer']);
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE Customer_idCustomer = $customer_id"))['count'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE Customer_idCustomer = $customer_id AND status='created'"))['count'];
$in_transit_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE Customer_idCustomer = $customer_id AND status='in_transit'"))['count'];
$delivered_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM Parcels WHERE Customer_idCustomer = $customer_id AND status='delivered'"))['count'];

$recent_orders = mysqli_query($conn, "
    SELECT p.*, (
        SELECT MAX(ph.updated_on)
        FROM Parcel_history ph
        WHERE ph.Parcels_idParcels = p.idParcels
    ) as last_update
    FROM Parcels p
    WHERE p.Customer_idCustomer = $customer_id
    ORDER BY COALESCE(last_update, p.idParcels) DESC, p.idParcels DESC
    LIMIT 5
");

$recent_payments = mysqli_query($conn, "
    SELECT p.*, pr.parcel_type, pr.receiver_name
    FROM payments p
    LEFT JOIN Parcels pr ON p.parcel_id = pr.idParcels
    WHERE p.customer_id = $customer_id
    ORDER BY p.payment_date DESC
    LIMIT 5
");

$total_spent = 0;
$total_spent_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments WHERE customer_id = $customer_id AND payment_status = 'completed'");
if ($total_spent_query && mysqli_num_rows($total_spent_query) > 0) {
    $total_spent_data = mysqli_fetch_assoc($total_spent_query);
    $total_spent = $total_spent_data['total'] ?: 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Courier MS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Customer Panel</h2>
                <div class="user-info"><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></div>
            </div>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="create_order.php">Create Parcel</a></li>
                <li><a href="track_order.php">Track Parcels</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h1>Customer Dashboard</h1>
            <p class="welcome-text">Welcome back, <?php echo $customer['first_name']; ?>! Manage your parcels easily.</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Parcels</h3>
                    <p class="stat-number"><?php echo $total_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Created</h3>
                    <p class="stat-number"><?php echo $pending_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>In Transit</h3>
                    <p class="stat-number"><?php echo $in_transit_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Delivered</h3>
                    <p class="stat-number"><?php echo $delivered_orders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Spent</h3>
                    <p class="stat-number">PKR <?php echo number_format($total_spent, 2); ?></p>
                </div>
            </div>

            <div class="info-card">
                <h3>My Profile Information</h3>
                <table>
                    <tr>
                        <td style="width: 200px;"><strong>Full Name</strong></td>
                        <td><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone</strong></td>
                        <td><?php echo $customer['phone']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Street</strong></td>
                        <td><?php echo $customer['street_address']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>City</strong></td>
                        <td><?php echo $customer['city']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Province</strong></td>
                        <td><?php echo $customer['state']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Postal Code</strong></td>
                        <td><?php echo $customer['postal_code']; ?></td>
                    </tr>
                </table>
            </div>

            <div class="info-card">
                <h3>Recent Parcels</h3>
                <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Parcel ID</th>
                            <th>Receiver</th>
                            <th>Parcel Type</th>
                            <th>Status</th>
                            <th>Last Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td>#<?php echo $order['idParcels']; ?></td>
                            <td><?php echo $order['receiver_name']; ?></td>
                            <td><?php echo $order['parcel_type']; ?></td>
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
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No parcels yet. <a href="create_order.php">Create your first parcel!</a></p>
                <?php endif; ?>
            </div>

            <div class="info-card">
                <h3>Recent Payments</h3>
                <?php if (mysqli_num_rows($recent_payments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Parcel ID</th>
                            <th>Receiver</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($payment = mysqli_fetch_assoc($recent_payments)): ?>
                        <tr>
                            <td>#<?php echo $payment['parcel_id']; ?></td>
                            <td><?php echo htmlspecialchars($payment['receiver_name']); ?></td>
                            <td>PKR <?php echo number_format($payment['amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                            <td>
                                <span class="status-badge status-completed">
                                    <?php echo ucfirst($payment['payment_status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No payment history yet. <a href="create_order.php">Create your first parcel!</a></p>
                <?php endif; ?>
            </div>

            <div class="info-card">
                <h3>Quick Actions</h3>
                <div class="quick-actions">
                    <a href="create_order.php" class="quick-action-card">
                        <div>+</div>
                        <h4>Create New Parcel</h4>
                    </a>
                    <a href="track_order.php" class="quick-action-card">
                        <div>Track</div>
                        <h4>Track My Parcels</h4>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>