<?php
$isLogged = isset($_SESSION["userid"]);
$isAdmin = false;
if ($isLogged && $_SESSION["role"] == "admin") {
    $isAdmin = true;
}

$catPage = "auth.php";
if ($isLogged) {
    $catPage = "catalog.php";
}
?>
<div class="header">
    <img src="image/0.jpg" class="header-bg" alt="Садовий центр">
    <div class="header-overlay"></div>
    <div class="header-logo">
        <a href="index.php" class="logo">Садовий центр</a>
        <?php if ($isLogged) { ?>
            <span class="user-name"><?php echo $_SESSION["fullname"]; ?></span>
            <a href="logout.php" class="account-log">Вийти</a>
        <?php } else { ?>
            <a href="auth.php" class="account-log">Увійти / Реєстрація</a>
        <?php } ?>
    </div>
</div>
<div class="menu">
    <ul id="nav">
        <li><a href="index.php">Головна</a></li>
        <li><a href="<?php echo $catPage; ?>">Каталог товарів</a></li>
        <?php if ($isAdmin) { ?>
            <li><a href="admin.php">Панель адміністратора</a></li>
        <?php } ?>
    </ul>
</div>