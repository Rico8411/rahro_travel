<?php
require_once "config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM articles WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$article = mysqli_fetch_assoc($result);

if (!$article) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $article ? htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') . ' | رهرو' : 'مقاله پیدا نشد | رهرو'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php"><span class="brand-mark">ر</span><span>رَهرو<small>مجله سفر و کشف</small></span></a>
        <nav class="main-nav"><a href="index.php">خانه</a><a class="active" href="index.php#stories">روایت‌ها</a><a href="index.php#about">درباره رهرو</a></nav>
        <a class="nav-cta" href="index.php">بازگشت به خانه <span>↗</span></a>
    </div>
</header>

<main class="article-page">
<?php if ($article) { ?>
    <a class="back-link" href="index.php">← بازگشت به همه روایت‌ها</a>
    <div class="article-topline"><span><?php echo htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8'); ?></span><span>مجله رهرو / ۲۰۲۶</span></div>
    <h1><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <p class="article-lead"><?php echo htmlspecialchars($article['short_text'], ENT_QUOTES, 'UTF-8'); ?></p>
    <div class="article-cover">
        <?php if (!empty($article['photo'])) { ?>
            <img src="<?php echo htmlspecialchars($article['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>">
        <?php } else { ?>
            <span>✳</span>
        <?php } ?>
    </div>
    <div class="article-body">
        <?php
        $contentPath = __DIR__ . "/" . $article['content_file'];
        if (is_file($contentPath)) {
            echo file_get_contents($contentPath);
        } else {
            echo "<p>محتوای این روایت در دسترس نیست.</p>";
        }
        ?>
    </div>
<?php } else { ?>
    <div class="not-found"><span>404</span><h1>این روایت پیدا نشد.</h1><p>احتمالاً مسیر را اشتباه آمده‌ای.</p><a class="primary-btn" href="index.php">بازگشت به خانه</a></div>
<?php } ?>
</main>

<footer class="site-footer">
    <a class="brand footer-brand" href="index.php"><span class="brand-mark">ر</span><span>رَهرو<small>مجله سفر و کشف</small></span></a>
    <p>برای دیدن جهان، کافی‌ست از در بیرون بروی.</p>
    <span>© 2026 RAHRO JOURNAL</span>
</footer>
</body>
</html>
