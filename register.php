<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_name'])) {
    header("Location: user_shop.php");
    exit();
}

$message = "";

if (isset($_POST['register'])) {
    $user  = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // پشکنین بۆ ئەوەی ئیمەیڵ دووبارە نەبێت
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $message = "ئەم ئیمەیڵە پێشتر تۆمار کراوە!";
    } else {
        // ناوی ستوون: user_name (وەک داتابەیس)
        $stmt = mysqli_prepare($conn, "INSERT INTO users (user_name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $user, $email, $pass);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['user_id']   = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $user;
            header("Location: user_shop.php");
            exit();
        } else {
            $message = "هەڵەیەک ڕوویدا لە کاتی تۆمارکردن.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تۆمارکردن | Kalle</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4e73df; --secondary: #224abe; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.175);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 { color: var(--primary); font-weight: 700; margin-bottom: 6px; }
        .subtitle { color: #858796; margin-bottom: 25px; font-size: 14px; }
        .alert { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .form-group { margin-bottom: 18px; text-align: right; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; color: var(--primary); }
        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d3e2;
            border-radius: 10px;
            font-family: 'Tajawal';
            font-size: 15px;
            transition: 0.3s;
        }
        input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(78,115,223,0.2); }
        .btn-register {
            background: linear-gradient(180deg, var(--primary) 10%, var(--secondary) 100%);
            color: #fff;
            border: none;
            padding: 13px;
            width: 100%;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
            font-family: 'Tajawal';
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }
        .btn-register:hover { opacity: 0.9; transform: translateY(-1px); }
        .footer-link { margin-top: 22px; font-size: 13px; color: #888; }
        .footer-link a { color: var(--primary); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="register-container">
    <h2>بەخێربێن</h2>
    <p class="subtitle">هەژمارێکی نوێ دروست بکە بۆ کڕین</p>

    <?php if ($message): ?>
        <div class="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>ناوی تەواو</label>
            <input type="text" name="username" placeholder="نموونە: Ahmed Ali" required>
        </div>
        <div class="form-group">
            <label>ئیمەیڵ</label>
            <input type="email" name="email" placeholder="example@mail.com" required>
        </div>
        <div class="form-group">
            <label>وشەی نهێنی</label>
            <input type="password" name="password" placeholder="لانیکەم ٦ پیت" minlength="6" required>
        </div>
        <button type="submit" name="register" class="btn-register">دروستکردنی هەژمار</button>
    </form>

    <div class="footer-link">
        پێشتر هەژمارت هەیە؟ <a href="login.php">چوونەژوورەوە</a>
    </div>
</div>
</body>
</html>