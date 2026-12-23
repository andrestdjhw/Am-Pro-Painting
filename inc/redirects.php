<?php
/**
 * 301 redirects from the old Wix site (BRIEF §3). Active as soon as the DNS points here.
 * Old paths match case-insensitively, with or without a trailing slash; the query string (UTMs,
 * gclid…) is kept. More old URLs: add them here, or with the ampro_redirects filter.
 * TODO: before the DNS change, export every indexed URL (site:ampropaintinginc.com and Search
 * Console, if it exists) and add any that are missing (BRIEF §3).
 * If Rank Math's Redirections module is used later, move this list there and delete this file.
 */

function ampro_redirects() {
  return apply_filters('ampro_redirects', array(
    'services'            => '/residential-painting/',
    'about'               => '/about/',
    'painting-estimates'  => '/free-estimate/',
    'commercial-painting' => '/commercial-painting/',
    'residential-painting'=> '/residential-painting/',
    'painting-galleries'  => '/projects/',
    'epoxy-services'      => '/epoxy-flooring/',
    'general-1'           => '/epoxy-flooring/flake/',
    'general-1-1'         => '/epoxy-flooring/quartz/',
    'general-1-2'         => '/epoxy-flooring/solid-color/',
    'general-1-3'         => '/epoxy-flooring/metallic/',
    'color-chart'         => '/epoxy-flooring/#colors',
    'privacy-policy'      => '/privacy-policy/',
    'website-disclaimer'  => '/terms/',
    'dmca'                => '/terms/',
  ));
}

/**
 * Runs before WordPress resolves the request, so old URLs never hit a 404 or a wrong page.
 * Paths that already are the new URL (e.g. /about/) are left alone: no redirect loop.
 */
add_action('parse_request', function ($wp) {
  if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) return;

  $uri  = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
  $path = (string) parse_url($uri, PHP_URL_PATH);
  $base = (string) parse_url(home_url('/'), PHP_URL_PATH);
  if ($base !== '/' && stripos($path, $base) === 0) $path = substr($path, strlen($base));
  $key = strtolower(trim(rawurldecode($path), '/'));

  $map = ampro_redirects();
  if ($key === '' || !isset($map[$key])) return;

  $target = $map[$key];
  // Already on the new URL (same path with the trailing slash): nothing to do.
  if (strpos($target, '#') === false && '/' . $key . '/' === $target && substr($path, -1) === '/') return;

  $query = (string) parse_url($uri, PHP_URL_QUERY);
  list($to_path, $fragment) = array_pad(explode('#', $target, 2), 2, '');
  $url = home_url($to_path) . ($query !== '' ? '?' . $query : '') . ($fragment !== '' ? '#' . $fragment : '');

  wp_redirect($url, 301, 'AM PRO Painting');
  exit;
}, 1);
