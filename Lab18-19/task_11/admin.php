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
            <div class="about-box">
                <h3>Доступ адміністратора</h3>
                <p>Ви увійшли як адміністратор (<b><?php echo $_SESSION["fullname"]; ?></b>). У цьому розділі доступний перегляд зареєстрованих користувачів системи та їхніх прав доступу.</p>
                <p><a href="catalog.php" class="promo-link">Перейти до каталогу товарів</a></p>
            </div>
            <h3>Список користувачів системи</h3>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ПІБ</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Роль</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Вибірка списку користувачів із бази даних
                    $sql = "SELECT userid, fullname, email, phone, role FROM users ORDER BY userid";
                    $result = mysqli_query($db, $sql);
                    while ($u = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $u["userid"] . "</td>";
                        echo "<td>" . $u["fullname"] . "</td>";
                        echo "<td>" . $u["email"] . "</td>";
                        echo "<td>" . $u["phone"] . "</td>";
                        echo "<td>" . $u["role"] . "</td>";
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
