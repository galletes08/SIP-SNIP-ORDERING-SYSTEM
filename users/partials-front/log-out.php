<?php
include('../../config/constants.php'); // go up two folders from partials-front to config


session_start(); // start session before destroying
session_unset();
session_destroy();

header("Location: " . SITEURL . "users/user-login.php");

exit;
?>
