<?php
global $CATEGORIES, $CURRENT_LANG;
$articles = getArticles(20);
// Display the 3 most recently published articles in the hero section as a queue
$featured = array_slice($articles, 0, 3);
$pageTitle = __('home');
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <?php if (!empty($featured)): ?>
            <!-- Main Hero -->
            <a href="<?= getArticleUrl($featured[0]) ?>" class="hero-main animate-fadeInUp">
                <img src="<?= getImagePath($featured[0]['image']) ?>" alt="<?= htmlspecialchars(getArticleTitle($featured[0])) ?>" width="800" height="500" loading="eager" fetchpriority="high" decoding="async">
                <div class="hero-overlay">
                    <?php
                    $heroCat = array_values(array_filter($CATEGORIES, fn($c) => $c['slug'] === $featured[0]['category']));
                    if (!empty($heroCat)):
                    ?>
                    <span class="cat-badge" style="background:<?= $heroCat[0]['color'] ?>"><?= getCatName($heroCat[0]) ?></span>
                    <?php endif; ?>
                    <h2><?= htmlspecialchars(getArticleTitle($featured[0])) ?></h2>
                    <div class="hero-meta">
                        <span>👤 <?= $featured[0]['author'] ?></span>
                        <span>📅 <?= formatDate($featured[0]['date']) ?></span>
                        <span>👁 <?= number_format($featured[0]['views']) ?></span>
                    </div>
                </div>
            </a>
            <!-- Hero Sidebar -->
            <div class="hero-sidebar">
                <?php foreach (array_slice($featured, 1, 2) as $i => $art): ?>
                <a href="<?= getArticleUrl($art) ?>" class="hero-sub animate-fadeInUp delay-<?= $i+1 ?>">
                    <img src="<?= getImagePath($art['image']) ?>" alt="<?= htmlspecialchars(getArticleTitle($art)) ?>" width="480" height="300" loading="eager" decoding="async">
                    <div class="hero-overlay">
                        <?php
                        $subCat = array_values(array_filter($CATEGORIES, fn($c) => $c['slug'] === $art['category']));
                        if (!empty($subCat)):
                        ?>
                        <span class="cat-badge" style="background:<?= $subCat[0]['color'] ?>"><?= getCatName($subCat[0]) ?></span>
                        <?php endif; ?>
                        <h2><?= htmlspecialchars(getArticleTitle($art)) ?></h2>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Category Sections + Sidebar -->
<div class="container">
    <div class="content-with-sidebar">
        <main>
            <?php
            $showCats = ['politics','sports','district','health-environment','country','crime','state','literature'];
            foreach ($showCats as $catSlug):
                $cat = array_values(array_filter($CATEGORIES, fn($c) => $c['slug'] === $catSlug));
                if (empty($cat)) continue;
                $cat = $cat[0];
                $catArticles = getArticlesByCategory($articles, $catSlug, 4);
                if (empty($catArticles)) continue;
            ?>
            <section class="category-section reveal">
                <div class="section-header" style="border-bottom-color:<?= $cat['color'] ?>">
                    <h2><span style="color:<?= $cat['color'] ?>"><?= $cat['icon'] ?></span> <?= getCatName($cat) ?></h2>
                    <a href="<?= getCategoryUrl($cat) ?>" class="see-all"><?= __('see_all') ?> →</a>
                </div>
                <div class="news-grid">
                    <?php foreach ($catArticles as $j => $art): ?>
                    <a href="<?= getArticleUrl($art) ?>" class="news-card hover-lift animate-fadeInUp delay-<?= $j+1 ?>">
                        <div class="news-card-image">
                            <img src="<?= getImagePath($art['image']) ?>" alt="<?= htmlspecialchars(getArticleTitle($art)) ?>" width="400" height="250" loading="lazy" decoding="async">
                        </div>
                        <div class="news-card-body">
                            <span class="cat-badge" style="background:<?= $cat['color'] ?>"><?= getCatName($cat) ?></span>
                            <h3><?= htmlspecialchars(getArticleTitle($art)) ?></h3>
                            <div class="card-meta">
                                <span>📅 <?= formatDate($art['date']) ?></span>
                                <span>👁 <?= number_format($art['views']) ?></span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endforeach; ?>
        </main>
        <aside>
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>
    </div>
</div>
