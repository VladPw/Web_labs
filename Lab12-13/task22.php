<html>
<head>
</head>
<body>
<h1>Використання циклу DO-WHILE</h1>
<?php
$valute = 0;
$i = 1;
do {
    $valute += 2;
    $i += 1;
    echo "Число " . $valute . "<br>";
} while ($i <= 10);
?>
</body>
</html>