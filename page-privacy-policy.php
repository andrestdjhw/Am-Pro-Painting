<?php
/**
 * Privacy Policy — /privacy-policy/ (BRIEF §5.8, draft reviewed by 828 legal). noindex.
 * {Nombre legal} → ampro_business()['legal_name'] (pending); {correo} → business email.
 */

get_header();

$b     = ampro_business();
$legal = $b['legal_name'];
$mail  = '<a href="mailto:' . esc_attr($b['email']) . '" class="font-bold text-ink underline">' . esc_html($b['email']) . '</a>';
$tel   = ampro_tel_link('phone', 'privacy', 'font-bold text-ink underline', null, true);

// TODO: [CONFIRMAR nombre legal]. Without it the sentence names the brand only (no invented legal name).
$intro = $legal
  ? esc_html($legal) . ' ("AM PRO Painting," "we") operates ampropaintinginc.com.'
  : 'AM PRO Painting ("we") operates ampropaintinginc.com.';

get_template_part('template-parts/legal', null, array(
  'title'    => 'Privacy Policy',
  'intro'    => $intro,
  'sections' => array(
    array('What we collect', 'Information you give us in forms, the chatbot or by phone (name, phone, email, city, project details and photos), and basic usage data collected through cookies and Google Analytics.'),
    array('How we use it', 'To respond to your request, schedule visits, prepare estimates, provide our services and improve our website.'),
    array('What we do not do', 'We do not sell your personal information.'),
    array('Sharing', 'With service providers that help us run the site and communications (for example, email delivery and analytics), only for those purposes.'),
    array('Your California rights', 'You may request access to or deletion of your personal information by emailing ' . $mail . ' or calling ' . $tel . '.'),
    array('Cookies', 'You can manage cookies in <a href="#cookie-settings" class="font-bold text-ink underline">Cookie Settings</a> at the bottom of any page.'),
    array('reCAPTCHA', 'This site uses Google reCAPTCHA; Google\'s <a href="https://policies.google.com/privacy" class="font-bold text-ink underline" target="_blank" rel="noopener">Privacy Policy</a> and <a href="https://policies.google.com/terms" class="font-bold text-ink underline" target="_blank" rel="noopener">Terms</a> apply.'),
    array('Contact', esc_html($legal ? $legal : $b['name']) . ', ' . esc_html($b['address']['street'] . ', ' . $b['address']['city'] . ', ' . $b['address']['region'] . ' ' . $b['address']['zip']) . '.'),
  ),
));

get_footer();
