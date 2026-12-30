<?php
session_start();
unset($_SESSION["userid"]);
unset($_SESSION["fullname"]);
unset($_SESSION["role"]);
setcookie(session_name(), session_id(), time() - 60 * 60 * 24);
session_destroy();
header("Location: index.php");
exit;
?>