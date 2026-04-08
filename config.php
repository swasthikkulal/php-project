<?php
ob_start();
session_start();

//=========== database connection variables ====================
define('DB_SERVER', "localhost");
define('DB_USER', "root");
define('DB_DATABASE', "flexfit");
define('DB_PASSWORD', "");
define('DB_TYPE', 'mysql');

//========== site details described here ========================
define('SITE_TITLE', 'FlexFit');
define('SITE_TAG_LINE', 'Premium Gym Management System');

//contact ifnormation
define('SITE_CONTACT', '+1 234 567 890');
//email information
define('SITE_EMAIL_INFO', 'admin@flexfit.com');
//url information
define('BASE_URL', 'http://localhost/flexfit/');

// included main class
require_once 'app/Main.php';
require_once 'app/Admin.php';
require_once 'app/Delivery.php';

$admin = new Admin();
$delivery = new Delivery();
?>
