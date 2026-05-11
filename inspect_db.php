<?php
include 'db.php';
$result = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_row($result)) {
    echo $row[0] . "\n";
    $res2 = mysqli_query($conn, "DESCRIBE " . $row[0]);
    while ($row2 = mysqli_fetch_assoc($res2)) {
        print_r($row2);
    }
    echo "-------------------\n";
}
?>
