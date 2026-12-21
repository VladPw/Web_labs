<?php

include "db.php";
// Перевірка авторизації, ролі адміністратора та наявності POST-запиту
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
if (!isset($_POST["name"])) {
    mysqli_close($db);
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Додавання товару</title>
    <link type="text/css" href="style.css" rel="stylesheet" />
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Додавання товару</h2>
            <div class="about-box">
                <h3>Результат додавання товару</h3>
                <?php

                // Генерація унікальної назви для файлу зображення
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
                // Перевірка та завантаження зображення товару в папку upload
                $img = "image/no_image.jpg";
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
                        echo '<p><b>Зображення успішно завантажене!</b></p>';
                    }
                }
                // Зчитування даних нового товару з форми
                $name = "";
                $cat = 1;
                $brand = "";
                $price = 0;
                $oldPrice = 0;
                $amount = 0;
                $desc = "Опис товару відсутній.";
                $isNew = 0;
                $isNewText = "Ні";
                if (isset($_POST["name"]) && $_POST["name"] != "")
                    $name = $_POST["name"];
                if (isset($_POST["cat"]) && $_POST["cat"] != "")
                    $cat = (int) $_POST["cat"];
                if (isset($_POST["brand"]) && $_POST["brand"] != "")
                    $brand = $_POST["brand"];
                if (isset($_POST["price"]) && $_POST["price"] != "")
                    $price = (float) $_POST["price"];
                if (isset($_POST["oldPrice"]) && $_POST["oldPrice"] != "")
                    $oldPrice = (int) $_POST["oldPrice"];
                if (isset($_POST["amount"]) && $_POST["amount"] != "")
                    $amount = (int) $_POST["amount"];
                if (isset($_POST["desc"]) && $_POST["desc"] != "")
                    $desc = $_POST["desc"];
                if (isset($_POST["isNew"])) {
                    $isNew = 1;
                    $isNewText = "Так";
                }
                // Збереження нового товару в таблиці goods
                $sql = "INSERT INTO goods (namemodel, catid, brand, amount, Image, price, old_price, is_new, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($db, $sql);
                mysqli_stmt_bind_param($stmt, "sisisdiis", $name, $cat, $brand, $amount, $img, $price, $oldPrice, $isNew, $desc);
                $result = mysqli_stmt_execute($stmt);

                if ($result) {
                    echo "<p><b>Товар успішно додано до бази даних.</b></p>";
                } else {
                    die("Помилка додавання товару в БД.");
                }
                // Отримання назви категорії та виведення таблиці з результатом
                $catName = $cat;
                $resCat = mysqli_query($db, "SELECT catname FROM categories WHERE catid = $cat");
                $rowCat = mysqli_fetch_assoc($resCat);
                if ($rowCat) {
                    $catName = $rowCat["catname"];
                }
                $prod = array(
                    "Назва товару" => $name,
                    "Категорія" => $catName,
                    "Виробник" => $brand,
                    "Ціна (грн)" => $price,
                    "Стара ціна (грн)" => $oldPrice,
                    "Кількість (шт.)" => $amount,
                    "Збережений файл" => $img,
                    "Опис товару" => $desc,
                    "Новинка" => $isNewText
                );
                echo "<p><img src=\"$img\" alt=\"$name\" class=\"res-img\"></p>";
                echo "<table class='about-table'>";
                foreach ($prod as $key => $val) {
                    echo "<tr><th>$key</th><td>$val</td></tr>";
                }
                echo "</table>";
                // Закриття з'єднання з базою даних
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