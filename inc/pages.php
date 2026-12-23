<?php
/**
 * Pages of the site map (BRIEF §3) and their SEO data (BRIEF §4, §11).
 *
 * Each page is created automatically the first time WordPress loads after its entry
 * is added here, so the URLs in the brief work without creating them by hand.
 * WordPress picks the template by slug: page-{slug}.php.
 * When you add a page, bump AMPRO_PAGES_VERSION.
 */

define('AMPRO_PAGES_VERSION', '15');

/** path => title, meta title, meta description, noindex */
function ampro_pages() {
  $pages = array(
    '/' => array(
      'meta_title' => 'Painting Contractor in Perris & Riverside County | AM PRO',
      'meta_desc'  => 'Licensed, family-owned painters in Perris, CA. Residential and commercial interior and exterior painting, apartment turns, HOA repaints and epoxy floors.',
    ),
    '/free-estimate/' => array(
      'title'      => 'Free Estimate',
      'meta_title' => 'Free Painting Estimate | AM PRO Painting, Perris CA',
      // TODO: the brief gives no meta description for this page; Rank Math can add one.
    ),
    '/residential-painting/' => array(
      'title'      => 'Residential Painting',
      'meta_title' => 'Residential Painting in Riverside County | AM PRO Painting',
      'meta_desc'  => 'Interior and exterior house painting in Perris, Menifee, Moreno Valley and across Riverside County. Written scope, careful prep and a free estimate.',
    ),
    '/residential-painting/interior-painting/' => array(
      'title'      => 'Interior Painting',
      'meta_title' => 'Interior House Painting in Perris & Riverside County | AM PRO',
      'meta_desc'  => 'Walls, ceilings, trim and doors painted with full furniture and floor protection. Licensed, family-owned painters. Free in-home estimate.',
    ),
    '/residential-painting/exterior-painting/' => array(
      'title'      => 'Exterior Painting',
      'meta_title' => 'Exterior House Painting in Riverside County | AM PRO Painting',
      'meta_desc'  => 'Stucco, siding, trim and fascia painted for the Inland Empire sun. Power washing, crack and wood rot repair included in your written scope.',
    ),
    '/residential-painting/cabinet-painting/' => array(
      'title'      => 'Cabinet & Stair Rail Painting',
      'meta_title' => 'Cabinet & Stair Rail Painting in Riverside County | AM PRO',
      'meta_desc'  => 'Refresh kitchen and bathroom cabinets and stair rails without replacing them. Careful prep, durable finishes and a free estimate in Perris and nearby.',
    ),
    '/repairs-and-prep/' => array(
      'title'      => 'Repairs & Surface Prep',
      'meta_title' => 'Drywall Repair, Wood Rot & Surface Prep | AM PRO Painting',
      'meta_desc'  => 'Drywall and texture repair, wallpaper removal, wood rot fixes, power washing, stucco repair and wood staining in Riverside County. Licensed painters.',
    ),
    '/color-consultation/' => array(
      'title'      => 'Color Consultation',
      'meta_title' => 'Free Color Consultation in Riverside County | AM PRO Painting',
      'meta_desc'  => 'Not sure which colors to choose? Book a free in-home color consultation and color matching with AM PRO Painting in Perris and nearby cities.',
    ),
    '/about/' => array(
      'title'      => 'About',
      'meta_title' => 'About AM PRO Painting | Family-Owned Painters in Perris, CA',
      // TODO: [PENDIENTE] meta description (not in the brief).
    ),
    '/faq/' => array(
      'title' => 'FAQ',
      // TODO: [PENDIENTE] meta title/description for /faq/ (not in the brief).
    ),
    '/contact/' => array(
      'title' => 'Contact',
      // TODO: [PENDIENTE] meta title/description for /contact/ (not in the brief).
    ),
    '/es/' => array(
      'title' => 'Español',
      // TODO: [PENDIENTE] meta title/description en español para /es/ (no están en el brief).
    ),
    '/blog/' => array(
      'title' => 'Blog',
      // TODO: [PENDIENTE] meta title/description for /blog/ (not in the brief).
    ),
    '/privacy-policy/' => array('title' => 'Privacy Policy', 'noindex' => true), // BRIEF §5.8, §10: noindex
    '/terms/'          => array('title' => 'Terms of Use', 'noindex' => true),   // BRIEF §5.9
    '/commercial-painting/' => array(
      'title'      => 'Commercial Painting',
      'meta_title' => 'Commercial Painting in Riverside County | AM PRO Painting',
      'meta_desc'  => 'Apartment turns, HOA repaints and commercial property painting in Riverside County. Phased schedules, documented handoffs, licensed and bonded crews.',
    ),
    '/commercial-painting/apartment-turns/' => array(
      'title'      => 'Apartment Turns',
      'meta_title' => 'Apartment Turnover Painting in Riverside County | AM PRO',
      'meta_desc'  => 'Make-ready painting for vacant units in Perris, Moreno Valley, Riverside and nearby. Paint match, touch-ups and a ready unit before the next move-in.',
    ),
    '/commercial-painting/hoa-painting/' => array(
      'title'      => 'HOA & Community Repaints',
      'meta_title' => 'HOA & Community Repainting in Riverside County | AM PRO',
      'meta_desc'  => 'Phased exterior repaints for HOAs and communities in Riverside County. Board-ready proposals, resident notice planning and a closeout record per area.',
    ),
    '/commercial-painting/property-repaints/' => array(
      'title'      => 'Commercial Property Repaints',
      'meta_title' => 'Commercial Property Painting in Riverside County | AM PRO',
      'meta_desc'  => 'Office, retail, restaurant and warehouse painting in Riverside County, scheduled around your business hours. Licensed, bonded, written scope.',
    ),
    '/epoxy-flooring/' => array(
      'title'      => 'Epoxy Floors',
      'meta_title' => 'Epoxy Garage & Commercial Floors in Riverside County | AM PRO',
      'meta_desc'  => 'Flake, quartz, metallic and solid color epoxy floors for garages, showrooms and commercial spaces in Perris and Riverside County. Free estimate.',
    ),
    // TODO: '/commercial-painting/vendor-packet/' (BRIEF §4.20) once the client confirms the packet exists.
    '/thank-you/' => array(
      'title'   => 'Thank You',
      'noindex' => true,
    ),
  );

  // Service areas (BRIEF §4.13–4.14).
  $pages['/service-areas/'] = array('title' => 'Service Areas', 'meta_title' => 'Painting Service Areas in Riverside County | AM PRO Painting');
  foreach (ampro_city_pages() as $slug => $city) {
    $pages['/service-areas/' . $slug . '/'] = array('title' => $city['name'], 'meta_title' => $city['meta_title']);
  }
  // TODO: [PENDIENTE] meta descriptions for the service-area pages (not in the brief).

  // Epoxy system pages (BRIEF §4.12a–d). The brief gives no meta description for them.
  foreach (ampro_epoxy_systems() as $sys) {
    $pages[$sys['path']] = array('title' => $sys['name'], 'meta_title' => $sys['meta_title']);
  }
  return $pages;
}

function ampro_page_meta($key) {
  $path = is_front_page() ? '/' : (is_page() ? '/' . trim(get_page_uri(get_queried_object_id()), '/') . '/' : null);
  $pages = ampro_pages();
  return ($path && isset($pages[$path][$key])) ? $pages[$path][$key] : null;
}

/** Creates missing pages (parents first). Runs once per AMPRO_PAGES_VERSION. */
function ampro_ensure_pages() {
  if (get_option('ampro_pages_version') === AMPRO_PAGES_VERSION) return;

  foreach (ampro_pages() as $path => $page) {
    if ($path === '/' || empty($page['title'])) continue;
    $uri = trim($path, '/');
    $existing = get_page_by_path($uri);
    // WordPress' own Privacy Policy draft: publish it (page-privacy-policy.php ignores its boilerplate content).
    if ($existing && $existing->post_status === 'draft' && (int) $existing->ID === (int) get_option('wp_page_for_privacy_policy')) {
      wp_update_post(array('ID' => $existing->ID, 'post_status' => 'publish'));
    }
    if ($existing) continue;

    $parts = explode('/', $uri);
    $parent = 0;
    if (count($parts) > 1) {
      $parent_page = get_page_by_path(implode('/', array_slice($parts, 0, -1)));
      if (!$parent_page) continue; // parent must be listed (and created) first
      $parent = $parent_page->ID;
    }

    wp_insert_post(array(
      'post_type'   => 'page',
      'post_status' => 'publish',
      'post_title'  => $page['title'],
      'post_name'   => end($parts),
      'post_parent' => $parent,
    ));
  }

  update_option('ampro_pages_version', AMPRO_PAGES_VERSION);
}
add_action('init', 'ampro_ensure_pages');

/* ---------- SEO: only when no SEO plugin is active (Rank Math / Yoast take over) ---------- */

function ampro_seo_plugin_active() {
  return defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION');
}

function ampro_document_title($title) {
  if (ampro_seo_plugin_active()) return $title;
  $meta = ampro_page_meta('meta_title');
  return $meta ? $meta : $title;
}
add_filter('pre_get_document_title', 'ampro_document_title');

function ampro_meta_description() {
  if (ampro_seo_plugin_active()) return;
  $desc = ampro_page_meta('meta_desc');
  if ($desc) {
    printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));
  }
}
add_action('wp_head', 'ampro_meta_description', 1);

function ampro_robots($robots) {
  if (ampro_page_meta('noindex')) {
    $robots['noindex'] = true;
    $robots['follow'] = true;
  }
  return $robots;
}
add_filter('wp_robots', 'ampro_robots');

/* ---------- Breadcrumbs (all pages except the Home, BRIEF §11.1) ---------- */

/** Trail for the current page: [[label, url], ...], Home first. */
function ampro_breadcrumb_trail() {
  $trail = array(array('Home', home_url('/')));
  if (is_page()) {
    $id = get_queried_object_id();
    foreach (array_reverse(get_post_ancestors($id)) as $ancestor) {
      $trail[] = array(get_the_title($ancestor), get_permalink($ancestor));
    }
    $trail[] = array(get_the_title($id), get_permalink($id));
  } elseif (is_post_type_archive('project')) {
    $trail[] = array('Projects', get_post_type_archive_link('project'));
  } elseif (is_singular('post')) {
    $blog = get_page_by_path('blog');
    if ($blog) $trail[] = array(get_the_title($blog), get_permalink($blog));
    $trail[] = array(get_the_title(), get_permalink());
  } elseif (is_singular('project')) {
    $trail[] = array('Projects', get_post_type_archive_link('project'));
    $trail[] = array(get_the_title(), get_permalink());
  }
  return $trail;
}

function ampro_breadcrumb_schema() {
  if (is_front_page() || ampro_page_meta('noindex')) return;
  if (!is_page() && !is_post_type_archive('project') && !(is_singular('project') && ampro_project_ok(get_queried_object_id())) && !(is_singular('post') && get_post_status() === 'publish')) return;
  $items = array();
  foreach (ampro_breadcrumb_trail() as $i => $crumb) {
    $items[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1]);
  }
  ampro_print_schema(array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items));
}
add_action('wp_head', 'ampro_breadcrumb_schema');

/* ---------- /es/ (BRIEF §4.21): only once someone answers in Spanish ('spanish' flag) ---------- */

/** Until confirmed, /es/ is not found for visitors (real 404, nothing leaks); editors can preview it. */
add_filter('request', function ($vars) {
  if (is_admin() || ampro_confirmed('spanish') || ampro_dev()) return $vars;
  if (isset($vars['pagename']) && trim($vars['pagename'], '/') === 'es') $vars['pagename'] = 'ampro-es-not-confirmed';
  return $vars;
});

add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type === 'page' && !ampro_confirmed('spanish')) {
    $es = get_page_by_path('es');
    if ($es) $args['post__not_in'] = array_merge(isset($args['post__not_in']) ? $args['post__not_in'] : array(), array($es->ID));
  }
  return $args;
}, 10, 2);

add_filter('language_attributes', function ($output) {
  return is_page('es') ? preg_replace('/lang="[^"]*"/', 'lang="es-US"', $output) : $output;
});

/** hreflang en-US ↔ es-US between Home and /es/ (BRIEF §4.21, §10). */
add_action('wp_head', function () {
  if (!ampro_confirmed('spanish') || !(is_front_page() || is_page('es'))) return;
  printf('<link rel="alternate" hreflang="en-US" href="%s">' . "\n", esc_url(home_url('/')));
  printf('<link rel="alternate" hreflang="es-US" href="%s">' . "\n", esc_url(home_url('/es/')));
  printf('<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url(home_url('/')));
});

/** Editors previewing /es/ before confirmation: keep it out of search engines. */
add_filter('wp_robots', function ($robots) {
  if (is_page('es') && !ampro_confirmed('spanish')) {
    $robots['noindex'] = true;
    $robots['follow'] = true;
  }
  return $robots;
});
