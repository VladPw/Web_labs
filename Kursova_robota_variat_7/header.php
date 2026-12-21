<?php
$isLogged = isset($_SESSION["userid"]);
$isAdmin = false;
if ($isLogged && $_SESSION["role"] == "admin") {
    $isAdmin = true;
}

$catPage = "auth.php";
$newPage = "auth.php";
$salePage = "auth.php";
if ($isLogged) {
    $catPage = "catalog.php";
    $newPage = "catalog.php?mode=new";
    $salePage = "catalog.php?mode=sale";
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
        <li id="catMenu">
            <a href="<?php echo $catPage; ?>">Каталог товарів ▾</a>
            <ul id="subNav">
                <?php
                $resMenu = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
                while ($rowMenu = mysqli_fetch_assoc($resMenu)) {
                    $link = "auth.php";
                    if ($isLogged) {
                        $link = "catalog.php?cat=" . $rowMenu["catid"];
                    }
                    echo "<li><a href=\"$link\">" . $rowMenu["catname"] . "</a></li>";
                }
                ?>
            </ul>
        </li>
        <li><a href="<?php echo $newPage; ?>">Новинки</a></li>
        <li><a href="<?php echo $salePage; ?>">Акції</a></li>
        <li><a href="about.php#delivery">Доставка і оплата</a></li>
        <li><a href="about.php">Про нас</a></li>
        <?php if ($isAdmin) { ?>
            <li id="admMenu">
                <a href="admin.php">Панель адміністратора ▾</a>
                <ul id="admSubNav">
                    <li><a href="admin.php">Управління товарами</a></li>
                    <li><a href="categories.php">Управління категоріями</a></li>
                </ul>
            </li>
        <?php } ?>
    </ul>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function () {
        $("#catMenu").mouseenter(function () {
            $("#subNav").slideDown(200);
        });
        $("#catMenu").mouseleave(function () {
            $("#subNav").slideUp(150);
        });
        $("#admMenu").mouseenter(function () {
            $("#admSubNav").slideDown(200);
        });
        $("#admMenu").mouseleave(function () {
            $("#admSubNav").slideUp(150);
        });
        $("#filterHead").click(function () {
            $("#filterBody").slideToggle(250);
        });
        $('input[type="text"], input[type="password"], input[type="email"]').focus(function () {
            $(this).css("background-color", "#f1f8e9");
        });
        $('input[type="text"], input[type="password"], input[type="email"]').blur(function () {
            $(this).css("background-color", "#ffffff");
        });
    });
</script>