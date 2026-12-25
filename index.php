<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.tpl_mcsjc
 * @copyright   (C) 2026 BAGOVI TECHNOLOGIES
 */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

$app       = Factory::getApplication();
$wa        = $this->getWebAssetManager();
$base      = Uri::root(true);
$template  = $this->template;
$direction = $this->direction ?? 'ltr';
$sitename  = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

$wa->registerAndUseStyle('tpl_mcsjc.styles', 'templates/' . $template . '/css/template.css');
$wa->registerAndUseScript('tpl_mcsjc.script', 'templates/' . $template . '/js/template.js', [], ['defer' => true]);

$showHomeSections = (bool) $this->params->get('show_home_sections', 1);
$footerText = htmlspecialchars($this->params->get('footer_text', 'A non-profit, non-partisan, community-based organisation.'), ENT_QUOTES, 'UTF-8');
$activeMenu = $app->getMenu()->getActive();
$defaultMenu = $app->getMenu()->getDefault();
$isHome = $activeMenu && $defaultMenu && (int) $activeMenu->id === (int) $defaultMenu->id;

function mcsjcModules(string $position, string $style = 'none'): void
{
    echo '<jdoc:include type="modules" name="' . htmlspecialchars($position, ENT_QUOTES, 'UTF-8') . '" style="' . htmlspecialchars($style, ENT_QUOTES, 'UTF-8') . '" />';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $direction; ?>">
<head>
  <jdoc:include type="metas" />
  <jdoc:include type="styles" />
  <jdoc:include type="scripts" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0a2d58">
</head>
<body class="mcsjc-site<?php echo $isHome ? ' is-home' : ' inner-page'; ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-details"><?php mcsjcModules('topbar-left'); ?></div>
      <div class="topbar-social"><?php mcsjcModules('topbar-social'); ?></div>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand-fallback" href="<?php echo $base ?: '/'; ?>" aria-label="<?php echo $sitename; ?> home">
        <span class="brand-seal" aria-hidden="true"><span>⚖</span></span>
        <span class="brand-copy">
          <strong>MANDERA COMMUNITY<br>SOCIAL JUSTICE CENTER<br>(MCSJC)</strong>
          <em>Justice, Unity, Empowerment for All.</em>
        </span>
      </a>
      <div class="header-custom-logo"><?php mcsjcModules('header-logo'); ?></div>
      <div class="header-tools">
        <div class="header-search"><?php mcsjcModules('header-search'); ?></div>
        <div class="header-cta"><?php mcsjcModules('header-cta'); ?></div>
      </div>
      <button class="mobile-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation"><span></span><span></span><span></span></button>
    </div>
  </header>

  <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
    <div class="container nav-inner">
      <div class="nav-home"><a href="<?php echo $base ?: '/'; ?>" aria-label="Home">⌂ <span>Home</span></a></div>
      <div class="nav-menu"><?php mcsjcModules('menu'); ?></div>
    </div>
  </nav>

  <?php if ($isHome && $showHomeSections) : ?>
    <main id="main-content">
      <section class="hero-section" aria-label="Welcome">
        <div class="hero-content"><?php mcsjcModules('hero'); ?></div>
      </section>

      <section class="pillars-section">
        <div class="container pillars-grid">
          <article class="pillar"><div class="pillar-icon" aria-hidden="true">◉</div><div><?php mcsjcModules('vision'); ?></div></article>
          <article class="pillar"><div class="pillar-icon" aria-hidden="true">✺</div><div><?php mcsjcModules('mission'); ?></div></article>
          <article class="pillar"><div class="pillar-icon" aria-hidden="true">❋</div><div><?php mcsjcModules('values'); ?></div></article>
        </div>
      </section>

      <section class="programmes-section section-pad">
        <div class="container">
          <div class="section-heading"><span></span><h2>Our Programme Areas</h2><span></span></div>
          <div class="programme-grid">
            <?php for ($i = 1; $i <= 7; $i++) : ?>
              <article class="programme-card"><?php mcsjcModules('programme-' . $i); ?></article>
            <?php endfor; ?>
          </div>
          <div class="section-action"><?php mcsjcModules('programmes-more'); ?></div>
        </div>
      </section>

      <section class="about-section">
        <div class="about-image"><?php mcsjcModules('about-image'); ?></div>
        <div class="about-copy"><?php mcsjcModules('about-content'); ?></div>
        <aside class="objectives-panel"><?php mcsjcModules('objectives'); ?></aside>
      </section>

      <section class="news-section section-pad">
        <div class="container">
          <div class="section-heading"><span></span><h2>Our Impact &amp; Latest News</h2><span></span></div>
          <div class="news-layout">
            <div class="news-grid">
              <?php for ($i = 1; $i <= 4; $i++) : ?>
                <article class="news-card"><?php mcsjcModules('news-' . $i); ?></article>
              <?php endfor; ?>
            </div>
            <aside class="newsletter-panel"><?php mcsjcModules('newsletter'); ?></aside>
          </div>
        </div>
      </section>

      <section class="partners-section section-pad">
        <div class="container">
          <div class="section-heading"><span></span><h2>Our Partners &amp; Programme Networks</h2><span></span></div>
          <div class="partners-row"><?php mcsjcModules('partners'); ?></div>
        </div>
      </section>
      <jdoc:include type="modules" name="content-bottom" style="none" />
    </main>
  <?php else : ?>
    <main id="main-content" class="container inner-content">
      <div class="breadcrumbs"><?php mcsjcModules('breadcrumbs'); ?></div>
      <div class="content-top"><?php mcsjcModules('content-top'); ?></div>
      <div class="content-layout">
        <section class="component-content"><jdoc:include type="message" /><jdoc:include type="component" /></section>
        <aside class="sidebar"><?php mcsjcModules('sidebar'); ?></aside>
      </div>
      <div class="content-bottom"><?php mcsjcModules('content-bottom'); ?></div>
    </main>
  <?php endif; ?>

  <footer class="site-footer">
    <div class="footer-main">
      <div class="container footer-grid">
        <div class="footer-brand"><?php mcsjcModules('footer-brand'); ?></div>
        <div class="footer-column"><h2>Quick Links</h2><?php mcsjcModules('footer-links'); ?></div>
        <div class="footer-column"><h2>Contact Us</h2><?php mcsjcModules('footer-contact'); ?></div>
        <div class="footer-column"><h2>Follow Us</h2><?php mcsjcModules('footer-social'); ?></div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <p>© <?php echo date('Y'); ?> <?php echo $sitename; ?>. All Rights Reserved.</p>
        <p><?php echo $footerText; ?></p>
      </div>
    </div>
  </footer>
  <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>