<?php

include "db.php";
// Обмеження доступу до каталогу для неавторизованих користувачів
if (!isset($_SESSION["userid"])) {
    mysqli_close($db);
    header("Location: auth.php");
    exit;
}
// Вибірка товарів із категоріями та підготовка масиву для JavaScript
$sql = "SELECT goods.*, categories.catname FROM goods LEFT JOIN categories ON goods.catid = categories.catid ORDER BY goods.goodsid";
$res = mysqli_query($db, $sql);
$products = array();
while ($p = mysqli_fetch_assoc($res)) {
    $products[] = array(
        "id" => (int) $p["goodsid"],
        "name" => $p["namemodel"],
        "type" => "cat" . $p["catid"],
        "category" => $p["catname"],
        "brand" => $p["brand"],
        "price" => (float) $p["price"],
        "oldPrice" => (int) $p["old_price"],
        "amount" => (int) $p["amount"],
        "image" => $p["Image"],
        "isNew" => ($p["is_new"] == 1),
        "desc" => $p["description"]
    );
}
// Зчитування початкової категорії або режиму показу
$startCat = "";
if (isset($_GET["cat"]) && $_GET["cat"] != "") {
    $startCat = "cat" . (int) $_GET["cat"];
}
$startMode = "";
if (isset($_GET["mode"]) && $_GET["mode"] != "") {
    $startMode = $_GET["mode"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Каталог товарів</title>
    <link type="text/css" href="style.css" rel="stylesheet" />
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content cat-content">
            <h2 id="catTitle">Каталог товарів</h2>
            <div class="shop-box">
                <!-- Бічна панель категорій, фільтрів і сортування -->
                <div class="left-bar">
                    <div class="bar-head" id="filterHead">Категорії та фільтри</div>
                    <div class="bar-body" id="filterBody">
                        <ul class="cat-list">
                            <li><a href="#" id="all" class="cat-act" onclick="store.selectCat('all'); return false;">Усі товари</a></li>
                            <?php

                            // Виведення списку категорій із бази даних
                            $resCat = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
                            while ($rowCat = mysqli_fetch_assoc($resCat)) {
                                $cid = "cat" . $rowCat["catid"];
                                echo "<li><a href=\"#\" id=\"$cid\" onclick=\"store.selectCat('$cid'); return false;\">" . $rowCat["catname"] . "</a></li>";
                            }
                            ?>
                        </ul>
                        <div class="f-block">
                            <p class="f-title">Ціна (грн):</p>
                            <div class="price-row">
                                <input type="text" id="priceFrom" placeholder="Від" onkeyup="store.showProducts()" />
                                <input type="text" id="priceTo" placeholder="До" onkeyup="store.showProducts()" />
                            </div>
                        </div>
                        <div class="f-block">
                            <p class="f-title">Виробник:</p>
                            <select id="brand" class="f-select" onchange="store.showProducts()">
                                <option value="all">Усі виробники</option>
                                <?php

                                // Виведення списку унікальних виробників із бази даних
                                $resBrand = mysqli_query($db, "SELECT DISTINCT brand FROM goods ORDER BY brand");
                                while ($rowBrand = mysqli_fetch_assoc($resBrand)) {
                                    echo "<option value=\"" . $rowBrand["brand"] . "\">" . $rowBrand["brand"] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="f-block">
                            <p class="f-title">Відбір:</p>
                            <label class="f-check"><input type="checkbox" id="newCheck" onchange="store.showProducts()" /> Тільки новинки</label>
                            <label class="f-check"><input type="checkbox" id="saleCheck" onchange="store.showProducts()" /> Зі знижкою</label>
                        </div>
                        <div class="f-block">
                            <p class="f-title">Сортування:</p>
                            <label class="f-check"><input type="radio" id="sortDef" name="sort" value="default" checked onchange="store.showProducts()" /> За замовчуванням</label>
                            <label class="f-check"><input type="radio" name="sort" value="asc" onchange="store.showProducts()" /> Спочатку дешевші</label>
                            <label class="f-check"><input type="radio" name="sort" value="desc" onchange="store.showProducts()" /> Спочатку дорожчі</label>
                        </div>
                        <button class="clear-btn" onclick="store.clearFilter()">Скинути все</button>
                    </div>
                </div>
                <!-- Центральна область: пошук і картки товарів  -->
                <div class="center-cat">
                    <div id="catView">
                        <div class="search-box">
                            <input type="text" id="search" placeholder="Пошук за назвою або виробником..." onkeyup="store.showProducts()" />
                        </div>
                        <div id="catalog">Завантаження товарів...</div>
                    </div>
                    <div id="prodInfo" style="display: none;"></div>
                </div>
                <!-- Панель кошика товарів -->
                <div class="right-bar">
                    <div class="bar-head">Кошик товарів</div>
                    <div class="bar-body">
                        <div id="list">
                            <p class="empty-b">Кошик порожній</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Нижня частина сторінки -->
        <div class="footer">
            <div class="foot-box">
                <div class="foot-l">Садовий центр</div>
                <div class="foot-c">Виконав студент групи ІТ-41/1 Зякун Владислав Олександрович</div>
                <div class="foot-r">+38 (050) 123-45-67</div>
            </div>
        </div>
    </div>
    <script src="store.js" charset="UTF-8"></script>
    <script>
        // Ініціалізація каталогу, передача товарів із PHP та вибір стартового фільтра
        let store = new Store();
        let data = <?php echo json_encode($products); ?>;
        store.fillStoreWithProducts(data);
        <?php

        if ($startCat != "") {
            echo "store.selectCat('$startCat');";
        } else if ($startMode == "new") {
            echo "store.showNew();";
        } else if ($startMode == "sale") {
            echo "store.showSale();";
        }
        ?>
    </script>
</body>
</html>
<?php

// Закриття з'єднання з базою даних
mysqli_close($db);
?>
