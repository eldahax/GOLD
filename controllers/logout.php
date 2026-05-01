<?php
session_start();
session_destroy();
if (isset($_COOKIE['PHPSESSID'])) {
setcookie('PHPSESSID', '', time() - 3600, '/');
}
header("Location: ../pages/login.php");
exit();