<?php
/**
 * Small template helpers.
 */

/**
 * True for people building the site (logged-in editors or WP_DEBUG). Placeholders for
 * pending content (photos, reviews, projects) are shown only to them; visitors never
 * see placeholder text (BRIEF §0: [PENDIENTE] text is never published).
 */
function ampro_dev() {
  return (defined('WP_DEBUG') && WP_DEBUG) || current_user_can('edit_posts');
}

/** Absolute URL for a site path, e.g. ampro_url('/free-estimate/'). */
function ampro_url($path = '/') {
  return home_url($path);
}

/** Echoes (or returns, with $return = true) a tel: link with GA4 tracking attributes (BRIEF §9). */
function ampro_tel_link($which = 'phone', $location = 'cta', $class = '', $label = null, $return = false) {
  $p = ampro_biz($which);
  $html = sprintf(
    '<a href="tel:%1$s" class="%2$s" data-track="call" data-location="%3$s">%4$s</a>',
    esc_attr($p['tel']),
    esc_attr($class),
    esc_attr($location),
    $label === null ? esc_html($p['display']) : $label
  );
  if ($return) return $html;
  echo $html;
}

/**
 * Striped placeholder for a photo that has not arrived yet (BRIEF §7).
 * The Spanish note is only shown to editors.
 */
function ampro_ph($note = '', $class = '', $dark = false) {
  printf(
    '<div class="ph%1$s %2$s" aria-hidden="true">%3$s</div>',
    $dark ? ' ph-dark' : '',
    esc_attr($class),
    ampro_dev() && $note ? '<span class="ph-note">' . esc_html($note) . '</span>' : ''
  );
}

/** Note for editors about missing content; invisible to visitors. */
function ampro_dev_note($text) {
  if (ampro_dev()) {
    printf('<p class="dev-note">%s</p>', esc_html($text));
  }
}

/** Inline SVG icons used by PHP templates (React has its own set in src/components/icons.js). */
function ampro_icon($name, $class = 'size-5') {
  $paths = array(
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
    'check' => '<path d="M5 12.5l4.5 4.5L19 7"/>',
    'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2"/>',
    'pin' => '<path d="M12 21s-7-6.2-7-12a7 7 0 0114 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
  );
  if (!isset($paths[$name])) return '';
  return sprintf(
    '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
    esc_attr($class),
    $paths[$name]
  );
}
