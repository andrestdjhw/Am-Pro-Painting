<?php
/**
 * Terms of Use — /terms/ (BRIEF §5.9, short draft reviewed by 828 legal). noindex.
 */

get_header();

$b = ampro_business();

get_template_part('template-parts/legal', null, array(
  'title'    => 'Terms of Use',
  'intro'    => array(
    'The content on this site is for general information.',
    'Estimates, scope, pricing and warranty terms apply only as written in a signed proposal or contract.',
    'Photos show work by AM PRO Painting unless noted.',
    'Contractor license: California CSLB #' . esc_html($b['license']) . '; you can verify it at <a href="https://www.cslb.ca.gov/" class="font-bold text-ink underline" target="_blank" rel="noopener">cslb.ca.gov</a>.',
    'Questions: <a href="mailto:' . esc_attr($b['email']) . '" class="font-bold text-ink underline">' . esc_html($b['email']) . '</a>.',
    'Governing law: California.',
  ),
  'sections' => array(),
));

get_footer();
