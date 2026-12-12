<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Додавання товару</title>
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
                <li><a href="admin.html">Управління товарами</a></li>
                <li><a href="catalog.html">Каталог товарів</a></li>
                <li><a href="index.html">На головну</a></li>
                <li><a href="about.html">Про нас</a></li>
            </ul>
        </div>
        <div class="content">
            <h2>Додавання товару</h2>
            <div class="about-box">
                <h3>Дані нового товару</h3>
                <?php

                $name = "не визначено";
                $cat = "не визначено";
                $brand = "не визначено";
                $price = "не визначено";
                $oldPrice = "0";
                $amount = "не визначено";
                $img = "image/0.jpg";
                $desc = "Опис товару відсутній.";
                $isNew = "Ні";
                if (isset($_POST["name"]) && $_POST["name"] != "") {
                    $name = $_POST["name"];
                }
                if (isset($_POST["cat"]) && $_POST["cat"] != "") {
                    $cat = $_POST["cat"];
                }
                if (isset($_POST["brand"]) && $_POST["brand"] != "") {
                    $brand = $_POST["brand"];
                }
                if (isset($_POST["price"]) && $_POST["price"] != "") {
                    $price = $_POST["price"];
                }
                if (isset($_POST["oldPrice"]) && $_POST["oldPrice"] != "") {
                    $oldPrice = $_POST["oldPrice"];
                }
                if (isset($_POST["amount"]) && $_POST["amount"] != "") {
                    $amount = $_POST["amount"];
                }
                if (isset($_POST["img"]) && $_POST["img"] != "") {
                    $img = $_POST["img"];
                }
                if (isset($_POST["desc"]) && $_POST["desc"] != "") {
                    $desc = $_POST["desc"];
                }
                if (isset($_POST["isNew"])) {
                    $isNew = "Так";
                }
                $prod = array(
                    "Назва товару" => $name,
                    "Категорія" => $cat,
                    "Виробник" => $brand,
                    "Ціна (грн)" => $price,
                    "Стара ціна (грн)" => $oldPrice,
                    "Кількість (шт.)" => $amount,
                    "Шлях до фото" => $img,
                    "Опис товару" => $desc,
                    "Новинка" => $isNew
                );
                echo "<table class='about-table'>";
                foreach ($prod as $key => $val) {
                    echo "<tr><th>$key</th><td>$val</td></tr>";
                }
                echo "</table>";
                echo "<p><b>Дані у масиві PHP:</b></p>";
                echo "<pre style='background-color: #eff2eb; padding: 10px; margin-bottom: 18px; font-size: 13px; overflow-x: auto;'>";
                var_dump($prod);
                echo "</pre>";
                ?>
                <br />
                <a href="admin.html" class="promo-link">Повернутися назад</a>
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
