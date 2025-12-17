<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $model = mysqli_real_escape_string($conn, $_POST['model']);
            $number_plate = mysqli_real_escape_string($conn, $_POST['number_plate']);
            $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
            $branch_id = intval($_POST['branch_id']);

            $sql = "INSERT INTO Vehicles (model, number_plate, capacity, Branches_idBranches)
                    VALUES ('$model', '$number_plate', '$capacity', $branch_id)";

            if (mysqli_query($conn, $sql)) {
                $success = "Vehicle added successfully!";
            } else {
                $error = "Failed to add vehicle!";
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = intval($_POST['id']);
            $sql = "DELETE FROM Vehicles WHERE idVehicles=$id";

            if (mysqli_query($conn, $sql)) {
                $success = "Vehicle deleted successfully!";
            } else {
                $error = "Failed to delete vehicle!";
            }
        }
    }
}

$vehicles = mysqli_query($conn, "SELECT v.*, b.name as branch_name, b.city
                                 FROM Vehicles v
                                 LEFT JOIN Branches b ON v.Branches_idBranches = b.idBranches
                                 ORDER BY v.idVehicles DESC");

$branches = mysqli_query($conn, "SELECT * FROM Branches");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles</title>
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
                <li><a href="manage_vehicles.php" class="active">Manage Vehicles</a></li>
                <li><a href="manage_customers.php">View Customers</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Manage Vehicles</h1>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="info-card">
                <h3>Add New Vehicle</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Model *</label>
                            <input type="text" name="model" required>
                        </div>
                        <div class="form-group">
                            <label>Number Plate *</label>
                            <input type="text" name="number_plate" placeholder="LHR-XXXX" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Capacity *</label>
                            <input type="text" name="capacity" placeholder="e.g., 500kg" required>
                        </div>
                        <div class="form-group">
                            <label>Branch *</label>
                            <select name="branch_id" required>
                                <option value="">Select Branch</option>
                                <?php 
                                mysqli_data_seek($branches, 0);
                                while($branch = mysqli_fetch_assoc($branches)): 
                                ?>
                                    <option value="<?php echo $branch['idBranches']; ?>">
                                        <?php echo $branch['name'] . ' - ' . $branch['city']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Vehicle</button>
                </form>
            </div>

            <div class="info-card">
                <h3>All Vehicles</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Model</th>
                            <th>Number Plate</th>
                            <th>Capacity</th>
                            <th>Branch</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($vehicle = mysqli_fetch_assoc($vehicles)): ?>
                        <tr>
                            <td><?php echo $vehicle['idVehicles']; ?></td>
                            <td><?php echo $vehicle['model']; ?></td>
                            <td><?php echo $vehicle['number_plate']; ?></td>
                            <td><?php echo $vehicle['capacity']; ?></td>
                            <td><?php echo $vehicle['branch_name']; ?></td>
                            <td><?php echo $vehicle['city']; ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $vehicle['idVehicles']; ?>">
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