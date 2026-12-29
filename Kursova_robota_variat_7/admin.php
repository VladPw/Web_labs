<?php
include "db.php";
// Перевірка авторизації та прав адміністратора
if (!isset($_SESSION["userid"])) {
    mysqli_close($db);
    header("Location: auth.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    mysqli_close($db);
    header("Location: catalog.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Садовий центр - Панель адміністратора</title>
    <link type="text/css" href="style.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Панель адміністратора</h2>
            <p class="adm-top">
                <a href="categories.php" class="promo-link">Управління категоріями</a>
            </p>
            <!-- Форма додавання нового товару -->
            <div class="adm-box">
                <h3 id="admTitle">Додати новий товар</h3>
                <form action="add_product.php" method="post" enctype="multipart/form-data" onsubmit="return checkForm();">
                    <div class="f-row">
                        <div class="f-big">
                            <label>Назва товару:</label>
                            <input type="text" id="name" name="name">
                        </div>
                        <div class="f-mid">
                            <label>Категорія:</label>
                            <select id="cat" name="cat">
                                <?php

                                // Завантаження списку категорій із бази даних
                                $resCat = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
                                while ($rowCat = mysqli_fetch_assoc($resCat)) {
                                    echo "<option value='" . $rowCat["catid"] . "'>" . $rowCat["catname"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="f-mid">
                            <label>Виробник:</label>
                            <input type="text" id="brand" name="brand">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-sm">
                            <label>Ціна (грн):</label>
                            <input type="text" id="price" name="price">
                        </div>
                        <div class="f-sm">
                            <label>Стара ціна (0 - без акції):</label>
                            <input type="text" id="oldPrice" name="oldPrice" value="0">
                        </div>
                        <div class="f-sm">
                            <label>Кількість (шт.):</label>
                            <input type="text" id="amount" name="amount">
                        </div>
                        <div class="f-mid">
                            <label>Зображення товару:</label>
                            <input type="file" id="img" name="image">
                        </div>
                    </div>
                    <div class="f-row">
                        <div class="f-full">
                            <label>Опис товару:</label>
                            <input type="text" id="desc" name="desc">
                        </div>
                    </div>
                    <div class="f-bottom">
                        <label class="f-check"><input type="checkbox" id="newCheck" name="isNew"> Новинка</label>
                        <div>
                            <button type="submit" class="save-btn" id="saveBtn">Додати товар</button>
                            <button type="button" class="gray-btn" onclick="clearForm()">Очистити</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Таблиця списку товарів із кнопками керування -->
            <h3>Список товарів</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Назва</th>
                        <th>Категорія</th>
                        <th>Виробник</th>
                        <th>Ціна</th>
                        <th>К-сть</th>
                        <th>Дії</th>
                    </tr>
                </thead>
                <tbody id="list">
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
                        echo "<td><img src=\"" . $p["Image"] . "\" alt=\"" . $nameText . "\"></td>";
                        echo "<td>" . $nameText . "</td>";
                        echo "<td>" . $p["catname"] . "</td>";
                        echo "<td>" . $p["brand"] . "</td>";
                        echo "<td>" . $priceText . "</td>";
                        echo "<td>" . $p["amount"] . " шт.</td>";
                        echo "<td>";
                        echo "<a href=\"edit_product.php?id=" . $p["goodsid"] . "\" class=\"edit-link\">Змінити</a><br>";
                        echo "<a href=\"delete_product.php?id=" . $p["goodsid"] . "\" class=\"del-link\" onclick=\"return confirm('Видалити цей товар?');\">Видалити</a>";
                        echo "</td>";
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
    <script>
        // Перевірка заповнення форми додавання товару
        function checkForm() {
            let name = document.getElementById('name').value.trim();
let brand = document.getElementById('brand').value.trim();
            let price = document.getElementById('price').value;
            let oldPrice = document.getElementById('oldPrice').value;
            let amount = document.getElementById('amount').value;
            let numRegex = /^[0-9]+$/;
            if (name == "" || brand == "" || price == "" || amount == "") {
                alert("Заповніть назву, виробника, ціну та кількість");
                return false;
            }
            if (!price.match(numRegex) || Number(price) == 0 || !amount.match(numRegex)) {
                alert("Ціна та кількість мають бути цілими числами");
                return false;
            }
            if (oldPrice != "" && !oldPrice.match(numRegex)) {
                alert("Стара ціна має бути цілим числом");
                return false;
            }
            if (oldPrice != "" && Number(oldPrice) > 0 && Number(oldPrice) <= Number(price)) {
    alert("Стара ціна має бути більшою за поточну або 0");
    return false;
}
            return true;
        }
        // Очищення полів форми
        function clearForm() {
            document.getElementById('name').value = "";
            document.getElementById('cat').selectedIndex = 0;
            document.getElementById('brand').value = "";
            document.getElementById('price').value = "";
            document.getElementById('oldPrice').value = "0";
            document.getElementById('amount').value = "";
            document.getElementById('img').value = "";
            document.getElementById('desc').value = "";
            document.getElementById('newCheck').checked = false;
        }
    </script>
</body>
</html>
<?php

// Закриття з'єднання з базою даних
mysqli_close($db);
?>
