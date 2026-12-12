<?php

include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Видалення товару</title>
    <link type="text/css" href="style.css" rel="stylesheet" />
</head>
<body>
    <div class="main">
        <div class="header">
            <img src="image/0.jpg" class="header-bg" alt="Садовий центр" />
            <div class="header-overlay"></div>
            <div class="header-logo">
                <a href="index.html" class="logo">Садовий центр</a>
                <a href="index.html" class="account-log">Вийти</a>
            </div>
        </div>
        <div class="menu">
            <ul id="nav">
                <li><a href="admin.php">Управління товарами</a></li>
                <li><a href="catalog.html">Каталог товарів</a></li>
                <li><a href="index.html">На головну</a></li>
                <li><a href="about.html">Про нас</a></li>
            </ul>
        </div>
        <div class="content">
            <h2>Видалення товару</h2>
            <div class="about-box">
                <?php

                if (isset($_GET["id"])) {
                    $id = (int) $_GET["id"];
                    $res = mysqli_query($db, "SELECT namemodel FROM goods WHERE goodsid = $id");
                    $row = mysqli_fetch_assoc($res);
                    $prodName = "";
                    if ($row) {
                        $prodName = $row["namemodel"];
                    }
                    $sql = "DELETE FROM goods WHERE goodsid=?";
                    $stmt = mysqli_prepare($db, $sql);
                    mysqli_stmt_bind_param($stmt, "i", $id);
                    $result = mysqli_stmt_execute($stmt);
                    if ($result) {
                        echo "<h3>Товар «" . $prodName . "» (ID: " . $id . ") успішно видалено з бази даних</h3>";
                    } else {
                        echo "<h3>Помилка видалення товару.</h3>";
                    }
                } else {
                    echo "<h3>Не передано ID товару.</h3>";
                }
                mysqli_close($db);
                ?>
                <a href="admin.php" class="promo-link">Повернутися назад</a>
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