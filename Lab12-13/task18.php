<html>
<head>
    <title>Використання оператора switch</title>
</head>
<body>
<h1>Використання оператора switch</h1>
<?php
$temp = 31;
switch ($temp) {
    case 23:
    case 24:
    case 25:
    case 26:
        echo "Приємна погода";
        break;
    case 27:
    case 28:
    case 29:
    case 30:
        echo "Все ще приємна погода";
        break;
    case 31:
    case 32:
    case 33:
        echo "Становится жарковато";
        break;
    default:
        echo "Температура поза діапазоном";
}
?>
</body>
</html>