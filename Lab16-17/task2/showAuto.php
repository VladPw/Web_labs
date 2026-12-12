<!DOCTYPE html>
<html>
<head>
    <title>Інформація про автомобілі</title>
</head>
<body>
<?php
$db = mysqli_connect("localhost", "root", "");
mysqli_set_charset($db, "utf8mb4");
$a = mysqli_select_db($db, "avto");
if ($a) {
    echo "";
} else {
    echo "error!";
}
echo "<h3>Інформація про автомобілі</h3>";
$ggg = "SELECT * FROM auto";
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
mysqli_close($db);
?>
</body>
</html>