<html>
<head>
    <title>Завдання 27 (Варіант 7)</title>
</head>
<body>
<h1>Масиви A і B(елементи, кратні трьом)</h1>
<?php
$A = range(1, 25);
$B = array();
echo "Масив A:<br>";
for ($i = 0; $i < count($A); $i++) {
    echo $A[$i] . " ";
    if ($A[$i] % 3 == 0) {
        $B[] = $A[$i];
    }
}
echo "<br><br>Масив B:<br>";
for ($i = 0; $i < count($B); $i++) {
    echo $B[$i] . " ";
}
?>
</body>
</html>