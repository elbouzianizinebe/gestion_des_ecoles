<?php
session_start();

session_unset();
session_destroy();

setcookie("isAdmin", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>