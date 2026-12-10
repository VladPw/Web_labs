<html>
<head>
    <title>Завдання 26 (Варіант 7)</title>
</head>
<body>
<h1>Поділ одноклітинної амеби</h1>
<table border="1">
    <tr>
        <th>Години</th>
        <th>Кількість амеб</th>
    </tr>
<?php
$a = 1;
for ($i = 3; $i <= 48; $i += 3) {
    $a *= 2;
    echo "<tr><td>" . $i . "</td><td>" . $a . "</td></tr>";
}
?>
</table>
</body>
</html>