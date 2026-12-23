<?php
/**
 * Business data and pending confirmations (BRIEF.md §1 and §12).
 *
 * One place for every fact the site prints. When the client confirms something,
 * flip its flag in ampro_confirmed() or fill its value here; templates and React
 * components read from these functions and never hard-code the data.
 */

/**
 * Items the client still has to confirm (BRIEF §1). While a flag is false, the text
 * that depends on it is hidden from visitors (editors see a TODO note instead).
 */
function ampro_confirmed($key) {
  $flags = array(
    'spanish'       => false, // TODO: who answers in Spanish? → "Se habla español", FAQ #17, /es/
    'coi'           => false, // TODO: certificate of insurance → "Insured crews", "Paperwork ready", FAQ #4 second sentence
    'warranty'      => false, // TODO: written terms of the 2-year warranty → trust strip, FAQ #5
    'vendor_packet' => false, // TODO: can they send W-9 + COI? → "Get Our Vendor Packet", FAQ #13
    'murrieta'      => false, // TODO: do they accept work in Murrieta?
    'rrp'           => false, // TODO: EPA Lead-Safe (RRP) certification → FAQ #18
    'brands'        => false, // TODO: do they still use Sherwin-Williams, Dunn-Edwards, Behr and Vista Paint? → "Paints we use"
    'moisture_test' => false, // TODO: do they test concrete moisture? → step 1 of the epoxy floor process (BRIEF §4.12)
    'perris_hoods'  => false, // TODO: [CONFIRMAR: Villages of Avalon, Green Valley, May Ranch] → Perris page intro (BRIEF §4.14)
    'walk_in'       => false, // TODO: [mostrar solo si reciben clientes] do they receive clients at 916 Regency St.? → address on /contact/ (BRIEF §4.19)
    'curbs'         => false, // TODO: do they paint curbs and parking-lot markings? → HOA page list
    'bbb'           => false, // TODO: are they BBB accredited? → "BBB Accredited Business"
  );
  return !empty($flags[$key]);
}

function ampro_business() {
  return array(
    'name'        => 'AM PRO Painting',
    'legal_name'  => '', // TODO: [CONFIRMAR nombre legal] INC. / CORP S / AM PRO PAINTING
    'legal_updated' => '', // TODO: [PENDIENTE: {fecha}] date the Privacy Policy / Terms were approved by 828 legal, e.g. 'January 5, 2027'.
    'license'     => '1073940',
    'founded'     => '2020',
    'years_painting' => '', // TODO: [CONFIRMAR: X] years Antonio painted as a subcontractor (BRIEF §1, §4.18). Number only, e.g. '12'.
    'phone'       => array('display' => '(951) 564-9466', 'tel' => '+19515649466'),
    'office'      => array('display' => '(951) 564-9467', 'tel' => '+19515649467'),
    // TODO: [PENDIENTE: correo del dominio] estimates@ampropaintinginc.com; Gmail until it exists.
    'email'       => 'ampropaintinginc@gmail.com',
    'address'     => array('street' => '916 Regency St.', 'city' => 'Perris', 'region' => 'CA', 'zip' => '92571'),
    'maps_url'    => 'https://www.google.com/maps/search/?api=1&query=916+Regency+St.%2C+Perris%2C+CA+92571',
    'hours'       => '', // TODO: [PENDIENTE: horario de atención]
    'review_url'  => '', // TODO: [PENDIENTE: link directo para dejar reseña en Google]
    'trustindex'  => '', // TODO: Trustindex shortcode, e.g. [trustindex no-registration=google]
    'socials'     => array(
      array('key' => 'facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/ampropaintinginc'),
      array('key' => 'instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/am_pro_painting/'),
      array('key' => 'yelp', 'label' => 'Yelp', 'url' => 'https://www.yelp.com/biz/am-pro-painting-perris'),
    ),
  );
}

/** A single business value, e.g. ampro_biz('license'). */
function ampro_biz($key) {
  $b = ampro_business();
  return isset($b[$key]) ? $b[$key] : '';
}

/** Distances are straight-line from Perris (BRIEF §2, §12). */
function ampro_cities() {
  $cities = array(
    array('name' => 'Perris', 'note' => 'Home base', 'slug' => 'perris'),
    array('name' => 'Menifee', 'note' => '7 mi', 'slug' => 'menifee'),
    array('name' => 'Moreno Valley', 'note' => '9 mi', 'slug' => 'moreno-valley'),
    array('name' => 'Hemet', 'note' => '14 mi'),
    array('name' => 'Riverside', 'note' => '14 mi', 'slug' => 'riverside'),
    array('name' => 'Murrieta', 'note' => '15 mi', 'confirm' => 'murrieta'),
    array('name' => 'Corona', 'note' => '20 mi'),
    array('name' => 'Temecula', 'note' => '21 mi', 'slug' => 'temecula'),
    array('name' => 'Lake Elsinore'),
    array('name' => 'San Jacinto'),
    array('name' => 'Wildomar'),
    array('name' => 'Canyon Lake'),
  );
  return array_values(array_filter($cities, function ($c) {
    return empty($c['confirm']) || ampro_confirmed($c['confirm']);
  }));
}

/**
 * Map positions (decorative): bearing in degrees from north and straight-line miles from Perris.
 * Only the distances in BRIEF §4.1 are ever printed; the others are used just to place the dot.
 */
function ampro_city_positions() {
  return array(
    'Perris' => array(0, 0), 'Menifee' => array(180, 7), 'Moreno Valley' => array(330, 9),
    'Hemet' => array(105, 14), 'Riverside' => array(312, 14), 'Murrieta' => array(192, 15),
    'Corona' => array(285, 20), 'Temecula' => array(168, 21), 'Lake Elsinore' => array(228, 13),
    'San Jacinto' => array(85, 13), 'Wildomar' => array(208, 16), 'Canyon Lake' => array(218, 8),
  );
}

/**
 * City pages (BRIEF §4.14). Copy is literal. Each section: H2, optional text, related service links.
 * Pending: the ~350 words per city (BRIEF only gives H1, intro and the H2s) → TODO in the template.
 */
function ampro_city_pages() {
  $hoods = ampro_confirmed('perris_hoods');
  $rrp   = ampro_confirmed('rrp');
  return array(
    'perris' => array(
      'name'       => 'Perris',
      'meta_title' => 'Painters in Perris, CA | AM PRO Painting',
      'h1'         => 'Perris painters, based right here on Regency Street.',
      // [no prometer tiempo]: the copy says "usually… quickly"; never add a number of days.
      'text'       => 'Perris is home base. Our office and crews start every day at 916 Regency St., so a walk-through in Perris can usually happen quickly. We paint single-family homes '
                    . ($hoods ? 'in neighborhoods like Villages of Avalon, Green Valley, May Ranch, ' : '')
                    . 'as well as apartment communities and commercial buildings along the 215 corridor.',
      'sections'   => array(
        array('Painting in Perris', '', array('/residential-painting/interior-painting/', '/residential-painting/exterior-painting/', '/epoxy-flooring/', '/commercial-painting/apartment-turns/')),
        array('Why a local painter matters', 'The same family business answers the phone, does the estimate and walks the job at the end.', array()),
      ),
    ),
    'menifee' => array(
      'name'       => 'Menifee',
      'meta_title' => 'House Painters in Menifee, CA | AM PRO Painting',
      'h1'         => 'House painting in Menifee, 7 miles from our shop.',
      'text'       => 'Many Menifee homes are in planned communities with HOA color rules. We check the approved palette before we start and help you submit the color request if needed. Exterior repaints, interiors, cabinets and epoxy garage floors.',
      'sections'   => array(
        array('HOA communities in Menifee', '', array('/color-consultation/', '/commercial-painting/hoa-painting/')),
        array('Exterior painting in the Menifee sun', '', array('/residential-painting/exterior-painting/')),
      ),
    ),
    'moreno-valley' => array(
      'name'       => 'Moreno Valley',
      'meta_title' => 'Painters in Moreno Valley, CA | AM PRO Painting',
      'h1'         => 'Painting homes and rentals in Moreno Valley.',
      'text'       => 'Moreno Valley has a large mix of owner-occupied homes and rental properties. We repaint homes for owners and turn units for property managers on a schedule they can count on.',
      'sections'   => array(
        array('For homeowners', '', array('/residential-painting/interior-painting/', '/residential-painting/exterior-painting/')),
        array('For landlords and property managers', '', array('/commercial-painting/apartment-turns/', '/commercial-painting/property-repaints/')),
      ),
    ),
    'riverside' => array(
      'name'       => 'Riverside',
      'meta_title' => 'Painting Contractor in Riverside, CA | AM PRO Painting',
      'h1'         => 'Residential and commercial painting in Riverside.',
      'text'       => 'From older homes near downtown to apartment communities and offices, Riverside projects vary. Older homes may need more prep'
                    . ($rrp ? ' and, if built before 1978, lead-safe practices' : '') // [CONFIRMAR RRP]
                    . '. Commercial repaints are scheduled around business hours.',
      'sections'   => array(
        array('Older homes need more prep', '', array('/repairs-and-prep/')),
        array('Commercial painting in Riverside', '', array('/commercial-painting/', '/commercial-painting/property-repaints/')),
      ),
      'faq'        => $rrp ? array(18) : array(),
    ),
    'temecula' => array(
      'name'       => 'Temecula',
      'meta_title' => 'House Painters in Temecula, CA | AM PRO Painting',
      'h1'         => 'Exterior and interior painting in Temecula.',
      'text'       => 'Temecula homes take a lot of sun. A careful exterior job with the right coating system makes the difference. We also paint interiors, cabinets and install epoxy garage floors.',
      'sections'   => array(
        array('Exterior repaints in Temecula', '', array('/residential-painting/exterior-painting/')),
        array('Epoxy garage floors in Temecula', '', array('/epoxy-flooring/flake/', '/epoxy-flooring/')),
      ),
    ),
  );
}

/** Service cards used in city pages: [label, one line = that page's H1 (BRIEF §4.2 rule)]. */
function ampro_service_cards() {
  return array(
    '/residential-painting/'                   => array('Residential Painting', 'House painting with nothing left to guess.'),
    '/residential-painting/interior-painting/' => array('Interior Painting', 'Interior painting with your home protected first.'),
    '/residential-painting/exterior-painting/' => array('Exterior Painting', 'Exterior painting built for Inland Empire sun.'),
    '/repairs-and-prep/'                       => array('Repairs & Surface Prep', 'The repairs that make paint last.'),
    '/color-consultation/'                     => array('Color Consultation', 'Choose your colors with someone who has seen them on real walls.'),
    '/commercial-painting/'                    => array('Commercial Painting', 'A repaint your residents and tenants can plan around.'),
    '/commercial-painting/apartment-turns/'    => array('Apartment Turns', 'Units painted and ready before the next move-in.'),
    '/commercial-painting/hoa-painting/'       => array('HOA & Community Repaints', 'Phased repaints your board can approve and your residents can plan around.'),
    '/commercial-painting/property-repaints/'  => array('Commercial Property Repaints', 'Commercial repaints scheduled around your business.'),
    '/epoxy-flooring/'                         => array('Epoxy Floors', 'Epoxy floors specified around traffic, concrete and reopening time.'),
    '/epoxy-flooring/flake/'                   => array('Flake', 'Flake epoxy floors: textured, forgiving and easy to keep clean.'),
  );
}

/** Site map (BRIEF §3). Paths are relative to the home URL. */
function ampro_nav() {
  $commercial = array(
    array('label' => 'Apartment Turns', 'path' => '/commercial-painting/apartment-turns/'),
    array('label' => 'HOA & Community Repaints', 'path' => '/commercial-painting/hoa-painting/'),
    array('label' => 'Commercial Property Repaints', 'path' => '/commercial-painting/property-repaints/'),
  );
  if (ampro_confirmed('vendor_packet')) {
    $commercial[] = array('label' => 'Vendor Packet', 'path' => '/commercial-painting/vendor-packet/');
  }

  return array(
    array('label' => 'Residential', 'path' => '/residential-painting/', 'children' => array(
      array('label' => 'Interior Painting', 'path' => '/residential-painting/interior-painting/'),
      array('label' => 'Exterior Painting', 'path' => '/residential-painting/exterior-painting/'),
      array('label' => 'Cabinet & Stair Rail Painting', 'path' => '/residential-painting/cabinet-painting/'),
      array('label' => 'Repairs & Surface Prep', 'path' => '/repairs-and-prep/'),
      array('label' => 'Color Consultation', 'path' => '/color-consultation/'),
    )),
    array('label' => 'Commercial', 'path' => '/commercial-painting/', 'children' => $commercial),
    array('label' => 'Epoxy Floors', 'path' => '/epoxy-flooring/', 'children' => array(
      array('label' => 'Flake', 'path' => '/epoxy-flooring/flake/'),
      array('label' => 'Quartz', 'path' => '/epoxy-flooring/quartz/'),
      array('label' => 'Metallic', 'path' => '/epoxy-flooring/metallic/'),
      array('label' => 'Solid Color', 'path' => '/epoxy-flooring/solid-color/'),
      array('label' => 'Tell Us About Your Floor', 'path' => '/epoxy-flooring/#floor-form'),
    )),
    array('label' => 'Projects', 'path' => '/projects/'),
    array('label' => 'About', 'path' => '/about/'),
    array('label' => 'Contact', 'path' => '/contact/'),
  );
}

/** The four paths (BRIEF §4.0 "Path chips"). */
function ampro_paths() {
  return array(
    array('key' => 'home', 'tone' => 'brand', 'title' => 'I own a home', 'text' => 'Interior, exterior, cabinets and repairs. Free in-home estimate and color consultation.', 'path' => '/residential-painting/'),
    array('key' => 'property', 'tone' => 'brand-2', 'title' => 'I manage a property', 'text' => 'Apartment turns, common areas and phased HOA repaints with a documented handoff.', 'path' => '/commercial-painting/'),
    array('key' => 'business', 'tone' => 'ink', 'title' => 'I run a business', 'text' => 'Offices, retail and warehouse repaints scheduled around your hours.', 'path' => '/commercial-painting/property-repaints/'),
    array('key' => 'epoxy', 'tone' => 'action', 'title' => 'I need an epoxy floor', 'text' => 'Flake, quartz, metallic and solid color systems for garages and commercial spaces.', 'path' => '/epoxy-flooring/'),
  );
}

/** "How we work" — the five steps (BRIEF §4.1). [title, text, photo note for editors] */
function ampro_steps() {
  return array(
    array('Walk-through', 'We visit, measure and look at the surfaces with you. Free.', 'walk-through con el cliente'),
    array('Written scope', 'Your estimate lists prep, repairs, products, colors and what is not included.', 'estimado escrito / hoja de alcance'),
    array('Prep & protect', 'Floors, furniture, fixtures and plants are covered before any paint is opened.', 'muebles y pisos cubiertos'),
    array('Paint', 'Our crew applies the system in the scope. No surprises, no swapped products.', 'cuadrilla pintando'),
    array('Walk & sign-off', 'We walk the finished work with you, fix the punch list and hand it back clean.', 'recorrido final y firma'),
  );
}

/**
 * Epoxy systems (BRIEF §4.1 swatches, §4.12a–d). 'tx' is the sample texture class in src/index.css,
 * 'option' the value of the "System of interest" field of form B.
 * No lifespan or cure times until the client sends the manufacturer's data sheet (BRIEF §1).
 */
function ampro_epoxy_systems() {
  return array(
    'flake' => array(
      'tx' => 'flake', 'name' => 'Flake', 'option' => 'Flake', 'path' => '/epoxy-flooring/flake/',
      'short' => 'Decorative chips, textured and forgiving.',
      'meta_title' => 'Flake Epoxy Garage Floors in Riverside County | AM PRO',
      'h1' => 'Flake epoxy floors: textured, forgiving and easy to keep clean.',
      'text' => 'Colored vinyl flakes are broadcast into the base coat and sealed with a clear top coat. The texture hides dust and small imperfections, adds grip and comes in dozens of blends. It is the most popular choice for garages.',
      'ideal' => array('Garages', 'Laundry rooms', 'Patios', 'Porches', 'Showrooms'),
    ),
    'quartz' => array(
      'tx' => 'quartz', 'name' => 'Quartz', 'option' => 'Quartz', 'path' => '/epoxy-flooring/quartz/',
      'short' => 'Colored quartz broadcast for a dense, durable surface.',
      'meta_title' => 'Quartz Epoxy Floors in Riverside County | AM PRO Painting',
      'h1' => 'Quartz epoxy floors for areas that work hard.',
      'text' => 'Colored quartz granules are broadcast into the resin and sealed for a dense, textured surface. A good fit where you want a decorative look with extra grip.',
      'ideal' => array('Commercial kitchens', 'Restrooms', 'Storefronts', 'Pool decks', 'Walkways'),
    ),
    'metallic' => array(
      'tx' => 'metal', 'name' => 'Metallic', 'option' => 'Metallic', 'path' => '/epoxy-flooring/metallic/',
      'short' => 'A poured, flowing finish for showrooms and living spaces.',
      'meta_title' => 'Metallic Epoxy Floors in Riverside County | AM PRO Painting',
      'h1' => 'Metallic epoxy floors with a finish no two rooms share.',
      'text' => 'Metallic pigments are worked into a poured resin to create depth and movement. Each floor is one of a kind.',
      'ideal' => array('Showrooms', 'Offices', 'Living spaces', 'Garages that double as display space'),
    ),
    'solid-color' => array(
      'tx' => 'solid', 'name' => 'Solid Color', 'option' => 'Solid color', 'path' => '/epoxy-flooring/solid-color/',
      'short' => 'One clean color, two coats, easy to maintain.',
      'meta_title' => 'Solid Color Epoxy Floors in Riverside County | AM PRO',
      'h1' => 'Solid color epoxy: one clean color, easy to maintain.',
      'text' => 'A double-layer, single-color coating that brightens the space and cleans easily. A practical option for work areas and storage.',
      'ideal' => array('Warehouses', 'Storage rooms', 'Workshops', 'Garages'),
    ),
  );
}

/** "Our floor process" (BRIEF §4.12). Step 1 waits for the moisture-test confirmation. */
function ampro_epoxy_process() {
  $steps = array();
  if (ampro_confirmed('moisture_test')) {
    $steps[] = 'Inspect the concrete and check for moisture and cracks';
  }
  return array_merge($steps, array(
    'Grind or prepare the surface so the coating bonds',
    'Repair cracks and pits',
    'Apply base coat and broadcast or pour the finish',
    'Apply the top coat',
    'Walk the floor with you and give care instructions',
  ));
}

/** FAQ (BRIEF §4.15). Items that need a confirmation are dropped until it arrives. */
function ampro_faqs($numbers = null) {
  $faq = array(
    1  => array('q' => 'Are your estimates really free?', 'a' => 'Yes. We visit, look at the surfaces and send a written estimate at no cost and with no obligation.'),
    2  => array('q' => 'What does the written estimate include?', 'a' => 'The areas and surfaces, the prep and repairs, the products, colors and sheens, what is not included, and the price. If anything changes during the job, we ask for your written approval first.'),
    3  => array('q' => 'Do I need to move my furniture?', 'a' => 'No. We move furniture to the center of the room and cover it. We ask you to put away small valuables and fragile items.'),
    4  => array('q' => 'Are you licensed and insured?', 'a' => 'AM PRO Painting holds California CSLB license #1073940 and is licensed and bonded.' . (ampro_confirmed('coi') ? ' Our crews are covered by general liability and workers\' compensation insurance, and we can send a certificate of insurance on request.' : '')),
    5  => array('q' => 'Do you offer a warranty?', 'a' => 'Yes. Our painting work carries a 2-year written warranty. The terms are included with your estimate.', 'confirm' => 'warranty'),
    6  => array('q' => 'Do you repair drywall and wood before painting?', 'a' => 'Yes. Drywall patches and texture matching, minor wood rot on trim and fascia, and hairline stucco cracks are listed in your scope as separate items.'),
    7  => array('q' => 'Can you help me choose colors?', 'a' => 'Yes. We offer a free in-home color consultation and can match an existing color.'),
    8  => array('q' => 'My HOA has approved colors. Can you work with that?', 'a' => 'Yes. Send us the approved palette or the approval letter, and we will follow it.'),
    9  => array('q' => 'Can you paint kitchen cabinets?', 'a' => 'Yes. We remove doors and hardware, clean, sand and prime, and finish with a durable cabinet-grade coating.'),
    10 => array('q' => 'Do you remove wallpaper?', 'a' => 'Yes. We remove the paper and glue, repair the wall and prepare it for paint.'),
    11 => array('q' => 'Do you work with property managers and HOAs?', 'a' => 'Yes. We paint apartment turns, common areas and phased exterior repaints, with a written scope, a phase schedule and a sign-off for each phase.'),
    12 => array('q' => 'Can you work while residents or tenants are on site?', 'a' => 'Yes. We plan access, notice and safe walkways with your team before we start.'),
    13 => array('q' => 'Can you send a W-9 and certificate of insurance?', 'a' => 'Yes. Ask for our vendor packet.', 'confirm' => 'vendor_packet'),
    14 => array('q' => 'What areas do you cover for commercial work?', 'a' => 'Riverside County first. Larger projects in nearby areas are reviewed case by case.'),
    15 => array('q' => 'Which epoxy system is best for my garage?', 'a' => 'Flake is the most popular for garages: textured, forgiving and easy to clean. We recommend the system after we look at the concrete.'),
    16 => array('q' => 'Do you install epoxy in commercial spaces?', 'a' => 'Yes. Tell us the type of space, the traffic, the cleaning routine and when it has to reopen, and we will recommend a system.'),
    17 => array('q' => 'Do you speak Spanish?', 'a' => 'Yes. Sí, hablamos español. Call (951) 564-9466.', 'confirm' => 'spanish'),
    18 => array('q' => 'Is lead paint a concern in older homes?', 'a' => 'Homes built before 1978 may have lead-based paint. We follow EPA lead-safe work practices on those projects.', 'confirm' => 'rrp'),
  );

  $out = array();
  foreach ($numbers ? $numbers : array_keys($faq) as $n) {
    if (!isset($faq[$n])) continue;
    if (!empty($faq[$n]['confirm']) && !ampro_confirmed($faq[$n]['confirm'])) continue;
    $out[$n] = $faq[$n];
  }
  return $out;
}

/**
 * Data passed to React as window.amproData (Navbar, Footer, ContactForm, Chatbot).
 */
function ampro_js_data() {
  $b = ampro_business();
  $link = function ($item) {
    $item['url'] = ampro_url($item['path']);
    if (!empty($item['children'])) {
      foreach ($item['children'] as $i => $child) {
        $item['children'][$i]['url'] = ampro_url($child['path']);
      }
    }
    return $item;
  };

  return array(
    'home'       => home_url('/'),
    'isFront'    => is_front_page(),
    'isDev'      => ampro_dev(),
    'name'       => $b['name'],
    'legalName'  => $b['legal_name'] ? $b['legal_name'] : $b['name'],
    'license'    => $b['license'],
    'phone'      => $b['phone'],
    'office'     => $b['office'],
    'email'      => $b['email'],
    'address'    => $b['address'],
    'mapsUrl'    => $b['maps_url'],
    'hours'      => $b['hours'],
    'socials'    => $b['socials'],
    'nav'        => array_map($link, ampro_nav()),
    'paths'      => array_map($link, ampro_paths()),
    'confirmed'  => array(
      'spanish'      => ampro_confirmed('spanish'),
      'coi'          => ampro_confirmed('coi'),
      'warranty'     => ampro_confirmed('warranty'),
      'vendorPacket' => ampro_confirmed('vendor_packet'),
    ),
    'links'      => array(
      'estimate'     => ampro_url('/free-estimate/'),
      'thankYou'     => ampro_url('/thank-you/'),
      'privacy'      => ampro_url('/privacy-policy/'),
      'terms'        => ampro_url('/terms/'),
      'serviceAreas' => ampro_url('/service-areas/'),
      'vendorPacket' => ampro_url('/commercial-painting/vendor-packet/'),
      'credit'       => 'https://828marketingsolutions.com',
    ),
    'faq'        => array_values(ampro_faqs()),
    'cities'     => array_map(function ($c) { return $c['name']; }, ampro_cities()),
    // Forms send through EmailJS + reCAPTCHA v3 (BRIEF §5.2). Fill these in wp-config.php.
    'forms'      => array(
      'emailjs' => array(
        'publicKey'      => defined('AMPRO_EMAILJS_PUBLIC_KEY') ? AMPRO_EMAILJS_PUBLIC_KEY : '',
        'serviceId'      => defined('AMPRO_EMAILJS_SERVICE_ID') ? AMPRO_EMAILJS_SERVICE_ID : '',
        'templateLead'   => defined('AMPRO_EMAILJS_TEMPLATE_LEAD') ? AMPRO_EMAILJS_TEMPLATE_LEAD : '',
        'templateClient' => defined('AMPRO_EMAILJS_TEMPLATE_CLIENT') ? AMPRO_EMAILJS_TEMPLATE_CLIENT : '',
      ),
      'recaptchaKey' => defined('AMPRO_RECAPTCHA_SITE_KEY') ? AMPRO_RECAPTCHA_SITE_KEY : '',
    ),
  );
}
