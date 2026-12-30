<?php
session_start();
unset($_SESSION['logged_user']);
setcookie(session_name(), session_id(), time() - 60 * 60 * 24);
session_destroy();
header("Location: index.php");
exit;
?>