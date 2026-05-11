<?php
$translations = [
    'ku' => [
        'welcome' => 'بەخێربێیت',
        'logout' => 'دەرچوون',
        'shop_title' => 'فرۆشگای Kalle',
        'hero_h1' => 'نوێترین مۆدێلەکانی پێڵاو',
        'hero_p' => 'باشترین جۆر و کوالێتی لای ئێمە دەست دەکەوێت',
        'price' => 'نرخ',
        'color' => 'ڕەنگ',
        'size' => 'سایز',
        'buy_now' => 'ئێستا بکڕە',
        'feedback_title' => 'ڕای تۆ بۆ ئێمە گرنگە!',
        'feedback_p' => 'تکایە فیدباکی خۆت بنووسە لەسەر خزمەتگوزارییەکانمان',
        'send_feedback' => 'ناردنی فیدباک',
        'success_order' => 'داواکارییەکەت بە سەرکەوتوویی تۆمارکرا!',
        'lang_name' => 'کوردی',
        'email' => 'ئیمەیڵ',
        'comment' => 'ڕای تە',
        'rating' => 'هەڵسەنگاندن',
        'back_to_shop' => 'بگەڕێوە بۆ فرۆشگا',
        'stars_5' => 'زۆر باشە',
        'stars_4' => 'باشە',
        'stars_3' => 'مامناوەند',
        'stars_2' => 'خراپە',
        'stars_1' => 'زۆر خراپە',
        'login_title' => 'بەخێربێن بۆ Kalle',
        'login_subtitle' => 'تکایە زانیارییەکانت بنووسە بۆ چوونەژوورەوە',
        'password' => 'وشەی نهێنی',
        'login_btn' => 'چوونەژوورەوە',
        'no_account' => 'هەژمارت نییە؟',
        'register_now' => 'تۆمارکردن',
        'register_title' => 'دروستکردنی هەژمار',
        'register_subtitle' => 'بۆ کڕینی کاڵاکان، هەژمار دروست بکە',
        'user_name' => 'ناوی بەکارهێنەر',
        'have_account' => 'هەژمارت هەیە؟'
    ],
    'zh' => [
        'welcome' => '欢迎',
        'logout' => '登出',
        'shop_title' => 'Kalle 商店',
        'hero_h1' => '最新鞋款',
        'hero_p' => '我们为您提供最好的质量和款式',
        'price' => '价格',
        'color' => '颜色',
        'size' => '尺寸',
        'buy_now' => '现在购买',
        'feedback_title' => '您的意见对我们很重要！',
        'feedback_p' => '请留下您对我们服务的反馈',
        'send_feedback' => '发送反馈',
        'success_order' => '您的订单已成功提交！',
        'lang_name' => '中文',
        'email' => '电子邮件',
        'comment' => '评论',
        'rating' => '评分',
        'back_to_shop' => '返回商店',
        'stars_5' => '非常好',
        'stars_4' => '好',
        'stars_3' => '一般',
        'stars_2' => '差',
        'stars_1' => '非常差',
        'login_title' => '欢迎来到 Kalle',
        'login_subtitle' => '请输入您的信息以登录',
        'password' => '密码',
        'login_btn' => '登录',
        'no_account' => '还没有账号？',
        'register_now' => '现在注册',
        'register_title' => '创建账号',
        'register_subtitle' => '注册以购买产品',
        'user_name' => '用户名',
        'have_account' => '已有账号？'
    ]


];

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'ku';
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] == 'zh' ? 'zh' : 'ku';
}

$lang = $_SESSION['lang'];
$t = $translations[$lang];
?>
