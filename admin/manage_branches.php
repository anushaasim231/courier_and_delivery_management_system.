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
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $city = mysqli_real_escape_string($conn, $_POST['city']);
            $street = mysqli_real_escape_string($conn, $_POST['street']);
            $province = mysqli_real_escape_string($conn, $_POST['province']);
            $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
            $phone = mysqli_real_escape_string($conn, $_POST['phone']);

            $sql = "INSERT INTO Branches (name, city, street, province, postal_code, phone)
                    VALUES ('$name', '$city', '$street', '$province', '$postal_code', '$phone')";

            if (mysqli_query($conn, $sql)) {
                $success = "Branch added successfully!";
            } else {
                $error = "Failed to add branch!";
            }
        } elseif ($_POST['action'] == 'edit') {
            $id = intval($_POST['id']);
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $city = mysqli_real_escape_string($conn, $_POST['city']);
            $street = mysqli_real_escape_string($conn, $_POST['street']);
            $province = mysqli_real_escape_string($conn, $_POST['province']);
            $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
            $phone = mysqli_real_escape_string($conn, $_POST['phone']);

            $sql = "UPDATE Branches SET name='$name', city='$city', street='$street',
                    province='$province', postal_code='$postal_code', phone='$phone'
                    WHERE idBranches=$id";

            if (mysqli_query($conn, $sql)) {
                $success = "Branch updated successfully!";
            } else {
                $error = "Failed to update branch!";
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = intval($_POST['id']);
            $sql = "DELETE FROM Branches WHERE idBranches=$id";

            if (mysqli_query($conn, $sql)) {
                $success = "Branch deleted successfully!";
            } else {
                $error = "Failed to delete branch!";
            }
        }
    }
}

$branches = mysqli_query($conn, "SELECT * FROM Branches ORDER BY idBranches DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Branches</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_branches.php" class="active">Manage Branches</a></li>
                <li><a href="manage_staff.php">Manage Staff</a></li>
                <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
                <li><a href="manage_customers.php">View Customers</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Manage Branches</h1>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="info-card">
                <h3>Add New Branch</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Branch Name *</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="city" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Street Address *</label>
                        <input type="text" name="street" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Province *</label>
                            <input type="text" name="province" value="Punjab" required>
                        </div>
                        <div class="form-group">
                            <label>Postal Code *</label>
                            <input type="text" name="postal_code" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Branch</button>
                </form>
            </div>

            <div class="info-card">
                <h3>All Branches</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>City</th>
                            <th>Street</th>
                            <th>Province</th>
                            <th>Postal Code</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($branch = mysqli_fetch_assoc($branches)): ?>
                        <tr>
                            <td><?php echo $branch['idBranches']; ?></td>
                            <td><?php echo $branch['name']; ?></td>
                            <td><?php echo $branch['city']; ?></td>
                            <td><?php echo $branch['street_address']; ?></td>
                            <td><?php echo $branch['state']; ?></td>
                            <td><?php echo $branch['postal_code']; ?></td>
                            <td><?php echo $branch['phone']; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button onclick="editBranch(<?php echo htmlspecialchars(json_encode($branch)); ?>)" class="btn btn-success">Edit</button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $branch['idBranches']; ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function editBranch(branch) {
        if (confirm('Edit branch: ' + branch.name + '?')) {
            let form = document.createElement('form');
            form.method = 'POST';
            
            let fields = {
                'action': 'edit',
                'id': branch.idBranches,
                'name': prompt('Branch Name:', branch.name) || branch.name,
                'city': prompt('City:', branch.city) || branch.city,
                'street': prompt('Street:', branch.street) || branch.street,
                'province': prompt('Province:', branch.province) || branch.province,
                'postal_code': prompt('Postal Code:', branch.postal_code) || branch.postal_code,
                'phone': prompt('Phone:', branch.phone) || branch.phone
            };
            
            for (let key in fields) {
                let input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
</body>
</html>