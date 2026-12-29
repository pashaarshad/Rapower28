<?php 
global $CURRENT_LANG, $CATEGORIES, $pageTitle, $page; 

$currentPage = $page ?? ($_GET['page'] ?? 'home');
$ogTitle = getSiteName() . ' - ' . getSiteTagline();
$ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) — ಕರ್ನಾಟಕದ ತಾಜಾ ಕನ್ನಡ ಸುದ್ದಿಗಳು, ರಾಜಕೀಯ, ಕ್ರೀಡೆ, ಜಿಲ್ಲಾ ವಾರ್ತೆ, ಅಪರಾಧ, ಆರೋಗ್ಯ ಮತ್ತು ಜ್ಯೋತಿಷ್ಯ ಸುದ್ದಿಗಳನ್ನು ತಕ್ಷಣವೇ ಓದಿರಿ.";
$ogImage = SITE_URL . "/assets/images/logo.png";
$ogUrl = SITE_URL . "/";
$ogType = "website";
$robotsMeta = "index, follow, max-image-preview:large";
$articleJsonLd = null;

if ($currentPage === 'article' && !empty($_GET['slug'])) {
    $slug = $_GET['slug'];
    $article = getArticleBySlug($slug);
    if ($article) {
        $pageTitle = getArticleTitle($article);
        $ogTitle = $pageTitle;
        $rawDesc = truncateText(getArticleBody($article), 155);
        if (mb_strlen($rawDesc, 'UTF-8') < 90) {
            $rawDesc = trim($rawDesc . " — ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಕರ್ನಾಟಕದ ತಾಜಾ ಕನ್ನಡ ಸುದ್ದಿ.");
        }
        $ogDesc = $rawDesc;
        $ogImage = SITE_URL . '/' . getImagePath($article['image']);
        $ogUrl = SITE_URL . '/?page=article&slug=' . urlencode($article['slug']);
        $ogType = "article";
        $articleJsonLd = [
            "@context" => "https://schema.org",
            "@type" => "NewsArticle",
            "headline" => $pageTitle,
            "description" => $ogDesc,
            "image" => [$ogImage],
            "datePublished" => date('c', strtotime($article['published_at'] ?? $article['date'])),
            "dateModified" => date('c', strtotime($article['published_at'] ?? $article['date'])),
            "author" => [
                "@type" => "Person",
                "name" => $article['author'] ?? SITE_NAME
            ],
            "publisher" => [
                "@type" => "NewsMediaOrganization",
                "name" => SITE_NAME,
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => SITE_URL . "/assets/images/logo.png"
                ]
            ],
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => $ogUrl
            ]
        ];
    }
} elseif ($currentPage === 'category') {
    $slug = $_GET['slug'] ?? '';
    $matchedCat = array_values(array_filter($CATEGORIES, fn($c) => $c['slug'] === $slug));
    if (!empty($matchedCat)) {
        $catName = getCatName($matchedCat[0]);
        $pageTitle = $catName;
        $ogTitle = $catName . ' | ' . getSiteName();
        $ogDesc = $catName . " — ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ನಲ್ಲಿ ಕರ್ನಾಟಕದ ಇತ್ತೀಚಿನ " . $catName . " ಸುದ್ದಿಗಳು, ವಿಶೇಷ ವರದಿಗಳು ಮತ್ತು ತಾಜಾ ಅಪ್‌ಡೇಟ್‌ಗಳನ್ನು ತಕ್ಷಣವೇ ಓದಿರಿ.";
        $ogUrl = SITE_URL . '/?page=category&slug=' . urlencode($slug);
    }
} elseif ($currentPage === 'about') {
    $pageTitle = __('about');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಬಗ್ಗೆ — ಕರ್ನಾಟಕದ ನಂಬಿಕಸ್ಥ ಕನ್ನಡ ಡಿಜಿಟಲ್ ಸುದ್ದಿ ವೇದಿಕೆ. ನಮ್ಮ ಧ್ಯೇಯ, ಸಂಪಾದಕೀಯ ತಂಡ ಮತ್ತು ಪತ್ರಿಕೋದ್ಯಮ ಮೌಲ್ಯಗಳ ಬಗ್ಗೆ ತಿಳಿಯಿರಿ.";
    $ogUrl = SITE_URL . '/?page=about';
} elseif ($currentPage === 'contact') {
    $pageTitle = __('contact');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಸಂಪರ್ಕಿಸಿ — ಸುದ್ದಿ ಸಲಹೆಗಳು, ಪ್ರತಿಕ್ರಿಯೆ, ಜಾಹೀರಾತು ವಿಚಾರಣೆ ಮತ್ತು ಇತರ ಮಾಹಿತಿಗಾಗಿ ನಮ್ಮ ಸಂಪಾದಕೀಯ ತಂಡವನ್ನು ಇಲ್ಲಿ ಸಂಪರ್ಕಿಸಿ.";
    $ogUrl = SITE_URL . '/?page=contact';
} elseif ($currentPage === 'privacy') {
    $pageTitle = __('privacy');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಗೌಪ್ಯತಾ ನೀತಿ — ನಮ್ಮ ಓದುಗರ ಮಾಹಿತಿ ರಕ್ಷಣೆ, ಕುಕೀಗಳ ಬಳಕೆ, Google AdSense ಮತ್ತು GDPR ನಿಯಮಗಳ ಸಂಪೂರ್ಣ ವಿವರಗಳನ್ನು ಇಲ್ಲಿ ಓದಿರಿ.";
    $ogUrl = SITE_URL . '/?page=privacy';
} elseif ($currentPage === 'terms') {
    $pageTitle = __('terms');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ನಿಯಮಗಳು ಮತ್ತು ಷರತ್ತುಗಳು — ವೆಬ್‌ಸೈಟ್ ಬಳಕೆಯ ನಿಯಮಗಳು, ಹಕ್ಕುಸ್ವಾಮ್ಯ ಮತ್ತು ಹೊಣೆಗಾರಿಕೆಯ ಸಂಪೂರ್ಣ ಮಾಹಿತಿಯನ್ನು ಇಲ್ಲಿ ಓದಿರಿ.";
    $ogUrl = SITE_URL . '/?page=terms';
} elseif ($currentPage === 'disclaimer') {
    $pageTitle = __('disclaimer');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಹಕ್ಕು ನಿರಾಕರಣೆ — ಸುದ್ದಿಗಳ ನಿಖರತೆ, ಆರೋಗ್ಯ ಮತ್ತು ಜ್ಯೋತಿಷ್ಯ ಮಾಹಿತಿ, ಬಾಹ್ಯ ಲಿಂಕ್‌ಗಳು ಹಾಗೂ ಜಾಹೀರಾತುಗಳ ವಿವರವನ್ನು ಓದಿರಿ.";
    $ogUrl = SITE_URL . '/?page=disclaimer';
} elseif ($currentPage === 'search') {
    $q = trim($_GET['q'] ?? '');
    $pageTitle = __('search') . ($q ? ': ' . $q : '');
    $ogTitle = $pageTitle . ' | ' . getSiteName();
    $ogDesc = "ರಾ.ಪವರ್ 28 (ನಿಂಪು★ವಾರ್ತೆ) ಸುದ್ದಿ ಹುಡುಕಾಟ — ಕರ್ನಾಟಕ, ರಾಜಕೀಯ, ಕ್ರೀಡೆ, ಜಿಲ್ಲಾ ವಾರ್ತೆ ಮತ್ತು ಇತ್ತೀಚಿನ ಕನ್ನಡ ಸುದ್ದಿಗಳನ್ನು ಇಲ್ಲಿ ಹುಡುಕಿ ಓದಿರಿ.";
    $ogUrl = SITE_URL . '/?page=search';
    $robotsMeta = "noindex, follow";
}
?>
<!DOCTYPE html>
<html lang="kn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?><?= getSiteName() ?> - <?= getSiteTagline() ?></title>
    <meta name="description" content="<?= htmlspecialchars($ogDesc) ?>">
    <meta name="keywords" content="Kannada news today, ಕನ್ನಡ ನ್ಯೂಸ್, Karnataka latest news, ಕರ್ನಾಟಕ ಸುದ್ದಿ, breaking news Karnataka, Ra Power 28, ರಾ ಪವರ್ 28, India news Kannada, district news Karnataka, Karnataka politics, sports news, crime news, health news">
    <meta name="robots" content="<?= $robotsMeta ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars(getSiteName()) ?>">
    <meta property="og:locale" content="kn_IN">
    <meta property="og:title" content="<?= htmlspecialchars($ogTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($ogDesc) ?>">
    <meta property="og:type" content="<?= $ogType ?>">
    <meta property="og:url" content="<?= htmlspecialchars($ogUrl) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($ogTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($ogDesc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

    <link rel="canonical" href="<?= htmlspecialchars($ogUrl) ?>">
    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Kannada:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "NewsMediaOrganization",
        "name": "<?= SITE_NAME ?>",
        "alternateName": "<?= SITE_NAME_KN ?>",
        "url": "<?= SITE_URL ?>",
        "logo": "<?= SITE_URL ?>/assets/images/logo.png",
        "description": "Karnataka's trusted news source in Kannada, English, and Hindi",
        "contactPoint": {
            "@type": "ContactPoint",
            "email": "<?= SITE_EMAIL ?>",
            "contactType": "editorial"
        },
        "sameAs": [
            "https://www.facebook.com/rapower28",
            "https://twitter.com/rapower28",
            "https://www.instagram.com/rapower28",
            "https://www.youtube.com/@rapower28"
        ]
    }
    </script>
    <?php if ($currentPage === 'home'): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?= SITE_NAME ?>",
        "alternateName": "<?= SITE_NAME_KN ?>",
        "url": "<?= SITE_URL ?>/",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?= SITE_URL ?>/?page=search&q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    <?php endif; ?>
    <?php if ($articleJsonLd): ?>
    <script type="application/ld+json">
    <?= json_encode($articleJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>
    <?php endif; ?>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <span class="date-display">📅 <?= date('l, F j, Y') ?></span>
            <div class="social-links">
                <a href="https://www.facebook.com/rapower28" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook">📘</a>
                <a href="https://twitter.com/rapower28" target="_blank" rel="noopener noreferrer" title="X (Twitter)" aria-label="Twitter">🐦</a>
                <a href="https://www.instagram.com/rapower28" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram">📷</a>
                <a href="https://www.youtube.com/@rapower28" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube">▶️</a>
                <a href="https://whatsapp.com/channel/rapower28" target="_blank" rel="noopener noreferrer" title="WhatsApp" aria-label="WhatsApp">💬</a>
            </div>
        </div>
        <div class="top-bar-right">
            <a href="?page=about" style="color:inherit;text-decoration:none;font-size:0.8rem;margin-right:0.75rem;"><?= __('about') ?></a>
            <a href="?page=contact" style="color:inherit;text-decoration:none;font-size:0.8rem;margin-right:0.75rem;"><?= __('contact') ?></a>
            <a href="?page=privacy" style="color:inherit;text-decoration:none;font-size:0.8rem;"><?= __('privacy') ?></a>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header" id="mainHeader">
    <div class="container">
        <div class="header-inner">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="<?= SITE_NAME ?> Logo" width="55" height="55" decoding="async">
                <div class="logo-text">
                    <h1><?= getSiteName() ?></h1>
                    <span class="tagline"><?= getSiteTagline() ?></span>
                </div>
            </a>
            <div class="header-actions">
                <form class="search-bar" action="index.php" method="GET">
                    <input type="hidden" name="page" value="search">
                    <input type="text" name="q" placeholder="<?= __('search_placeholder') ?>" id="searchInput">
                    <button type="submit" aria-label="<?= __('search') ?>">🔍</button>
                </form>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
            </div>
        </div>
    </div>
</header>

<?php include __DIR__ . '/nav.php'; ?>
<?php include __DIR__ . '/breaking-ticker.php'; ?>
