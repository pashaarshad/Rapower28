<?php global $CATEGORIES, $CURRENT_LANG; ?>

<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="logo-text">
                    <h2><?= getSiteName() ?></h2>
                </div>
                <div class="tagline"><?= SITE_TAGLINE ?> — <?= getSiteTagline() ?></div>
                <p><?= $CURRENT_LANG === 'kn' ? 'ಕರ್ನಾಟಕದ ನಂಬಿಕಸ್ಥ ಸುದ್ದಿ ಮೂಲ. ರಾಜಕೀಯ, ಕ್ರೀಡೆ, ಅಪರಾಧ, ಆರೋಗ್ಯ ಮತ್ತು ಹೆಚ್ಚಿನ ಸುದ್ದಿಗಳನ್ನು ಪಡೆಯಿರಿ.' : ($CURRENT_LANG === 'hi' ? 'कर्नाटक का विश्वसनीय समाचार स्रोत। राजनीति, खेल, अपराध, स्वास्थ्य और अधिक समाचार प्राप्त करें।' : 'Karnataka\'s trusted news source. Get the latest news on politics, sports, crime, health, and more in Kannada, English, and Hindi.') ?></p>
                <div class="social-links" style="margin-top:1rem;">
                    <a href="https://www.facebook.com/rapower28" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook">📘</a>
                    <a href="https://twitter.com/rapower28" target="_blank" rel="noopener noreferrer" title="X (Twitter)" aria-label="Twitter">🐦</a>
                    <a href="https://www.instagram.com/rapower28" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram">📷</a>
                    <a href="https://www.youtube.com/@rapower28" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube">▶️</a>
                    <a href="https://whatsapp.com/channel/rapower28" target="_blank" rel="noopener noreferrer" title="WhatsApp" aria-label="WhatsApp">💬</a>
                </div>
            </div>
            <div class="footer-col">
                <h3><?= __('categories') ?></h3>
                <ul>
                    <?php foreach (array_slice($CATEGORIES, 0, 5) as $cat): ?>
                    <li><a href="<?= getCategoryUrl($cat) ?>"><?= $cat['icon'] ?> <?= getCatName($cat) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h3>&nbsp;</h3>
                <ul>
                    <?php foreach (array_slice($CATEGORIES, 5) as $cat): ?>
                    <li><a href="<?= getCategoryUrl($cat) ?>"><?= $cat['icon'] ?> <?= getCatName($cat) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h3><?= __('about') ?> &amp; Policies</h3>
                <ul>
                    <li><a href="?page=about" title="About Us"><?= __('about') ?> (About)</a></li>
                    <li><a href="?page=contact" title="Contact Us"><?= __('contact') ?> (Contact)</a></li>
                    <li><a href="?page=privacy" title="Privacy Policy"><?= __('privacy') ?> (Privacy Policy)</a></li>
                    <li><a href="?page=terms" title="Terms of Service"><?= __('terms') ?> (Terms)</a></li>
                    <li><a href="?page=disclaimer" title="Disclaimer"><?= __('disclaimer') ?> (Disclaimer)</a></li>
                    <li><a href="mailto:<?= SITE_EMAIL ?>" title="Email Us">📧 <?= SITE_EMAIL ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> <?= getSiteName() ?> — <?= SITE_TAGLINE ?> — <?= __('copyright') ?></p>
            <p style="margin-top: 5px; font-size: 0.9em;">Designed &amp; Developed by <a href="https://arshadpasha.netlify.app/" target="_blank" rel="noopener noreferrer" style="color: var(--color-accent); text-decoration: none; font-weight: bold;">Arshad Pasha</a></p>
        </div>
    </div>
</footer>

<!-- GDPR / Cookie Consent Banner -->
<div id="cookieConsentBanner" class="cookie-consent-banner" role="dialog" aria-live="polite" aria-label="Cookie Consent" hidden>
    <div class="cookie-consent-inner">
        <div class="cookie-consent-text">
            <strong>🍪 ಕುಕೀಗಳು ಮತ್ತು ಗೌಪ್ಯತೆ (GDPR / Cookie Notice):</strong>
            ನಿಮಗೆ ಉತ್ತಮ ಓದುವ ಅನುಭವವನ್ನು ನೀಡಲು ಹಾಗೂ Google AdSense ಜಾಹೀರಾತುಗಳನ್ನು ಪ್ರದರ್ಶಿಸಲು ನಾವು ಕುಕೀಗಳನ್ನು ಬಳಸುತ್ತೇವೆ. ಹೆಚ್ಚಿನ ಮಾಹಿತಿಗಾಗಿ ನಮ್ಮ <a href="?page=privacy#cookies"><?= __('privacy') ?></a> ಓದಿರಿ.
        </div>
        <div class="cookie-consent-actions">
            <button type="button" id="cookieEssentialBtn" class="cookie-btn cookie-btn-secondary">ಅಗತ್ಯವಿರುವವು ಮಾತ್ರ</button>
            <button type="button" id="cookieAcceptBtn" class="cookie-btn cookie-btn-primary">ಎಲ್ಲವನ್ನೂ ಸ್ವೀಕರಿಸಿ</button>
        </div>
    </div>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
