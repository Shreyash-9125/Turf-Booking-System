<?php

session_start();

/* Remove admin session */
unset($_SESSION["admin_logged_in"]);
unset($_SESSION["admin_userid"]);

/* Destroy session */
session_destroy();

/* Redirect to admin login */
header("Location: index.php");
exit();

?>