<?php
session_start();
include 'db.php';
include 'translations.php';


// ئەگەر یوزەر داخل بووە
if (isset($_SESSION['user_name'])) {
    header("Location: user_shop.php");
    exit();
}
// ئەگەر ئەدمین داخل بووە
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit();
}

$message = "";

if (isset($_POST['submit_action'])) {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    // --- پشکنینی ئەدمین ---
    $admin_email = "admin@kalle.com";   // ئیمەیڵی ئەدمین گۆڕ
    $admin_pass  = "Admin@1234";        // پاسۆردی ئەدمین گۆڕ

    if ($email === $admin_email && $password === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    }

    // --- پشکنینی یوزەری ئاسایی ---
    $stmt = mysqli_prepare($conn, "SELECT id, user_name, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['user_name'];
            header("Location: user_shop.php");
            exit();
        }
    }

    $message = "ئیمەیڵ یان وشەی نهێنی هەڵەیە!";
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'zh' ? 'ltr' : 'rtl'; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>چوونەژوورەوە | Kalle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --main-blue: #4e73df;
            --dark-blue: #224abe;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.6s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .logo-icon { font-size: 55px; color: var(--main-blue); margin-bottom: 15px; }
        h2 { color: #333; font-weight: 700; margin-bottom: 6px; }
        .subtitle { color: #888; font-size: 14px; margin-bottom: 25px; }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .input-group {
            position: relative;
            margin-bottom: 18px;
        }
        .input-group i {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--main-blue);
        }
        .input-group input {
            width: 100%;
            padding: 13px 42px 13px 14px;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            font-family: 'Tajawal';
            font-size: 15px;
            transition: 0.3s;
        }
        .input-group input:focus {
            border-color: var(--main-blue);
            outline: none;
            box-shadow: 0 0 0 3px rgba(78,115,223,0.15);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--main-blue);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            font-family: 'Tajawal';
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        .btn-login:hover { background: var(--dark-blue); transform: scale(1.02); }
        .register-link {
            margin-top: 22px;
            font-size: 13px;
            color: #888;
        }
        .register-link a { color: var(--main-blue); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="logo-icon"><i class="fas fa-shopping-bag"></i></div>
    <h2><?php echo $t['login_title']; ?></h2>
    <p class="subtitle"><?php echo $t['login_subtitle']; ?></p>


    <?php if ($message): ?>
        <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="<?php echo $t['email']; ?>" required>

        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="<?php echo $t['password']; ?>" required>

        </div>
        <button type="submit" name="submit_action" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> <?php echo $t['login_btn']; ?>
        </button>

    </form>

    <div class="register-link">
        <?php echo $t['no_account']; ?> <a href="register.php"><?php echo $t['register_now']; ?></a>

    </div>
</div>
</body>
</html>