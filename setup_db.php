<?php
$host = "localhost";
$user = "root";
$pass = "";

// Connect to MySQL
$conn = mysqli_connect($host, $user, $pass, null, 3307);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Read SQL file
$sql = file_get_contents('database.sql');

// Split SQL into individual queries
$queries = explode(';', $sql);

foreach ($queries as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            echo "Successfully executed: " . substr($query, 0, 50) . "...\n";
        } else {
            echo "Error executing query: " . mysqli_error($conn) . "\n";
        }
    }
}

// Now insert some sample Chinese data if products table is empty
mysqli_select_db($conn, "kalle_shop");
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
$row = mysqli_fetch_assoc($check);

if ($row['count'] == 0) {
    $insert_sql = "INSERT INTO products (model_name, price, color, size, image_url) VALUES 
    ('耐克 运动鞋 (Chinese Nike)', 85.00, '黑色 (Black)', '42 (CN Size)', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff'),
    ('阿迪达斯 跑鞋 (Chinese Adidas)', 120.00, '白色 (White)', '40 (CN Size)', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30')";
    
    if (mysqli_query($conn, $insert_sql)) {
        echo "Sample Chinese data inserted.\n";
    } else {
        echo "Error inserting sample data: " . mysqli_error($conn) . "\n";
    }
}

mysqli_close($conn);
?>
