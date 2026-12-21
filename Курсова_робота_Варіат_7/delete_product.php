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
    <title>Садовий центр - Видалення товару</title>
    <link type="text/css" href="style.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <?php include "header.php"; ?>
        <div class="content">
            <h2>Видалення товару</h2>
            <div class="about-box">
              <?php

              // Отримання ID товару та пошук його назви перед видаленням
              if (isset($_GET["id"])) {
                  $id = (int) $_GET["id"];
                  $res = mysqli_query($db, "SELECT namemodel FROM goods WHERE goodsid = $id");
                  $row = mysqli_fetch_assoc($res);
                  $prodName = "";
                  if ($row) {
                      $prodName = $row["namemodel"];
                  }
                  // Видалення запису товару з бази даних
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