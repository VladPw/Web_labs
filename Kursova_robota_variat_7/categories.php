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
$msg = "";
$err = "";
// Додавання нової категорії до бази даних
if (isset($_POST["add"])) {
    $catname = "";
    if (isset($_POST["catname"])) {
        $catname = trim($_POST["catname"]);
    }
    if ($catname == "") {
        $err = "Введіть назву категорії.";
    } else {
        $sql = "INSERT INTO categories (catname) VALUES (?)";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "s", $catname);
        $result = mysqli_stmt_execute($stmt);
        if ($result) {
            $msg = "Категорію успішно додано.";
        } else {
            $err = "Помилка додавання категорії.";
        }
    }
}
// Збереження зміненої назви категорії
if (isset($_POST["save"])) {
    $catid = (int) $_POST["catid"];
    $catname = "";
    if (isset($_POST["catname"])) {
        $catname = trim($_POST["catname"]);
    }
    if ($catname == "") {
        $err = "Введіть назву категорії.";
    } else {
        $sql = "UPDATE categories SET catname=? WHERE catid=?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "si", $catname, $catid);
        $result = mysqli_stmt_execute($stmt);
        if ($result) {
            $msg = "Назву категорії успішно оновлено.";
        } else {
            $err = "Помилка оновлення категорії.";
        }
    }
}
// Видалення категорії з перевіркою на наявність в ній товарів
if (isset($_GET["del"])) {
    $delId = (int) $_GET["del"];
    $resCheck = mysqli_query($db, "SELECT goodsid FROM goods WHERE catid = $delId");
    if (mysqli_fetch_assoc($resCheck)) {
        $err = "Не можна видалити категорію, оскільки в ній є товари.";
    } else {
        $sql = "DELETE FROM categories WHERE catid=?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "i", $delId);
        $result = mysqli_stmt_execute($stmt);
        if ($result) {
            $msg = "Категорію успішно видалено.";
        } else {
            $err = "Помилка видалення категорії.";
        }
    }
}
// Завантаження даних категорії для режиму редагування
$editId = 0;
$editName = "";
if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];
    $resEdit = mysqli_query($db, "SELECT * FROM categories WHERE catid = $id");
    $rowEdit = mysqli_fetch_assoc($resEdit);
    if ($rowEdit) {
        $editId = $rowEdit["catid"];
        $editName = $rowEdit["catname"];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Садовий центр - Управління категоріями</title>
    <link type="text/css" href="style.css" rel="stylesheet" />
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Управління категоріями</h2>
            <p class="adm-top">
                <a href="admin.php" class="promo-link">← Повернутися до товарів</a>
            </p>
            <?php

            if ($msg != "") {
                echo "<p class=\"msg-ok\">$msg</p>";
            }
            if ($err != "") {
                echo "<p class=\"msg-err\">$err</p>";
            }
            ?>
            <!-- Форма додавання або редагування категорії -->
            <div class="adm-box">
                <?php if ($editId > 0) { ?>
                    <h3>Редагування категорії (ID: <?php echo $editId; ?>)</h3>
                    <form action="categories.php" method="post" onsubmit="return checkCatForm();">
                        <input type="hidden" name="catid" value="<?php echo $editId; ?>" />
                        <div class="f-row">
                            <div class="f-full">
                                <label>Назва категорії:</label>
                                <input type="text" id="catname" name="catname" value="<?php echo htmlspecialchars($editName, ENT_QUOTES); ?>" />
                            </div>
                        </div>
                        <div class="f-bottom">
                            <div></div>
                            <div>
                                <button type="submit" name="save" class="save-btn">Зберегти</button>
                                <button type="button" class="gray-btn" onclick="window.location.href='categories.php'">Скасувати</button>
                            </div>
                        </div>
                    </form>
                <?php } else { ?>
                    <h3>Додати нову категорію</h3>
                    <form action="categories.php" method="post" onsubmit="return checkCatForm();">
                        <div class="f-row">
                            <div class="f-full">
                                <label>Назва категорії:</label>
                                <input type="text" id="catname" name="catname" />
                            </div>
                        </div>
                        <div class="f-bottom">
                            <div></div>
                            <div>
                                <button type="submit" name="add" class="save-btn">Додати категорію</button>
                            </div>
                        </div>
                    </form>
                <?php } ?>
            </div>
            <!-- Таблиця категорій із підрахунком кількості товарів -->
            <h3>Список категорій</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Назва категорії</th>
                        <th>Кількість товарів</th>
                        <th>Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Вибірка категорій і підрахунок товарів у кожній із них
                    $resCat = mysqli_query($db, "SELECT * FROM categories ORDER BY catid");
                    while ($rowCat = mysqli_fetch_assoc($resCat)) {
                        $cid = (int) $rowCat["catid"];
                        $cnt = 0;
                        $resCnt = mysqli_query($db, "SELECT goodsid FROM goods WHERE catid = $cid");
                        while (mysqli_fetch_assoc($resCnt)) {
                            $cnt++;
                        }
                        echo "<tr>";
                        echo "<td>" . $cid . "</td>";
                        echo "<td>" . $rowCat["catname"] . "</td>";
                        echo "<td>" . $cnt . "</td>";
                        echo "<td>";
                        echo "<a href=\"categories.php?edit=" . $cid . "\" class=\"edit-link\">Змінити</a><br>";
                        echo "<a href=\"categories.php?del=" . $cid . "\" class=\"del-link\" onclick=\"return confirm('Видалити цю категорію?');\">Видалити</a>";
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
        // Перевірка заповнення назви категорії перед відправкою
        function checkCatForm() {
            let catname = document.getElementById('catname').value.trim();
            if (catname == "") {
                alert("Введіть назву категорії");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
<?php

// Закриття з'єднання з базою даних
mysqli_close($db);
?>
