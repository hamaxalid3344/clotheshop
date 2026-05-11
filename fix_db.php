<?php
$passwords = ["", "root", "12345678", "password", "mysql"];
$found = false;

foreach ($passwords as $p) {
    try {
        $conn = @mysqli_connect("localhost", "root", $p);
        if ($conn) {
            echo "SUCCESS! Password for root is: '$p'\n";
            $found = true;
            
            // Update db.php
            $content = "<?php\n";
            $content .= "\$conn = mysqli_connect(\"localhost\", \"root\", \"$p\", \"kalle_shop\");\n\n";
            $content .= "if (!\$conn) {\n";
            $content .= "    die(\"Connection failed: \" . mysqli_connect_error());\n";
            $content .= "}\n\n";
            $content .= "mysqli_set_charset(\$conn, \"utf8mb4\");\n";
            $content .= "?>";
            
            file_put_contents('db.php', $content);
            echo "Updated db.php with the correct password.\n";
            mysqli_close($conn);
            break;
        }
    } catch (Exception $e) {
        // Continue
    }
}

if (!$found) {
    echo "Could not find the password. Please check your MySQL root password.\n";
}
?>
