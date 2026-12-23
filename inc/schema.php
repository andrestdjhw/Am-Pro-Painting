<?php
/**
 * JSON-LD (BRIEF §10). Only confirmed data is printed: no aggregateRating, and fields
 * still marked [CONFIRMAR]/[PENDIENTE] are left out until the client provides them.
 */

function ampro_business_schema() {
  $b = ampro_business();
  $schema = array(
    '@context'    => 'https://schema.org',
    '@type'       => 'HousePainter',
    '@id'         => home_url('/#business'),
    'name'        => $b['name'],
    'url'         => home_url('/'),
    'telephone'   => '+1-951-564-9466',
    'foundingDate' => $b['founded'],
    'address'     => array(
      '@type'           => 'PostalAddress',
      'streetAddress'   => $b['address']['street'],
      'addressLocality' => $b['address']['city'],
      'addressRegion'   => $b['address']['region'],
      'postalCode'      => $b['address']['zip'],
      'addressCountry'  => 'US',
    ),
    'areaServed'  => array_merge(
      array(array('@type' => 'AdministrativeArea', 'name' => 'Riverside County, CA')),
      array_map(function ($c) { return array('@type' => 'City', 'name' => $c['name']); }, ampro_cities())
    ),
    'hasCredential' => array(
      '@type'              => 'EducationalOccupationalCredential',
      'credentialCategory' => 'California Contractor License',
      'identifier'         => $b['license'],
      'recognizedBy'       => array('@type' => 'Organization', 'name' => 'Contractors State License Board'),
    ),
    'sameAs'      => array_map(function ($s) { return $s['url']; }, $b['socials']),
    'makesOffer'  => array_map(function ($name) {
      return array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => $name));
    }, array('Interior Painting', 'Exterior Painting', 'Commercial Painting', 'Apartment Turnover Painting', 'Epoxy Floor Coating')),
  );

  // TODO: legalName, email (domain), image, logo, openingHoursSpecification, Google Business Profile in sameAs.
  if ($b['legal_name']) $schema['legalName'] = $b['legal_name'];
  $schema['knowsLanguage'] = ampro_confirmed('spanish') ? array('en', 'es') : array('en');

  return $schema;
}

function ampro_faq_schema($faqs) {
  return array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_values(array_map(function ($f) {
      return array('@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a']));
    }, $faqs)),
  );
}

function ampro_print_schema($data) {
  echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

function ampro_home_schema() {
  if (!is_front_page() && !is_page('contact')) return; // BRIEF §10: Home and Contact
  ampro_print_schema(ampro_business_schema());
  // The FAQPage schema is printed by template-parts/faq.php next to the questions.
}

/** Service schema for a service page (BRIEF §10): provider → the business @id. */
function ampro_service_schema($name, $description) {
  ampro_print_schema(array(
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $name,
    'description' => $description,
    'url'         => get_permalink(),
    'provider'    => array('@id' => home_url('/#business')),
    'areaServed'  => array('@type' => 'AdministrativeArea', 'name' => 'Riverside County, CA'),
  ));
}
add_action('wp_head', 'ampro_home_schema');
