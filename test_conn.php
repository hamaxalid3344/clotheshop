<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing connections...\n";

$hosts = ["localhost", "127.0.0.1"];
foreach ($hosts as $host) {
    echo "Host: $host\n";
    $conn = @mysqli_connect($host, "root", "");
    if ($conn) {
        echo "  SUCCESS with empty password!\n";
        mysqli_close($conn);
    } else {
        echo "  FAILED: " . mysqli_connect_error() . "\n";
    }
}
?>
