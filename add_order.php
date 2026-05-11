<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_btn'])) {
    $product_id = intval($_POST['product_id']);
    $user_name  = $_SESSION['user_name'];
    $price      = floatval($_POST['price']);

    // INSERT بۆ orders
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (product_id, user_name, price) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isd", $product_id, $user_name, $price);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: user_shop.php?success=1");
        exit();
    } else {
        die("هەڵە لە داتابەیس: " . mysqli_error($conn));
    }
} else {
    header("Location: user_shop.php");
    exit();
}
?>