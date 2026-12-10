<html>
<head>
</head>
<body>
<h1>Використання циклу FOR</h1>
<?php
// Варіант 1
for ($i = 1; $i <= 10; $i++) {
    echo $i;
}
// Варіант 2
for ($i = 1; ; $i++) {
    if ($i > 10)
        break;
    echo $i;
}
?>
</body>
</html>