<?php
require_once 'config.php';

function needsHashing($password) {
    $info = password_get_info($password);
    echo "Checking password: " . substr($password, 0, 10) . "... Algo: " . $info['algo'] . "\n";
    return $info['algo'] === 0 || $info['algo'] === null || $info['algo'] === ""; 
}

echo "Starting Password Hashing Migration...<br>";

// 1. Admin Table
echo "Processing Admin table...<br>";
$admins = $admin->ret("SELECT * FROM admin");
while ($row = $admins->fetch(PDO::FETCH_ASSOC)) {
    if (needsHashing($row['password'])) {
        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
        $id = $row['id'];
        try {
            $admin->ret("UPDATE admin SET password = '$hashed' WHERE id = '$id'");
            echo "Hashed password for admin: " . $row['email'] . "<br>";
        } catch (Exception $e) {
            echo "Error updating admin: " . $e->getMessage() . "<br>";
        }
    }
}

// 2. Users Table
echo "Processing Users table...<br>";
$users = $admin->ret("SELECT * FROM users");
while ($row = $users->fetch(PDO::FETCH_ASSOC)) {
    if (needsHashing($row['password'])) {
        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
        $id = $row['id'];
        try {
            $admin->ret("UPDATE users SET password = '$hashed' WHERE id = '$id'");
            echo "Hashed password for user: " . $row['email'] . "<br>";
        } catch (Exception $e) {
            echo "Error updating user: " . $e->getMessage() . "<br>";
        }
    }
}

// 3. Delivery Person Table
echo "Processing Delivery Person table...<br>";
$deliveries = $admin->ret("SELECT * FROM delivery_person");
while ($row = $deliveries->fetch(PDO::FETCH_ASSOC)) {
    if (needsHashing($row['password'])) {
        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
        $id = $row['id'];
        try {
            $admin->ret("UPDATE delivery_person SET password = '$hashed' WHERE id = '$id'");
            echo "Hashed password for delivery person: " . $row['email'] . "<br>";
        } catch (Exception $e) {
            echo "Error updating delivery person: " . $e->getMessage() . "<br>";
        }
    }
}

echo "Migration Completed Successfully!<br>";
echo "<strong>IMPORTANT: Please delete this file (hash_passwords_migration.php) for security reasons.</strong>";
?>
