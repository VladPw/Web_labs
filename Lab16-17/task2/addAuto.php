<!DOCTYPE html>
<html>
<head>
    <title>Інформація про автомобільні запчастини</title>
</head>
<body>
<?php
$db = mysqli_connect("localhost", "root", "");
mysqli_set_charset($db, "utf8mb4");
$a = mysqli_select_db($db, "avto");
echo "<h3>Інформація про автомобілі</h3>";
$result = mysqli_query($db, "INSERT INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES ('A7', 'BMW', '2007-01-11', 'grey', 30000)");
table("SELECT * FROM auto", $db);
echo "<br>";
table("SELECT * FROM supplier", $db);
echo "<br>";
table("SELECT * FROM auto_parts", $db);
echo "<br>";
table("SELECT * FROM supply", $db);
function table($ggg, $db) {
    $result = mysqli_query($db, $ggg);
    if ($result) {
        echo "";
    } else {
        echo "error!";
    }
    echo "<table border='3'>";
    $p = 1;
    while ($myrow = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        if ($p == 1) {
            echo "<tr>";
            foreach ($myrow as $ind => $buf) {
                echo "<td>$ind</td>";
            }
            echo "</tr>";
            $p = 2;
        }
        echo "<tr>";
        foreach ($myrow as $buf) {
            echo "<td>$buf</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
mysqli_close($db);
?>
</body>
</html>
