<?php
// ініціюємо сесію
session_start();
// знищуємо змінну test
unset($_SESSION['test']);
if (isset($_SESSION['test'])) {
    echo $_SESSION['test'];
}
// знищуємо сесію
session_destroy();
?>