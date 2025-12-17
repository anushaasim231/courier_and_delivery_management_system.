<?php
require_once '../config/database.php';
require_once '../config/sms.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

$customer_sql = "SELECT * FROM Customer WHERE Users_idUsers = " . intval($_SESSION['user_id']);
$customer_res = mysqli_query($conn, $customer_sql);
$customer = $customer_res ? mysqli_fetch_assoc($customer_res) : null;

if (!$customer) {
    $error = "Unable to load your customer profile. Please contact support.";
}

function calculateParcelCost($weight, $parcel_type) {
    $base_rate = 50;
    $weight_rate = 20;

    $weight_cost = $weight * $weight_rate;

    $total_cost = $base_rate + $weight_cost;

    if (stripos($parcel_type, 'electronics') !== false || stripos($parcel_type, 'fragile') !== false) {
        $total_cost += 100;
    }

    if (stripos($parcel_type, 'documents') !== false) {
        $total_cost -= 20;
    }

    return $total_cost;
}

$branches = [];
$branches_query = mysqli_query($conn, "SELECT idBranches, name, city FROM Branches ORDER BY name");
if ($branches_query) {
    while ($branch = mysqli_fetch_assoc($branches_query)) {
        $branches[] = $branch;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $customer) {
    $receiver_name_raw = isset($_POST['receiver_name']) ? trim($_POST['receiver_name']) : '';
    $receiver_phone_raw = isset($_POST['receiver_phone']) ? trim($_POST['receiver_phone']) : '';
    $parcel_type_raw = isset($_POST['parcel_type']) ? trim($_POST['parcel_type']) : '';
    $weight_raw = isset($_POST['weight']) ? $_POST['weight'] : '';
    $branch_id = isset($_POST['branch_id']) ? intval($_POST['branch_id']) : 0;
    $payment_method_raw = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';

    $weight = floatval($weight_raw);

    if ($receiver_name_raw === '') {
        $error = "Receiver name is required.";
    } elseif (!preg_match('/^[0-9]{11}$/', $receiver_phone_raw)) {
        $error = "Receiver phone number must be exactly 11 digits.";
    } elseif ($parcel_type_raw === '') {
        $error = "Parcel type / description is required.";
    } elseif ($branch_id <= 0) {
        $error = "Please select a destination branch.";
    } elseif ($payment_method_raw === '') {
        $error = "Please select a payment method.";
    } elseif ($weight <= 0) {
        $error = "Please enter a valid weight greater than 0.";
    } else {
        $receiver_name = mysqli_real_escape_string($conn, $receiver_name_raw);
        $receiver_phone = mysqli_real_escape_string($conn, $receiver_phone_raw);
        $parcel_type = mysqli_real_escape_string($conn, $parcel_type_raw);
        $payment_method = mysqli_real_escape_string($conn, $payment_method_raw);

        $parcel_cost = calculateParcelCost($weight, $parcel_type);

        mysqli_begin_transaction($conn);

        try {
            $sql = "INSERT INTO Parcels (
                        sender_name,
                        receiver_name,
                        receiver_phone,
                        parcel_type,
                        weight,
                        status,
                        Customer_idCustomer,
                        Branches_idBranches
                    ) VALUES (
                        '{$customer['first_name']} {$customer['last_name']}',
                        '$receiver_name',
                        '$receiver_phone',
                        '$parcel_type',
                        '$weight',
                        'created',
                        {$customer['idCustomer']},
                        $branch_id
                    )";

            if (mysqli_query($conn, $sql)) {
                $parcel_id = mysqli_insert_id($conn);

                mysqli_query($conn, "INSERT INTO Parcel_history (status, updated_on, Parcels_idParcels) VALUES ('created', NOW(), $parcel_id)");

                $payment_sql = "INSERT INTO payments (
                    amount,
                    method,
                    date,
                    Parcels_idParcels,
                    Customer_idCustomer
                ) VALUES (
                    $parcel_cost,
                    '$payment_method',
                    CURDATE(),
                    $parcel_id,
                    {$customer['idCustomer']}
                )";

                if (mysqli_query($conn, $payment_sql)) {
                    mysqli_commit($conn);

                    $senderPhone = $customer['phone'];
                    $msg = "Dear {$customer['first_name']}, your parcel (ID #{$parcel_id}) has been created successfully.";
                    send_sms($senderPhone, $msg);

                    $success = "Parcel created successfully! Tracking ID: #$parcel_id<br>Payment of PKR " . number_format($parcel_cost, 2) . " processed via $payment_method.";
                } else {
                    throw new Exception("Payment recording failed: " . mysqli_error($conn));
                }
            } else {
                throw new Exception("Parcel creation failed: " . mysqli_error($conn));
            }
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Parcel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Customer Panel</h2>
            <ul>
                <li><a href="customer_dashboard.php">Dashboard</a></li>
                <li><a href="create_order.php" class="active">Create Parcel</a></li>
                <li><a href="track_order.php">Track Parcels</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Create New Parcel</h1>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="info-card">
                <h3>Sender Information</h3>
                <?php if ($customer): ?>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['street_address'] . ', ' . $customer['city'] . ', ' . $customer['state']); ?></p>
                <?php else: ?>
                    <p>Customer information unavailable.</p>
                <?php endif; ?>
            </div>

            <div class="info-card">
                <h3>Receiver Information</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Receiver Name *</label>
                            <input type="text" name="receiver_name" value="<?php echo isset($_POST['receiver_name']) ? htmlspecialchars($_POST['receiver_name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Receiver Phone *</label>
                            <input type="text" name="receiver_phone" placeholder="03XXXXXXXXX" value="<?php echo isset($_POST['receiver_phone']) ? htmlspecialchars($_POST['receiver_phone']) : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Destination Branch *</label>
                            <select name="branch_id" required>
                                <option value="">Select Branch</option>
                                <?php if (!empty($branches)): ?>
                                    <?php foreach($branches as $branch): ?>
                                        <option value="<?php echo htmlspecialchars($branch['idBranches']); ?>" <?php echo (isset($_POST['branch_id']) && intval($_POST['branch_id']) == $branch['idBranches']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($branch['name'] . ' - ' . $branch['city']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">No branches available</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Package Details</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Weight (kg) *</label>
                            <input type="number" name="weight" step="0.1" min="0.1" value="<?php echo isset($_POST['weight']) ? htmlspecialchars($_POST['weight']) : ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Parcel Type / Description *</label>
                        <input type="text" name="parcel_type" maxlength="45" placeholder="e.g., Documents, Electronics" value="<?php echo isset($_POST['parcel_type']) ? htmlspecialchars($_POST['parcel_type']) : ''; ?>" required>
                    </div>

                    <h3 style="margin-top: 30px;">Payment Details</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Payment Method *</label>
                            <select name="payment_method" required>
                                <option value="">Select Payment Method</option>
                                <option value="Cash on Delivery" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'Cash on Delivery') ? 'selected' : ''; ?>>Cash on Delivery</option>
                                <option value="Credit Card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'Credit Card') ? 'selected' : ''; ?>>Credit Card</option>
                                <option value="Debit Card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'Debit Card') ? 'selected' : ''; ?>>Debit Card</option>
                                <option value="Bank Transfer" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                                <option value="Mobile Wallet" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'Mobile Wallet') ? 'selected' : ''; ?>>Mobile Wallet</option>
                            </select>
                        </div>
                    </div>

                    <?php
                    if (isset($_POST['weight']) && isset($_POST['parcel_type']) && !empty($_POST['weight']) && !empty($_POST['parcel_type'])) {
                        $calculated_cost = calculateParcelCost(floatval($_POST['weight']), $_POST['parcel_type']);
                        echo '<div class="cost-display" style="background: #f0f8ff; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px solid #b3d9ff;">';
                        echo '<h4 style="margin: 0 0 10px 0; color: #2c5aa0;">Estimated Cost</h4>';
                        echo '<p style="font-size: 18px; font-weight: bold; color: #2c5aa0; margin: 0;">PKR ' . number_format($calculated_cost, 2) . '</p>';
                        echo '<small style="color: #666;">* Final cost may vary based on distance and additional services</small>';
                        echo '</div>';
                    }
                    ?>

                    <button type="submit" class="btn btn-primary">Create Parcel & Process Payment</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>