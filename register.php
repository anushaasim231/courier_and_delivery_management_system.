<?php
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $username   = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password   = isset($_POST['password']) ? $_POST['password'] : '';
    $role       = isset($_POST['role']) ? $_POST['role'] : '';
    $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last_name  = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $phone_raw  = trim($_POST['phone']);
    $phone      = mysqli_real_escape_string($conn, $phone_raw);
    $street_raw = trim($_POST['street']);
    $street     = mysqli_real_escape_string($conn, $street_raw);
    $city       = mysqli_real_escape_string($conn, trim($_POST['city']));
    $province   = mysqli_real_escape_string($conn, trim($_POST['province']));
    $postal_code_raw = trim($_POST['postal_code']);
    $postal_code = mysqli_real_escape_string($conn, $postal_code_raw);

    if ($first_name === '' || !preg_match('/^[A-Za-z ]+$/', $first_name)) {
        $error = "First name is required and cannot contain digits or special characters.";
    } elseif ($last_name === '' || !preg_match('/^[A-Za-z ]+$/', $last_name)) {
        $error = "Last name is required and cannot contain digits or special characters.";
    } elseif (!preg_match('/^[0-9]{11}$/', $phone_raw)) {
        $error = "Phone number must be exactly 11 digits (numbers only).";
    } elseif ($street_raw === '') {
        $error = "Street address is required.";
    } elseif (strlen($street_raw) < 5 || strlen($street_raw) > 255) {
        $error = "Street address must be between 5 and 255 characters.";
    } elseif (!preg_match('/^[A-Za-z0-9 ,.\-\/#]+$/', $street_raw)) {
        $error = "Street address can only contain letters, numbers, spaces, and , . - / # symbols.";
    } elseif (preg_match('/^[0-9]+$/', $street_raw)) {
        $error = "Street address cannot contain only digits.";
    } elseif (!preg_match('/^[0-9]+$/', $postal_code_raw)) {
        $error = "Postal code must contain digits only.";
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W_]/', $password)
    ) {
        $error = "Password must be at least 8 characters and include uppercase, lowercase, number, and special character.";
    }

    if (!$error) {
        $check_sql = "SELECT * FROM users WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = "Username already exists! Please choose a different username.";
        } else {
        mysqli_begin_transaction($conn);

        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $user_sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";

            if (!mysqli_query($conn, $user_sql)) {
                throw new Exception("Failed to create user account: " . mysqli_error($conn));
            }

            $user_id = mysqli_insert_id($conn);

            if ($role == 'customer') {
                $customer_sql = "INSERT INTO Customer (first_name, last_name, phone, street_address, city, state, postal_code, Users_idUsers)
                                VALUES ('$first_name', '$last_name', '$phone', '$street', '$city', '$province', '$postal_code', $user_id)";

                if (!mysqli_query($conn, $customer_sql)) {
                    throw new Exception("Failed to create customer profile: " . mysqli_error($conn));
                }

            } elseif ($role == 'staff' || $role == 'admin') {
                $cnic_raw = trim($_POST['cnic']);
                $cnic = mysqli_real_escape_string($conn, $cnic_raw);
                $staff_role = mysqli_real_escape_string($conn, $_POST['staff_role']);
                $branch_id = intval($_POST['branch_id']);

                if (empty($cnic_raw)) {
                    throw new Exception("CNIC is required for staff/admin!");
                }
                if (!preg_match('/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/', $cnic_raw)) {
                    throw new Exception("CNIC must be in format XXXXX-XXXXXXX-X (13 digits with hyphens).");
                }
                if (empty($staff_role)) {
                    throw new Exception("Staff role is required!");
                }
                if ($branch_id == 0) {
                    throw new Exception("Branch selection is required!");
                }

                $staff_sql = "INSERT INTO Staff (first_name, last_name, phone, CNIC, street_address, city,state, postal_code, role, Users_idUsers, Branches_idBranches)
                             VALUES ('$first_name', '$last_name', '$phone', '$cnic', '$street', '$city', '$province', '$postal_code', '$staff_role', $user_id, $branch_id)";

                if (!mysqli_query($conn, $staff_sql)) {
                    throw new Exception("Failed to create staff profile: " . mysqli_error($conn));
                }
            }

            mysqli_commit($conn);

            header("Location: index.php?registered=1");
            exit();

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
        }
    }
}

$branches_query = "SELECT * FROM Branches ORDER BY name";
$branches = mysqli_query($conn, $branches_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FastTrack Courier</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="register-box">
            <h2>FastTrack Courier</h2>
            <p style="text-align: center; margin-bottom: 1rem;">
                <a href="index.php" style="color: #667eea; text-decoration: none;">
                    &larr; Back to Homepage
                </a>
            </p>
            <h2>Create Account</h2>
            <h3>Join Our Courier System</h3>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm" autocomplete="off">
                <!-- Account Information -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" id="usernameField" placeholder="Choose username" required>
                        <small class="field-error" id="usernameError"></small>
                    </div>
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" id="passwordField" placeholder="Choose password" required>
                        <small class="field-error" id="passwordError"></small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Account Type *</label>
                    <select name="role" id="roleSelect" required>
                        <option value="">Select Account Type</option>
                        <option value="customer">Customer</option>
                        <option value="staff">Staff Member</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                
                <!-- Personal Information -->
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" id="firstNameField" placeholder="Enter first name" required>
                        <small class="field-error" id="firstNameError"></small>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" id="lastNameField" placeholder="Enter last name" required>
                        <small class="field-error" id="lastNameError"></small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" id="phoneField" placeholder="03XXXXXXXXX" required>
                    <small class="field-error" id="phoneError"></small>
                </div>
                
                <!-- Address Information -->
                <div class="form-group">
                    <label>Street Address *</label>
                    <input type="text" name="street" id="streetField" placeholder="House/Block number and street" required maxlength="255">
                    <small class="field-error" id="streetError"></small>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" value="Lahore" required>
                    </div>
                    <div class="form-group">
                        <label>Province *</label>
                        <input type="text" name="province" value="Punjab" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Postal Code *</label>
                    <input type="text" name="postal_code" id="postalCodeField" placeholder="54000" required>
                    <small class="field-error" id="postalCodeError"></small>
                </div>
                
                <!-- Staff/Admin Only Fields -->
                <div id="staffFields" style="display:none;">
                    <h4>Staff Information (Required)</h4>
                    
                    <div class="form-group">
                        <label>CNIC Number * <span style="color:#dc3545;">(Required)</span></label>
                        <input type="text" name="cnic" id="cnicField" placeholder="XXXXX-XXXXXXX-X">
                        <small class="field-error" id="cnicError"></small>
                    </div>
                    
                    <div class="form-group">
                        <label>Staff Position * <span style="color:#dc3545;">(Required)</span></label>
                        <select name="staff_role" id="staffRoleField">
                            <option value="">Select Position</option>
                            <option value="manager">Manager</option>
                            <option value="driver">Driver</option>
                            <option value="clerk">Clerk</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Assigned Branch * <span style="color:#dc3545;">(Required)</span></label>
                        <select name="branch_id" id="branchField">
                            <option value="">Select Branch</option>
                            <?php 
                            if ($branches && mysqli_num_rows($branches) > 0) {
                                while($branch = mysqli_fetch_assoc($branches)): 
                            ?>
                                <option value="<?php echo $branch['idBranches']; ?>">
                                    <?php echo $branch['name'] . ' - ' . $branch['city']; ?>
                                </option>
                            <?php 
                                endwhile;
                            } else {
                                echo '<option value="">No branches available</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    Create Account
                </button>
            </form>
            
            <p class="text-center">
                Already have an account? <a href="index.php?logout=1">Login here</a>
            </p>
        </div>
    </div>
    
    <script>
        function setError(id, message) {
            const el = document.getElementById(id);
            if (el) el.textContent = message || '';
        }

        function validateName(value) {
            return /^[A-Za-z ]+$/.test(value.trim());
        }

        function validatePhone(value) {
            return /^[0-9]{11}$/.test(value.trim());
        }

        function validatePassword(value) {
            if (value.length < 8) return false;
            if (!/[A-Z]/.test(value)) return false;
            if (!/[a-z]/.test(value)) return false;
            if (!/[0-9]/.test(value)) return false;
            if (!/[\W_]/.test(value)) return false;
            return true;
        }

        function validateStreet(value) {
            const v = value.trim();
            if (v.length < 5 || v.length > 255) return false;
            if (!/^[A-Za-z0-9 ,.\-\/#]+$/.test(v)) return false;
            if (/^[0-9]+$/.test(v)) return false;
            return true;
        }

        function validateCnic(value) {
            return /^[0-9]{5}-[0-9]{7}-[0-9]{1}$/.test(value.trim());
        }

        function validatePostalCode(value) {
            return /^[0-9]+$/.test(value.trim());
        }

        function attachLiveValidation() {
            const firstNameField = document.getElementById('firstNameField');
            const lastNameField = document.getElementById('lastNameField');
            const phoneField = document.getElementById('phoneField');
            const streetField = document.getElementById('streetField');
            const passwordField = document.getElementById('passwordField');
            const cnicField = document.getElementById('cnicField');
            const postalCodeField = document.getElementById('postalCodeField');

            if (firstNameField) {
                firstNameField.addEventListener('input', () => {
                    const val = firstNameField.value;
                    if (!val.trim()) {
                        setError('firstNameError', 'First name is required.');
                    } else if (!validateName(val)) {
                        setError('firstNameError', 'Only letters and spaces allowed.');
                    } else {
                        setError('firstNameError', '');
                    }
                });
            }

            if (lastNameField) {
                lastNameField.addEventListener('input', () => {
                    const val = lastNameField.value;
                    if (!val.trim()) {
                        setError('lastNameError', 'Last name is required.');
                    } else if (!validateName(val)) {
                        setError('lastNameError', 'Only letters and spaces allowed.');
                    } else {
                        setError('lastNameError', '');
                    }
                });
            }

            if (phoneField) {
                phoneField.addEventListener('input', () => {
                    const val = phoneField.value;
                    if (!val.trim()) {
                        setError('phoneError', 'Phone number is required.');
                    } else if (!validatePhone(val)) {
                        setError('phoneError', 'Must be exactly 11 digits.');
                    } else {
                        setError('phoneError', '');
                    }
                });
            }

            if (streetField) {
                streetField.addEventListener('input', () => {
                    const val = streetField.value;
                    if (!val.trim()) {
                        setError('streetError', 'Street address is required.');
                    } else if (!validateStreet(val)) {
                        setError('streetError', '5–255 chars; only letters, numbers, spaces, and , . - / #; not only digits.');
                    } else {
                        setError('streetError', '');
                    }
                });
            }

            if (passwordField) {
                passwordField.addEventListener('input', () => {
                    const val = passwordField.value;
                    if (!val) {
                        setError('passwordError', 'Password is required.');
                    } else if (!validatePassword(val)) {
                        setError('passwordError', 'Min 8 chars, include A–Z, a–z, number, and symbol.');
                    } else {
                        setError('passwordError', '');
                    }
                });
            }

            if (postalCodeField) {
                postalCodeField.addEventListener('input', () => {
                    const val = postalCodeField.value;
                    if (!val.trim()) {
                        setError('postalCodeError', 'Postal code is required.');
                    } else if (!validatePostalCode(val)) {
                        setError('postalCodeError', 'Postal code must contain digits only.');
                    } else {
                        setError('postalCodeError', '');
                    }
                });
            }

            if (cnicField) {
                cnicField.addEventListener('input', () => {
                    const val = cnicField.value;
                    if (!val.trim()) {
                        setError('cnicError', 'CNIC is required for staff/admin.');
                    } else if (!validateCnic(val)) {
                        setError('cnicError', 'Format must be XXXXX-XXXXXXX-X.');
                    } else {
                        setError('cnicError', '');
                    }
                });
            }
        }

        attachLiveValidation();

        // Show/hide staff fields based on role selection
        document.getElementById('roleSelect').addEventListener('change', function() {
            const staffFields = document.getElementById('staffFields');
            const cnicField = document.getElementById('cnicField');
            const staffRoleField = document.getElementById('staffRoleField');
            const branchField = document.getElementById('branchField');
            
            if (this.value === 'staff' || this.value === 'admin') {
                staffFields.style.display = 'block';
                cnicField.required = true;
                staffRoleField.required = true;
                branchField.required = true;
            } else {
                staffFields.style.display = 'none';
                cnicField.required = false;
                staffRoleField.required = false;
                branchField.required = false;
                // Clear values
                cnicField.value = '';
                staffRoleField.value = '';
                branchField.value = '';
            }
        });
        
        // Form validation before submission (also respects live field rules)
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const role = document.getElementById('roleSelect').value;
            const firstNameVal = document.getElementById('firstNameField').value;
            const lastNameVal = document.getElementById('lastNameField').value;
            const phoneVal = document.getElementById('phoneField').value;
            const streetVal = document.getElementById('streetField').value;
            const postalCodeVal = document.getElementById('postalCodeField').value;
            const passwordVal = document.getElementById('passwordField').value;

            let hasError = false;

            if (!firstNameVal.trim() || !validateName(firstNameVal)) {
                setError('firstNameError', !firstNameVal.trim() ? 'First name is required.' : 'Only letters and spaces allowed.');
                hasError = true;
            }

            if (!lastNameVal.trim() || !validateName(lastNameVal)) {
                setError('lastNameError', !lastNameVal.trim() ? 'Last name is required.' : 'Only letters and spaces allowed.');
                hasError = true;
            }

            if (!phoneVal.trim() || !validatePhone(phoneVal)) {
                setError('phoneError', !phoneVal.trim() ? 'Phone number is required.' : 'Must be exactly 11 digits.');
                hasError = true;
            }

            if (!streetVal.trim() || !validateStreet(streetVal)) {
                setError('streetError', !streetVal.trim() ? 'Street address is required.' : '5–255 chars; only letters, numbers, spaces, and , . - / #; not only digits.');
                hasError = true;
            }

            if (!passwordVal || !validatePassword(passwordVal)) {
                setError('passwordError', !passwordVal ? 'Password is required.' : 'Min 8 chars, include A–Z, a–z, number, and symbol.');
                hasError = true;
            }

            if (!postalCodeVal.trim() || !validatePostalCode(postalCodeVal)) {
                setError('postalCodeError', !postalCodeVal.trim() ? 'Postal code is required.' : 'Postal code must contain digits only.');
                hasError = true;
            }

            if (role === 'staff' || role === 'admin') {
                const cnic = document.getElementById('cnicField').value.trim();
                const staffRole = document.getElementById('staffRoleField').value;
                const branch = document.getElementById('branchField').value;

                if (!cnic || !staffRole || !branch || !validateCnic(cnic)) {
                    if (!cnic || !staffRole || !branch) {
                        alert('⚠  Please fill all required staff fields:\n- CNIC\n- Staff Position\n- Assigned Branch');
                    }
                    if (!validateCnic(cnic)) {
                        setError('cnicError', 'Format must be XXXXX-XXXXXXX-X.');
                    }
                    hasError = true;
                }
            }

            if (hasError) {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>