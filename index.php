<?php
require_once "config.php";

$query = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC");
if (!$query) {
    die("خطا در دریافت مقاله‌ها: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رَهرو | مجله سفر و کشف</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="index.php"><span class="brand-mark">ر</span><span>رَهرو<small>مجله سفر و کشف</small></span></a>
        <nav class="main-nav">
            <a class="active" href="index.php">خانه</a>
            <a href="#stories">مقصدها</a>
            <a href="#about">درباره رهرو</a>
        </nav>
        <a class="nav-cta" href="#stories">شروع ماجراجویی <span>↗</span></a>
    </div>
</header>

<main>
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow"><i></i> سفر، فراتر از مقصد است</span>
            <h1>دنیا را از<br><em>زاویه‌ای تازه</em><br>ببین.</h1>
            <p>راهنمایی برای آدم‌هایی که مسیرهای تازه را انتخاب می‌کنند؛ از کوچه‌های قدیمی تا طبیعتی که نفس را بند می‌آورد.</p>
            <a class="primary-btn" href="#stories">کشف داستان‌ها <span>←</span></a>
            <div class="hero-note"><span class="note-line"></span><span>هر سفر، یک روایت تازه</span></div>
        </div>
        <div class="hero-art">
            <div class="hero-image">
                <div class="sun"></div>
                <div class="mountain mountain-back"></div>
                <div class="mountain mountain-front"></div>
                <div class="hero-label"><b>01 / 04</b><span>راهی برای دیدن دوباره</span></div>
            </div>
            <div class="vertical-word">TRAVEL JOURNAL — 2026</div>
            <div class="floating-stamp">GO<br><span>YOUR<br>WAY</span></div>
        </div>
    </section>

    <section class="intro-strip" id="about">
        <span>برای کنجکاوها</span>
        <p>مقصدهای کمتر دیده‌شده، تجربه‌های واقعی و راهنماهایی برای سفر هوشمندانه‌تر.</p>
        <span class="intro-index">EST. 2026</span>
    </section>

    <section class="stories section-wrap" id="stories">
        <div class="section-heading">
            <div><span class="eyebrow">مجله رهرو / شماره امروز</span><h2>از اینجا <em>شروع کن</em></h2></div>
            <p>چند روایت برای انتخاب مقصد بعدی‌ات.</p>
        </div>

        <div class="story-grid">
        <?php
        $count = 0;
        while ($res = mysqli_fetch_assoc($query)) {
            $count++;
            $id = (int)$res['id'];
            $category = htmlspecialchars($res['category'], ENT_QUOTES, 'UTF-8');
            $title = htmlspecialchars($res['title'], ENT_QUOTES, 'UTF-8');
            $short = htmlspecialchars($res['short_text'], ENT_QUOTES, 'UTF-8');
            $image = htmlspecialchars($res['photo'], ENT_QUOTES, 'UTF-8');
            $number = str_pad((string)$count, 2, "0", STR_PAD_LEFT);
            echo "<article class='story-card'>";
            echo "<a class='story-image image-" . (($count - 1) % 3 + 1) . "' href='article.php?id=$id'>";
            if ($image !== "") {
                echo "<img src='$image' alt='$title'>";
            } else {
                echo "<span class='image-symbol'>✳</span>";
            }
            echo "<span class='image-number'>$number</span></a>";
            echo "<div class='story-meta'><span>$category</span><span>روایت شماره $number</span></div>";
            echo "<h3><a href='article.php?id=$id'>$title</a></h3>";
            echo "<p>$short</p>";
            echo "<a class='read-link' href='article.php?id=$id'>ادامه روایت <span>←</span></a>";
            echo "</article>";
        }
        if ($count === 0) {
            echo "<p class='empty-state'>هنوز روایتی ثبت نشده است.</p>";
        }
        ?>
        </div>
    </section>
</main>

<footer class="site-footer">
    <a class="brand footer-brand" href="index.php"><span class="brand-mark">ر</span><span>رَهرو<small>مجله سفر و کشف</small></span></a>
    <p>برای دیدن جهان، کافی‌ست از در بیرون بروی.</p>
    <span>© 2026 RAHRO JOURNAL</span>
</footer>
</body>
</html>
