<?php
/**
 * Dynamic XML Sitemap Generator for Ra. Power 28
 */
if (PHP_SAPI !== 'cli') {
    header('Content-Type: application/xml; charset=UTF-8');
}
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">
  <url>
    <loc><?= SITE_URL ?>/</loc>
    <changefreq>hourly</changefreq>
    <priority>1.0</priority>
  </url>
<?php foreach ($CATEGORIES as $cat): ?>
  <url>
    <loc><?= SITE_URL ?>/?page=category&amp;slug=<?= htmlspecialchars($cat['slug']) ?></loc>
    <changefreq>hourly</changefreq>
    <priority>0.9</priority>
  </url>
<?php endforeach; ?>
<?php foreach (['about', 'contact', 'privacy', 'terms', 'disclaimer'] as $staticPage): ?>
  <url>
    <loc><?= SITE_URL ?>/?page=<?= $staticPage ?></loc>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
<?php endforeach; ?>
<?php
$allArticles = getArticles(500);
foreach ($allArticles as $art):
    $artUrl = SITE_URL . '/?page=article&amp;slug=' . htmlspecialchars(urlencode($art['slug']));
    $pubDate = date('c', strtotime($art['published_at'] ?? $art['date']));
    $titleText = (string)(getArticleTitle($art) ?? $art['title'] ?? '');
    if ($titleText === '' || empty($art['slug'])) continue;
    $title = htmlspecialchars($titleText, ENT_XML1, 'UTF-8');
?>
  <url>
    <loc><?= $artUrl ?></loc>
    <lastmod><?= $pubDate ?></lastmod>
    <news:news>
      <news:publication>
        <news:name><?= SITE_NAME ?></news:name>
        <news:language>kn</news:language>
      </news:publication>
      <news:publication_date><?= $pubDate ?></news:publication_date>
      <news:title><?= $title ?></news:title>
    </news:news>
    <priority>0.8</priority>
  </url>
<?php endforeach; ?>
</urlset>
