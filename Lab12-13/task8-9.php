<html>
<head>
    <title>Змінні, що містять в собі імена інших змінних</title>
</head>
<body>
<h1>Змінні, що містять в собі імена інших змінних</h1>
<?php
$apples = 4;
$oranges = 3;
$fruitname = "oranges";
echo "Кількість апельсинів: {$$fruitname}.<br>";
$fruitname = "apples";
echo "Кількість яблук: {$$fruitname}.<br>";
?>
</body>
</html>