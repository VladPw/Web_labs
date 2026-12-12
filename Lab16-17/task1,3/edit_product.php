<?php

include "db.php";
function getRandomFileName($path, $format = '')
{
    $path = $path ? $path . '/' : '';
    $i = 1;
    do {
        $name = 'product_' . $i;
        $file = $path . $name . $format;
        $i++;
    } while (file_exists($file));
    return $name;
}
$updated = false;
$id = 0;
if (isset($_POST["save"])) {
    $id = (int) $_POST["goodsid"];
    $name = $_POST["name"];
    $cat = (int) $_POST["cat"];
    $brand = $_POST["brand"];
    $price = (float) $_POST["price"];
    $oldPrice = 0;
    if ($_POST["oldPrice"] != "") {
        $oldPrice = (int) $_POST["oldPrice"];
    }
    $amount = (int) $_POST["amount"];
    $desc = $_POST["desc"];
    $isNew = 0;
    if (isset($_POST["isNew"])) {
        $isNew = 1;
    }
    $img = $_POST["old_img"];
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $fileTmpName = $_FILES["image"]["tmp_name"];
        $errorCode = $_FILES["image"]["error"];
        if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
            $errorMessages = array(
                UPLOAD_ERR_INI_SIZE => "Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP.",
                UPLOAD_ERR_FORM_SIZE => "Розмір файлу перевищив значення MAX_FILE_SIZE в HTML-формі.",
                UPLOAD_ERR_PARTIAL => "Завантажуваний файл був отриманий тільки частково.",
                UPLOAD_ERR_NO_FILE => "Файл не був завантажений.",
                UPLOAD_ERR_NO_TMP_DIR => "Відсутня тимчасова папка.",
                UPLOAD_ERR_CANT_WRITE => "Не вдалося записати файл на диск.",
                UPLOAD_ERR_EXTENSION => "PHP-розширення зупинило завантаження файлу."
            );
            $unknownMessage = "При завантаженні файлу виникла невідома помилка.";
            $outputMessage = isset($errorMessages[$errorCode]) ? $errorMessages[$errorCode] : $unknownMessage;
            die($outputMessage);
        } else {
            $fi = finfo_open(FILEINFO_MIME_TYPE);
            $mime = (string) finfo_file($fi, $fileTmpName);
            if (strpos($mime, "image") === false) {
                die("Можна завантажувати лише зображення.");
            }
            $image = getimagesize($fileTmpName);
            $limitBytes = 1024 * 1024 * 5;
            if (filesize($fileTmpName) > $limitBytes) {
                die("Розмір зображення не повинен перевищувати 5 Мбайт.");
            }
            $extension = image_type_to_extension($image[2]);
            $format = str_replace('jpeg', 'jpg', $extension);
            $fileName = getRandomFileName(__DIR__ . '/upload', $format);

            if (!move_uploaded_file($fileTmpName, __DIR__ . '/upload/' . $fileName . $format)) {
                die('Помилка запису на диск');
            }
            $img = 'upload/' . $fileName . $format;
        }
    }
    $sql = "UPDATE goods SET namemodel=?, catid=?, brand=?, amount=?, Image=?, price=?, old_price=?, is_new=?, description=? WHERE goodsid=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sisisdiisi", $name, $cat, $brand, $amount, $img, $price, $oldPrice, $isNew, $desc, $id);
    $result = mysqli_stmt_execute($stmt);
    if ($result) {
        $updated = true;
    } else {
        die("Помилка оновлення товару в БД.");
    }
} else {
    if (isset($_GET["id"])) {
        $id = (int) $_GET["id"];
    }
}
$res = mysqli_query($db, "SELECT * FROM goods WHERE goodsid = $id");
$row = mysqli_fetch_assoc($res);
if (!$row) {
    die("Товар не знайдено.");
}
$checked = "";
$isNewText = "Ні";
if ($row["is_new"] == 1) {
    $checked = "checked";
    $isNewText = "Так";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Редагування товару</title>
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
            <h2>Редагування товару</h2>
            <?php

            if ($updated) {
                $catId = (int) $row["catid"];
                $catName = $catId;
                $resCat = mysqli_query($db, "SELECT catname FROM categories WHERE catid = $catId");
                $rowCat = mysqli_fetch_assoc($resCat);
                if ($rowCat) {
                    $catName = $rowCat["catname"];
                }
                $prod = array(
                    "ID товару" => $row["goodsid"],
                    "Назва товару" => $row["namemodel"],
                    "Категорія" => $catName,
                    "Виробник" => $row["brand"],
                    "Ціна (грн)" => $row["price"],
                    "Стара ціна (грн)" => $row["old_price"],
                    "Кількість (шт.)" => $row["amount"],
                    "Збережений файл" => $row["Image"],
                    "Опис товару" => $row["description"],
                    "Новинка" => $isNewText
                );
                echo "<div class='about-box'>";
                echo "<h3>Дані товару успішно оновлено.</h3>";
                echo "<p><img src=\"" . $row["Image"] . "\" alt=\"" . $row["namemodel"] . "\" style=\"max-width: 220px; border: 1px solid #c5e1a5; padding: 6px;\"></p>";
                echo "<table class='about-table'>";
                foreach ($prod as $key => $val) {
                    echo "<tr><th>$key</th><td>$val</td></tr>";
                }
                echo "</table>";
                echo "<a href='admin.php' class='promo-link'>Повернутися назад</a>";
                echo "</div>";
            } else {
                ?>
                <div class="adm-box">
                    <h3>Редагування товару (ID: <?php echo $row["goodsid"]; ?>)</h3>
                    <form action="edit_product.php" method="post" enctype="multipart/form-data" onsubmit="return checkForm();">
                        <input type="hidden" name="goodsid" value="<?php echo $row["goodsid"]; ?>" />
                        <input type="hidden" name="old_img" value="<?php echo $row["Image"]; ?>" />
                        <div class="f-row">
                            <div class="f-big">
                                <label>Назва товару:</label>
                                <input type="text" id="name" name="name" value="<?php echo $row["namemodel"]; ?>" />
                            </div>
                            <div class="f-mid">
                                <label>Категорія:</label>
                                <select id="cat" name="cat">
                                    <?php

                                    $resCat = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
                                    while ($rowCat = mysqli_fetch_assoc($resCat)) {
                                        $selected = "";
                                        if ($row["catid"] == $rowCat["catid"]) {
                                            $selected = "selected";
                                        }
                                        echo "<option value='" . $rowCat["catid"] . "' $selected>" . $rowCat["catname"] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="f-mid">
                                <label>Виробник:</label>
                                <input type="text" id="brand" name="brand" value="<?php echo $row["brand"]; ?>" />
                            </div>
                        </div>
                        <div class="f-row">
                            <div class="f-sm">
                                <label>Ціна (грн):</label>
                                <input type="text" id="price" name="price" value="<?php echo $row["price"]; ?>" />
                            </div>
                            <div class="f-sm">
                                <label>Стара ціна (0 - без акції):</label>
                                <input type="text" id="oldPrice" name="oldPrice" value="<?php echo $row["old_price"]; ?>" />
                            </div>
                            <div class="f-sm">
                                <label>Кількість (шт.):</label>
                                <input type="text" id="amount" name="amount" value="<?php echo $row["amount"]; ?>" />
                            </div>
                            <div class="f-mid">
                                <label>Нове зображення (не обов'язково):</label>
                                <input type="file" id="img" name="image" />
                            </div>
                        </div>
                        <div class="f-row">
                            <div class="f-full">
                                <label>Опис товару:</label>
                                <input type="text" id="desc" name="desc" value="<?php echo $row["description"]; ?>" />
                            </div>
                        </div>
                        <div class="f-bottom">
                            <label class="f-check"><input type="checkbox" id="newCheck" name="isNew" <?php echo $checked; ?> /> Новинка</label>
                            <div>
                                <button type="submit" name="save" class="save-btn">Зберегти</button>
                                <button type="button" class="gray-btn" onclick="window.location.href='admin.php'">Скасувати</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php

            }
            ?>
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
        function checkForm() {
            let name = document.getElementById('name').value;
            let brand = document.getElementById('brand').value;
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
            return true;
        }
    </script>
</body>
</html>
<?php

mysqli_close($db);
?>