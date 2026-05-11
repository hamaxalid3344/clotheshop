<?php
$conn = mysqli_connect("localhost", "root", "", "kalle_shop", 3307);


if (!$conn) {
    die("پەیوەندی داتابەیس سەرکەوتوو نەبوو: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>