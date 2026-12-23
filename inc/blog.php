<?php
/**
 * Blog (BRIEF §5.10): /blog/ and /blog/{slug}/.
 *
 * The site keeps WordPress' own permalink setting (/%postname%/); the theme only prefixes posts with
 * /blog/ (rewrite rule + post_link) and redirects the old /{slug}/ URLs. The list lives on the
 * auto-created /blog/ page (page-blog.php), so the Reading settings are untouched.
 *
 * The four articles of the brief are created once as DRAFTS with their literal title, first paragraph
 * and H2s: the brief asks for 600–900 words each and only gives that outline, so the body must be
 * written and approved before publishing. Byline: "Antonio Martínez, AM PRO Painting" (E-E-A-T).
 */

define('AMPRO_BLOG_VERSION', '1'); // bump to flush rewrite rules

function ampro_byline() {
  return 'Antonio Martínez, AM PRO Painting';
}

/* ---------- URLs: /blog/{slug}/ ---------- */

add_action('init', function () {
  add_rewrite_rule('^blog/page/([0-9]+)/?$', 'index.php?pagename=blog&paged=$matches[1]', 'top');
  add_rewrite_rule('^blog/([^/]+)/?$', 'index.php?name=$matches[1]', 'top');
  if (get_option('ampro_blog_version') !== AMPRO_BLOG_VERSION) {
    flush_rewrite_rules(false);
    update_option('ampro_blog_version', AMPRO_BLOG_VERSION);
  }
}, 20);

add_filter('post_link', function ($url, $post) {
  if ($post->post_type !== 'post' || $post->post_status !== 'publish') return $url;
  return home_url('/blog/' . $post->post_name . '/');
}, 10, 2);

/** Old /{slug}/ links → /blog/{slug}/ (301). */
add_action('template_redirect', function () {
  if (!is_singular('post')) return;
  $path = trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
  $base = trim((string) parse_url(home_url('/'), PHP_URL_PATH), '/');
  if ($base !== '' && strpos($path, $base) === 0) $path = trim(substr($path, strlen($base)), '/');
  if (strpos($path, 'blog/') !== 0 && get_post_status() === 'publish') {
    wp_safe_redirect(get_permalink(), 301);
    exit;
  }
});

/* ---------- The four articles (drafts) ---------- */

function ampro_blog_articles() {
  return array(
    'how-to-read-a-painting-estimate' => array(
      'title'   => 'How to Read a Painting Estimate (and What It Should Include)',
      'first'   => 'Two painting estimates can look nothing alike, even for the same house. One lists every room, repair and product. The other is a single number. Here is what a complete estimate should tell you before you sign, and the questions to ask when something is missing.',
      'h2'      => array('Areas and surfaces', 'Prep and repairs', 'Products, colors and sheen', 'What is not included', 'How changes are approved', 'License, insurance and warranty', 'Checklist descargable'),
      'service' => '/residential-painting/',
      'note'    => 'Para: dueño de casa (miedo a cambios ocultos). "Checklist descargable" necesita el archivo PDF. "License, insurance and warranty": seguro y garantía solo cuando estén confirmados (COI, términos por escrito).',
    ),
    'exterior-paint-inland-empire-sun' => array(
      'title'   => 'Why Exterior Paint Fails in the Inland Empire Sun (and How Prep Prevents It)',
      'first'   => 'Peeling, fading and chalky walls are common on Riverside County homes, and the cause is usually not the paint itself. Heat, sun and skipped prep do most of the damage.',
      'h2'      => array('Signs your exterior needs paint', 'Why prep matters more than the brand', 'Stucco cracks and wood rot', 'Best time of year to paint outside here', 'Questions to ask your painter'),
      'service' => '/residential-painting/exterior-painting/',
      'note'    => '',
    ),
    'apartment-turn-painting-checklist' => array(
      'title'   => 'Apartment Turn Painting: A Checklist for Property Managers',
      'first'   => 'A turn has one deadline that matters: the next move-in. This checklist covers what to send your painter before the unit is released, so the unit comes back ready, matched and signed off.',
      'h2'      => array('What to send with the work order', 'Standard colors and sheens on file', 'Access and keys', 'Punch list and sign-off', 'When to repaint vs. touch up.'),
      'service' => '/commercial-painting/apartment-turns/',
      'note'    => 'Para: PM. Puede citar: "Riverside County authorized 3,298 multifamily units in 2025, up from 1,582 in 2024" — fuente: U.S. Census Bureau Building Permits Survey (vía reporte de Manuel, lámina 10). Citar la fuente junto al dato.',
    ),
    'epoxy-garage-floor-flake-vs-metallic' => array(
      'title'   => 'Flake, Quartz, Metallic or Solid Color: Choosing an Epoxy Garage Floor',
      'first'   => 'Epoxy floors come in four main systems, and each one fits a different garage. The right choice depends on how you use the space, the condition of your concrete and the look you want.',
      'h2'      => array('Flake', 'Quartz', 'Metallic', 'Solid color', 'Why concrete prep decides how long it lasts', 'Questions to ask before you hire'),
      'service' => '/epoxy-flooring/',
      'note'    => 'Sin años de duración ni tiempos de curado.',
    ),
  );
}

/** Creates the four drafts once (never overwrites or republishes anything). */
add_action('init', function () {
  if (get_option('ampro_blog_seeded') === AMPRO_BLOG_VERSION) return;
  foreach (ampro_blog_articles() as $slug => $a) {
    $exists = get_posts(array('name' => $slug, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids'));
    if ($exists) continue;

    $blocks  = "<!-- wp:html -->\n<!-- TODO: [PENDIENTE] cuerpo del artículo, 600–900 palabras (BRIEF §5.10). Escribir debajo de cada H2 y aprobar antes de publicar. Foto real destacada. "
             . esc_html($a['note']) . " -->\n<!-- /wp:html -->\n\n";
    $blocks .= "<!-- wp:paragraph -->\n<p>" . esc_html($a['first']) . "</p>\n<!-- /wp:paragraph -->\n\n";
    foreach ($a['h2'] as $h2) {
      $blocks .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html($h2) . "</h2>\n<!-- /wp:heading -->\n\n";
    }

    $id = wp_insert_post(array(
      'post_type'    => 'post',
      'post_status'  => 'draft',
      'post_title'   => $a['title'],
      'post_name'    => $slug,
      'post_excerpt' => $a['first'],
      'post_content' => $blocks,
    ));
    if ($id && !is_wp_error($id)) update_post_meta($id, '_ampro_service', $a['service']);
  }
  update_option('ampro_blog_seeded', AMPRO_BLOG_VERSION);
}, 30);

/* ---------- Queries ---------- */

/** Posts for the /blog/ list: published for visitors; editors also see drafts (marked). */
function ampro_blog_query($paged = 1) {
  return new WP_Query(array(
    'post_type'      => 'post',
    'post_status'    => ampro_dev() ? array('publish', 'draft', 'pending', 'future') : 'publish',
    'posts_per_page' => 12,
    'paged'          => max(1, (int) $paged),
  ));
}

/** Link that works for drafts too (preview for editors). */
function ampro_post_url($id) {
  return get_post_status($id) === 'publish' ? get_permalink($id) : get_preview_post_link($id);
}

/* ---------- Article helpers ---------- */

/** Adds ids to the H2s of the content and returns [content, toc]. */
function ampro_post_toc($content) {
  $toc = array();
  $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function ($m) use (&$toc) {
    $text = trim(wp_strip_all_tags($m[2]));
    $id = sanitize_title($text);
    if (preg_match('/\sid="([^"]+)"/', $m[1], $idm)) {
      $id = $idm[1];
      $attrs = $m[1];
    } else {
      $attrs = $m[1] . ' id="' . esc_attr($id) . '"';
    }
    $toc[] = array($id, $text);
    return '<h2' . $attrs . '>' . $m[2] . '</h2>';
  }, $content);
  return array($content, $toc);
}

/** Related service card at the end of an article (BRIEF §5.10: internal links to the service page). */
function ampro_post_service($id) {
  $path = (string) get_post_meta($id, '_ampro_service', true);
  $cards = ampro_service_cards();
  return ($path && isset($cards[$path])) ? array($path, $cards[$path][0], $cards[$path][1]) : null;
}

/* ---------- Schema + SEO ---------- */

add_action('wp_head', function () {
  if (!is_singular('post') || get_post_status() !== 'publish') return;
  $id = get_queried_object_id();
  $img = get_the_post_thumbnail_url($id, 'full');
  $schema = array(
    '@context'      => 'https://schema.org',
    '@type'         => 'BlogPosting',
    'headline'      => get_the_title($id),
    'description'   => get_the_excerpt($id),
    'datePublished' => get_the_date('c', $id),
    'dateModified'  => get_the_modified_date('c', $id),
    'author'        => array('@type' => 'Person', 'name' => 'Antonio Martínez', 'worksFor' => array('@id' => home_url('/#business'))),
    'publisher'     => array('@id' => home_url('/#business')),
    'mainEntityOfPage' => get_permalink($id),
  );
  if ($img) $schema['image'] = $img;
  ampro_print_schema($schema);
});

add_action('wp_head', function () {
  if (ampro_seo_plugin_active() || !is_singular('post')) return;
  $desc = get_the_excerpt(get_queried_object_id());
  if ($desc) printf('<meta name="description" content="%s">' . "\n", esc_attr(wp_trim_words($desc, 30, '…')));
}, 1);

add_filter('pre_get_document_title', function ($title) {
  if (ampro_seo_plugin_active() || !is_singular('post')) return $title;
  return get_the_title(get_queried_object_id()) . ' | AM PRO Painting';
}, 20);

/** /blog/ without published posts: noindex (editors-only drafts). */
add_filter('wp_robots', function ($robots) {
  if (is_page('blog') && !get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids'))) {
    $robots['noindex'] = true;
    $robots['follow'] = true;
  }
  return $robots;
});

/* ---------- Admin: related service ---------- */

add_action('add_meta_boxes_post', function () {
  add_meta_box('ampro-service', 'Related service (end of article)', function ($post) {
    wp_nonce_field('ampro_service', 'ampro_service_nonce');
    $val = (string) get_post_meta($post->ID, '_ampro_service', true);
    echo '<select name="_ampro_service" style="width:100%"><option value="">—</option>';
    foreach (ampro_service_cards() as $path => $card) {
      printf('<option value="%1$s"%2$s>%3$s</option>', esc_attr($path), selected($val, $path, false), esc_html($card[0]));
    }
    echo '</select><p class="description">Byline on the site: ' . esc_html(ampro_byline()) . '.</p>';
  }, 'post', 'side');
});

add_action('save_post_post', function ($post_id) {
  if (!isset($_POST['ampro_service_nonce']) || !wp_verify_nonce($_POST['ampro_service_nonce'], 'ampro_service')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;
  $val = isset($_POST['_ampro_service']) ? wp_unslash($_POST['_ampro_service']) : '';
  update_post_meta($post_id, '_ampro_service', array_key_exists($val, ampro_service_cards()) ? $val : '');
});
