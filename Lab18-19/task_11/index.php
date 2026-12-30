<?php
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Садовий центр - Головна</title>
    <link type="text/css" href="style.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Електронний каталог «Садовий центр»</h2>
            <div class="info-block">
                <?php if ($isLogged) { ?>
                    <h3>Вітаємо, <?php echo $_SESSION["fullname"]; ?>!</h3>
                    <p>Ви успішно авторизовані в системі. Оберіть доступний розділ сайту нижче або у головному меню.</p>
                    <div class="info-btns">
                        <a href="catalog.php" class="btn-white">Перейти до каталогу</a>
                        <?php if ($isAdmin) { ?>
                            <a href="admin.php" class="btn-green">Панель адміністратора</a>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <h3>Доступ до каталогу товарів</h3>
                    <p>Для перегляду каталогу садового інвентарю або доступу до панелі адміністратора необхідно увійти в обліковий запис чи зареєструватися.</p>
                    <div class="info-btns">
                        <a href="auth.php" class="btn-white">Увійти / Зареєструватися</a>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="footer">
            <div class="foot-box">
                <div class="foot-l">Садовий центр</div>
                <div class="foot-c">Виконав студент групи ІТ-41/1 Зякун Владислав Олександрович</div>
                <div class="foot-r">+38 (050) 123-45-67</div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
mysqli_close($db);
?>