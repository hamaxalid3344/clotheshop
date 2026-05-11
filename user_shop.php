<?php
session_start();
include 'db.php';
include 'translations.php';


if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'zh' ? 'ltr' : 'rtl'; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['shop_title']; ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #667eea;
            --dark: #2d3436;
            --light: #f8f9fc;
            --glass: rgba(255, 255, 255, 0.9);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f0f2f5;
            color: var(--dark);
        }

        /* Navbar */
        .navbar {
            background: #fff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo { font-size: 24px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .nav-links span { font-weight: 500; color: #555; }
        .btn-logout {
            color: #e74a3b;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.2s;
        }
        .btn-logout:hover { background: #fff5f5; }

        /* Header */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
            padding: 60px 5% 40px;
            text-align: center;
            border-radius: 0 0 50px 50px;
            margin-bottom: 40px;
        }
        .hero h1 { font-size: 32px; margin-bottom: 10px; }
        .hero p { opacity: 0.9; font-size: 16px; }

        /* Products Grid */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .product-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.3s;
            position: relative;
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .product-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-info { padding: 20px; }
        .product-name { font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--dark); }
        .product-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .price { font-size: 20px; font-weight: 700; color: var(--primary); }
        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: #eef2ff;
            color: var(--primary);
        }
        .size-badge { background: #fff3cd; color: #856404; }

        .btn-buy {
            display: block;
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-buy:hover { background: var(--secondary); box-shadow: 0 5px 15px rgba(78,115,223,0.3); }

        .feedback-cta {
            background: #fff;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            margin-bottom: 60px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        }
        .feedback-cta h3 { margin-bottom: 15px; }
        .btn-feedback {
            display: inline-block;
            padding: 12px 30px;
            background: #1cc88a;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 26px; }
            .grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .grid { grid-template-columns: 1fr; }
        }

        .lang-switcher {
            display: flex;
            gap: 10px;
            margin-right: 15px;
            background: #f1f3f9;
            padding: 5px;
            border-radius: 8px;
            direction: ltr;
        }
        .lang-switcher a {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            color: #666;
            transition: 0.2s;
        }
        .lang-switcher a.active {
            background: var(--primary);
            color: #fff;
        }
        .lang-switcher a:hover:not(.active) {
            background: #e2e6ea;
        }
    </style>

</head>
<body>

    <nav class="navbar">
        <div class="logo"><i class="fas fa-shopping-bag"></i> Kalle Shop</div>
        <div class="nav-links">
            <div class="lang-switcher">
                <a href="?lang=ku" class="<?php echo $lang == 'ku' ? 'active' : ''; ?>">KU</a>
                <a href="?lang=zh" class="<?php echo $lang == 'zh' ? 'active' : ''; ?>">ZH</a>
            </div>
            <span><?php echo $t['welcome']; ?>، <?php echo htmlspecialchars($user_name); ?></span>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> <?php echo $t['logout']; ?></a>
        </div>

    </nav>

    <div class="hero">
        <h1><?php echo $t['hero_h1']; ?></h1>
        <p><?php echo $t['hero_p']; ?></p>
    </div>


    <div class="container">
        <div class="grid">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
            while ($r = mysqli_fetch_assoc($res)):
            ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($r['image_url']); ?>" alt="product" class="product-img">
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($r['model_name']); ?></h3>
                    <div class="product-meta">
                        <span class="price">$<?php echo number_format($r['price'], 2); ?></span>
                        <div style="display: flex; gap: 5px;">
                            <span class="badge"><?php echo htmlspecialchars($r['color']); ?></span>
                            <?php if ($r['size']): ?>
                                <span class="badge size-badge">سایز: <?php echo htmlspecialchars($r['size']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <form action="add_order.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $r['id']; ?>">
                        <input type="hidden" name="model_name" value="<?php echo $r['model_name']; ?>">
                        <input type="hidden" name="price" value="<?php echo $r['price']; ?>">
                        <button type="submit" name="add_btn" class="btn-buy">
                            <i class="fas fa-shopping-cart"></i> <?php echo $t['buy_now']; ?>
                        </button>

                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="feedback-cta">
            <h3><?php echo $t['feedback_title']; ?></h3>
            <p><?php echo $t['feedback_p']; ?></p>
            <a href="feedback.php" class="btn-feedback"><i class="fas fa-star"></i> <?php echo $t['send_feedback']; ?></a>
        </div>

    </div>

</body>
</html>