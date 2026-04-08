<?php
require_once 'config.php';
$stmt = $admin->ret("SELECT password FROM admin LIMIT 1");
$row = $stmt->fetch();
echo "Admin Password Hash: " . $row['password'] . "\n";
echo "Length: " . strlen($row['password']) . "\n";
$info = password_get_info($row['password']);
print_r($info);
if ($info['algo'] !== 0) {
    echo "VERIFIED: Password is hashed.\n";
} else {
    echo "FAILED: Password is still plain text.\n";
}
?>
