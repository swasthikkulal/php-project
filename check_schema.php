<?php
include "config.php";
$stmt = $admin->ret("DESCRIBE payments");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    print_r($row);
}
?>
