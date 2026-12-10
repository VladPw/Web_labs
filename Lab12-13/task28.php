<html>
<head>
    <title>Завдання 28</title>
</head>
<body>
<h1>Середній бал студентів групи ІТ-41</h1>
<?php
$students = array(
    "Лєпіхін" => 92.5,
    "Грінченко" => 85.2,
    "Мізерний" => 96.9,
    "Сагайдак" => 88.0,
    "Манько" => 93.6
);
function show($arr)
{
    echo "<table border='1'>";
    echo "<tr><td>Прізвище</td><td>Середній бал</td></tr>";
    foreach ($arr as $key => $val) {
        echo "<tr><td>$key</td><td>$val</td></tr>";
    }
    echo "</table>";
}
function avg($arr)
{
    $sum = 0;
    foreach ($arr as $val) {
        $sum += $val;
    }
    $avg = $sum / count($arr);
    return $avg;
}
show($students);
echo "<br>Середній бал групи: " . avg($students);
?>
</body>
</html>