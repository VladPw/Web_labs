<html>
<head>
    <title>Завдання 25 (Варіант 7)</title>
</head>
<body>
<h1>Завдання 25 (Варіант 7)</h1>
<?php
$a = 10;
$b = 4;
if ($a > $b) {
    $x = 5 * $a + $b;
} elseif ($a == $b) {
    $x = -125;
} else {
    $x = ($a - 5) / $b;
}
echo "a = " . $a . "<br>";
echo "b = " . $b . "<br>";
echo "Результат: х = " . $x;
?>
</body>
</html>