<?php
require_once 'config/database.php';

$query = "SHOW TABLES";
$result = mysqli_query($conn, $query);

echo "Database Tables:\n";
echo "================\n";

while ($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}

$tables_to_check = ['payment_budget', 'expenses', 'salary_record'];

echo "\nChecking for financial tables:\n";
echo "==============================\n";

foreach ($tables_to_check as $table) {
    $check_query = "SHOW TABLES LIKE '$table'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "✓ $table table exists\n";

        $structure_query = "DESCRIBE $table";
        $structure_result = mysqli_query($conn, $structure_query);

        echo "  Structure:\n";
        while ($col = mysqli_fetch_assoc($structure_result)) {
            echo "    - {$col['Field']} ({$col['Type']})\n";
        }
        echo "\n";
    } else {
        echo "✗ $table table does NOT exist\n";
    }
}
?>

