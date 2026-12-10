<html>
<head>
</head>
<body>
<h1>Використання циклу DO-WHILE до значення 4</h1>
<?php
$valute = 0;
$i = 1;
do {
    $valute += 2;
    $i += 1;
    if ($valute == 4) {
        echo "Кінець циклу";
        break;
    }
    echo "Число " . $valute . "<br>";
} while ($i <= 10);
?>
</body>
</html>