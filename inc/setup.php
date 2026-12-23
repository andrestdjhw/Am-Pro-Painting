<?php
/**
 * Theme supports and assets.
 */

function ampro_theme_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'ampro_theme_support');

function ampro_asset_version($relative) {
  $file = get_theme_file_path($relative);
  return file_exists($file) ? filemtime($file) : null;
}

function ampro_load_assets() {
  $asset_file = get_theme_file_path('/build/index.asset.php');
  $asset = file_exists($asset_file) ? include $asset_file : array('dependencies' => array('react', 'react-dom'), 'version' => null);

  // Fonts are provisional (BRIEF §8): change them here and in --font-* in src/index.css.
  wp_enqueue_style('ampro-fonts', 'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap', array(), null);

  // Tailwind compiles to /dist, not /build: `wp-scripts start` wipes /build when it boots.
  wp_enqueue_style('ampro-main', get_theme_file_uri('/dist/index.css'), array(), ampro_asset_version('/dist/index.css'));

  // React bundle (Navbar, Footer, ContactForm, QuoteStarter, Chatbot). Loaded in the footer and
  // before motion.js, so React has drawn its markup by the time motion.js looks for it.
  wp_enqueue_script('ampro-main', get_theme_file_uri('/build/index.js'), $asset['dependencies'], $asset['version'], true);
  wp_add_inline_script('ampro-main', 'window.amproData = ' . wp_json_encode(ampro_js_data()) . ';', 'before');

  // Animations (BRIEF §8b). Plain CSS + JS, no libraries.
  wp_enqueue_style('ampro-motion', get_theme_file_uri('/assets/css/motion.css'), array('ampro-main'), ampro_asset_version('/assets/css/motion.css'));
  wp_enqueue_script('ampro-cookies', get_theme_file_uri('/assets/js/cookies.js'), array(), ampro_asset_version('/assets/js/cookies.js'), array('in_footer' => true, 'strategy' => 'defer'));
  wp_enqueue_script('ampro-motion', get_theme_file_uri('/assets/js/motion.js'), array('ampro-main'), ampro_asset_version('/assets/js/motion.js'), array('in_footer' => true, 'strategy' => 'defer'));
}
add_action('wp_enqueue_scripts', 'ampro_load_assets');

function ampro_resource_hints($urls, $relation) {
  if ($relation === 'preconnect') {
    $urls[] = 'https://fonts.googleapis.com';
    $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin');
  }
  return $urls;
}
add_filter('wp_resource_hints', 'ampro_resource_hints', 10, 2);

/**
 * The whole site uses the v3 "Project file" system. motion.js runs its v3 code (reels, filters,
 * closeout report, epoxy picker…) only on body.v3; every block checks that its markup exists.
 */
function ampro_body_class($classes) {
  $classes[] = 'v3';
  return $classes;
}
add_filter('body_class', 'ampro_body_class');

/**
 * Google Consent Mode v2 default (BRIEF §5.4): analytics denied until the visitor accepts in the
 * cookie notice (assets/js/cookies.js). Must print before the GTM snippet in header.php.
 */
add_action('wp_head', function () {
  echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',wait_for_update:500});</script>\n";
}, 0);
