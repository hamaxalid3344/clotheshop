<?php
session_start();
include 'db.php';

// پارێزراوی ئەدمین - تەنها ئەدمین دەتوانێت بیبینێت
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// دروستکردنی فۆڵدەری uploads
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// سڕینەوەی بەرهەم
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);

    $get  = mysqli_prepare($conn, "SELECT image_url FROM products WHERE id = ?");
    mysqli_stmt_bind_param($get, "i", $id);
    mysqli_stmt_execute($get);
    $res  = mysqli_stmt_get_result($get);
    $data = mysqli_fetch_assoc($res);

    if ($data && file_exists($data['image_url'])) {
        unlink($data['image_url']);
    }

    $del = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    mysqli_stmt_execute($del);

    header("Location: admin.php");
    exit();
}

// زیادکردنی بەرهەم
if (isset($_POST['add_product'])) {
    $name  = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $color = trim($_POST['color']);
    $size  = trim($_POST['size']);

    $img_name = $_FILES['img']['name'];
    $tmp_name = $_FILES['img']['tmp_name'];

    // پشکنینی جۆری فایل
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext     = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $error = "تەنها وێنە (jpg, png, gif) پەسەندە!";
    } else {
        $new_name = time() . "_" . basename($img_name);
        $path     = "uploads/" . $new_name;

        if (move_uploaded_file($tmp_name, $path)) {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO products (model_name, price, color, size, image_url) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sdsss", $name, $price, $color, $size, $path);
            mysqli_stmt_execute($stmt);
        }
    }

    header("Location: admin.php");
    exit();
}

// ئامارەکان
$revenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(price) as total FROM orders")
)['total'] ?? 0;

$orders_count = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM orders")
)['total'] ?? 0;

$products_count = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM products")
)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پانێڵی ئەدمین | Kalle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --danger:  #e74a3b;
            --warning: #f6c23e;
            --dark:    #2d3436;
            --light:   #f8f9fc;
            --border:  #e3e6f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--light);
            direction: rtl;
            color: var(--dark);
        }

        /* Topbar */
        .topbar {
            background: var(--dark);
            color: #fff;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h1 { font-size: 20px; display: flex; align-items: center; gap: 10px; }
        .topbar a {
            color: #ffeaa7;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }
        .topbar a:hover { color: #fff; }

        .wrapper { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px 25px;
            border-right: 4px solid var(--primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card:nth-child(2) { border-color: var(--success); }
        .stat-card:nth-child(3) { border-color: var(--warning); }
        .stat-card .label { font-size: 12px; color: #888; text-transform: uppercase; margin-bottom: 6px; }
        .stat-card .value { font-size: 26px; font-weight: 700; color: var(--dark); }
        .stat-card .icon { font-size: 30px; opacity: 0.2; }

        /* Add form */
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 30px;
        }
        .card h3 {
            font-size: 17px;
            margin-bottom: 20px;
            color: var(--primary);
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 12px; font-weight: 600; color: #555; }
        .form-group input {
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: 'Tajawal';
            font-size: 14px;
            transition: 0.2s;
            width: 100%;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(78,115,223,0.15);
        }
        .btn-add {
            padding: 10px 22px;
            background: var(--success);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Tajawal';
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-add:hover { background: #17a673; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--light); }
        thead th {
            padding: 12px 15px;
            font-size: 12px;
            font-weight: 700;
            color: #666;
            text-transform: uppercase;
            border-bottom: 2px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: 0.15s; }
        tbody tr:hover { background: #fafbff; }
        tbody td { padding: 12px 15px; font-size: 14px; vertical-align: middle; }
        tbody td img { border-radius: 8px; object-fit: cover; display: block; }
        .badge-color {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: #eef2ff;
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
        }
        .btn-del {
            background: #fdecea;
            color: var(--danger);
            border: 1px solid #f5c6c3;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-del:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

        .error-msg { background: #fdecea; color: var(--danger); padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }

        @media (max-width: 768px) {
            .stats { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <h1><i class="fas fa-store"></i> بەڕێوەبەرایەتی Kalle</h1>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> دەرچوون</a>
</div>

<div class="wrapper">

    <!-- ئامارەکان -->
    <div class="stats">
        <div class="stat-card">
            <div>
                <div class="label">کۆی داهات</div>
                <div class="value">$<?php echo number_format($revenue, 2); ?></div>
            </div>
            <div class="icon"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <div class="label">داواکارییەکان</div>
                <div class="value"><?php echo $orders_count; ?></div>
            </div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <div class="label">کاڵاکان</div>
                <div class="value"><?php echo $products_count; ?></div>
            </div>
            <div class="icon"><i class="fas fa-box"></i></div>
        </div>
    </div>

    <!-- زیادکردنی کاڵا -->
    <div class="card">
        <h3><i class="fas fa-plus-circle"></i> زیادکردنی کاڵا</h3>

        <?php if (isset($error)): ?>
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>ناوی مۆدێل</label>
                    <input type="text" name="name" placeholder="نموونە: Air Max" required>
                </div>
                <div class="form-group">
                    <label>نرخ ($)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label>ڕەنگ</label>
                    <input type="text" name="color" placeholder="نموونە: ئەسمەری">
                </div>
                <div class="form-group">
                    <label>سایز</label>
                    <input type="text" name="size" placeholder="نموونە: 38-44">
                </div>
                <div class="form-group">
                    <label>وێنە</label>
                    <input type="file" name="img" accept="image/*" required>
                </div>
                <button type="submit" name="add_product" class="btn-add">
                    <i class="fas fa-plus"></i> زیادکردن
                </button>
            </div>
        </form>
    </div>

    <!-- لیستی کاڵاکان -->
    <div class="card">
        <h3><i class="fas fa-list"></i> کاڵاکان</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>وێنە</th>
                        <th>ناوی مۆدێل</th>
                        <th>نرخ</th>
                        <th>ڕەنگ</th>
                        <th>سایز</th>
                        <th>کردار</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                    <td>
                        <img src="<?php echo htmlspecialchars($row['image_url']); ?>"
                             width="60" height="60" alt="product">
                    </td>
                    <td><?php echo htmlspecialchars($row['model_name']); ?></td>
                    <td><strong>$<?php echo number_format($row['price'], 2); ?></strong></td>
                    <td><span class="badge-color"><?php echo htmlspecialchars($row['color']); ?></span></td>
                    <td><span class="badge-color" style="background:#fff3cd; color:#856404;"><?php echo htmlspecialchars($row['size']); ?></span></td>
                    <td>
                        <a class="btn-del"
                           href="admin.php?del=<?php echo $row['id']; ?>"
                           onclick="return confirm('دڵنیایت لە سڕینەوەی ئەم کاڵایە؟')">
                            <i class="fas fa-trash-alt"></i> سڕینەوە
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>