<?php
include "../config.php";
$main = new Main();

if (isset($_GET['user'])) {
    $main->logOut('user_id', '../customer/login');
}
else {
    $main->logOut('admin_id', 'login');
}
?>
