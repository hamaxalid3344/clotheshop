<?php
session_start();
include 'db.php';
include 'translations.php';


if (isset($_POST['send_feedback'])) {
    $email = trim($_POST['email']);
    $msg   = trim($_POST['msg']);
    $stars = intval($_POST['stars']);

    if ($stars < 1 || $stars > 5) $stars = 5;

    $stmt = mysqli_prepare($conn,
        "INSERT INTO feedback (user_email, comment, stars) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $email, $msg, $stars);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: user_shop.php?feedback=1");
        exit();
    } else {
        $error = "هەڵەیەک ڕوویدا: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'zh' ? 'ltr' : 'rtl'; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فیدباک | Kalle</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #fff;
            padding: 35px 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 460px;
        }
        h3 { color: #4e73df; margin-bottom: 20px; font-size: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; }
        input, textarea, select {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d1d3e2;
            border-radius: 10px;
            font-family: 'Tajawal';
            font-size: 14px;
            transition: 0.2s;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 0 3px rgba(78,115,223,0.15);
        }
        textarea { resize: vertical; min-height: 100px; }
        .btn-send {
            width: 100%;
            padding: 13px;
            background: #4e73df;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Tajawal';
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 6px;
        }
        .btn-send:hover { background: #224abe; }
        .back-link { display: block; text-align: center; margin-top: 18px; color: #4e73df; text-decoration: none; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h3>⭐ <?php echo $t['feedback_title']; ?></h3>


    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label><?php echo $t['email']; ?></label>

            <input type="email" name="email"
                   value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>"
                   placeholder="example@mail.com" required>
        </div>
        <div class="form-group">
            <label><?php echo $t['comment']; ?></label>

            <textarea name="msg" placeholder="لێرە ڕای خۆت بنووسە..." required></textarea>
        </div>
        <div class="form-group">
            <label><?php echo $t['rating']; ?></label>

            <select name="stars">
                <option value="5">⭐⭐⭐⭐⭐ <?php echo $t['stars_5']; ?></option>
                <option value="4">⭐⭐⭐⭐ <?php echo $t['stars_4']; ?></option>
                <option value="3">⭐⭐⭐ <?php echo $t['stars_3']; ?></option>
                <option value="2">⭐⭐ <?php echo $t['stars_2']; ?></option>
                <option value="1">⭐ <?php echo $t['stars_1']; ?></option>

            </select>
        </div>
        <button type="submit" name="send_feedback" class="btn-send"><?php echo $t['send_feedback']; ?></button>

    </form>
    <a href="user_shop.php" class="back-link">← <?php echo $t['back_to_shop']; ?></a>

</div>
</body>
</html>