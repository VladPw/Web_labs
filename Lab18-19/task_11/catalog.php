<?php
include "db.php";
// Обмеження доступу до каталогу для неавторизованих користувачів
if (!isset($_SESSION["userid"])) {
    mysqli_close($db);
    header("Location: auth.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Садовий центр - Каталог товарів</title>
    <link type="text/css" href="style.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Каталог товарів</h2>
            <div class="about-box">
                <h3>Особистий кабінет користувача</h3>
                <p>Вітаємо, <b><?php echo $_SESSION["fullname"]; ?></b>! Ваша роль у системі: <b><?php echo $_SESSION["role"]; ?></b>.</p>
                <p>Нижче наведено актуальний перелік садового інвентарю, доступний для авторизованих користувачів сайту.</p>
                <?php if ($isAdmin) { ?>
                    <p><a href="admin.php" class="promo-link">Перейти до панелі адміністратора</a></p>
                <?php } ?>
            </div>
            <h3>Список товарів</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Назва</th>
                        <th>Категорія</th>
                        <th>Виробник</th>
                        <th>Ціна</th>
                        <th>К-сть</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Вибірка всіх товарів із назвами категорій та виведення рядків таблиці
                    $sql = "SELECT goods.*, categories.catname FROM goods LEFT JOIN categories ON goods.catid = categories.catid ORDER BY goods.goodsid";
                    $result = mysqli_query($db, $sql);
                    while ($p = mysqli_fetch_assoc($result)) {
                        $nameText = $p["namemodel"];
                        if ($p["is_new"] == 1) {
                            $nameText = $nameText . " (новинка)";
                        }
                        $priceText = $p["price"] . " грн";
                        if ($p["old_price"] > $p["price"]) {
                            $priceText = "<s>" . $p["old_price"] . "</s> " . $p["price"] . " грн";
                        }
                        echo "<tr>";
                        echo "<td>" . $p["goodsid"] . "</td>";
                        echo "<td>" . $nameText . "</td>";
                        echo "<td>" . $p["catname"] . "</td>";
                        echo "<td>" . $p["brand"] . "</td>";
                        echo "<td>" . $priceText . "</td>";
                        echo "<td>" . $p["amount"] . " шт.</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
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
// Закриття з'єднання з базою даних
mysqli_close($db);
?>