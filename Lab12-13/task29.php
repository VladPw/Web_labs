<!DOCTYPE html>
<html>
<head>
    <title>Завдання 29 (Варіант 7)</title>
</head>
<body>
<h3>Генерація форми авторизації</h3>
<form method="POST">
    <p>Ширина полів: <input type="number" name="w" value="200" /></p>
    <p>Висота полів: <input type="number" name="h" value="20" /></p>
    <p>Колір літер:
        <select name="color">
            <option value="black">Чорний</option>
            <option value="red">Червоний</option>
            <option value="blue">Синій</option>
            <option value="green">Зелений</option>
            <option value="lightblue">Блакитний</option>
            <option value="lightyellow">Жовтий</option>
            <option value="lightgray">Сірий</option>
        </select>
    </p>
    <p>Колір фону:
        <select name="bg">
            <option value="lightgray">Сірий</option>
            <option value="white">Білий</option>
            <option value="lightyellow">Жовтий</option>
            <option value="blue">Синій</option>
            <option value="lightblue">Блакитний</option>
            <option value="black">Чорний</option>
            <option value="red">Червоний</option>
            <option value="green">Зелений</option>
        </select>
    </p>
    <p>Розмір шрифту: <input type="number" name="size" value="14" /></p>
    <input type="submit" name="submit" value="Згенерувати">
</form>
<?php
function auth($w = 200, $h = 20, $color = "black", $bg = "white", $size = 14)
{
    echo "<div style='background-color: $bg; color: $color; font-size: {$size}px; padding: 15px; display: inline-block; border: 1px solid black;'>";
    echo "<h3>Авторизація</h3>";
    echo "<form method='POST'>";
    echo "<p>Логін:<br><input type='text' name='login' style='width: {$w}px; height: {$h}px; color: $color; font-size: {$size}px;'></p>";
    echo "<p>Пароль:<br><input type='password' name='pass' style='width: {$w}px; height: {$h}px; color: $color; font-size: {$size}px;'></p>";
    echo "<input type='submit' value='Увійти' style='color: $color; font-size: {$size}px;'>";
    echo "</form>";
    echo "</div>";
}
if (isset($_POST["submit"])) {
    $w = $_POST["w"];
    $h = $_POST["h"];
    $color = $_POST["color"];
    $bg = $_POST["bg"];
    $size = $_POST["size"];
    if (strlen($w) == 0 || strlen($h) == 0 || strlen($size) == 0) {
        echo "Не всі поля заповнено, використано параметри за замовчуванням:<br><br>";
        auth();
    } else {
        echo "<h3>Згенерована форма:</h3>";
        auth($w, $h, $color, $bg, $size);
    }
}
?>
</body>
</html>