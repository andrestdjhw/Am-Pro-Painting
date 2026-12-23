<?php
/**
 * Color Consultation — /color-consultation/ (BRIEF §4.7).
 * Primary button → /free-estimate/?type=color (form A preselects "Color consultation", §4.16).
 */

add_action('wp_head', function () {
  ampro_service_schema('Color Consultation', 'Not sure which colors to choose? Book a free in-home color consultation and color matching with AM PRO Painting in Perris and nearby cities.');
});

get_header();

$book = array('Book a Free Color Consultation', ampro_url('/free-estimate/?type=color'), 'action', 'home');

// Hero overlay: the same color under three lights (chip, screen, wall in the afternoon). Decorative only.
ob_start(); ?>
<div class="absolute right-4 bottom-4 left-4 flex gap-3 rounded-2xl border border-line bg-white p-4 shadow-[0_30px_60px_-30px_rgba(0,0,0,.45)] sm:left-auto sm:w-[340px] md:-left-10 md:right-auto md:bottom-10" aria-hidden="true">
  <span class="h-28 flex-1 rounded-lg bg-brand-2"></span>
  <span class="h-28 flex-1 rounded-lg bg-brand-2 brightness-125 saturate-150"></span>
  <span class="daylight h-28 flex-[1.6] rounded-lg bg-brand-2"></span>
</div>
<?php
$overlay = ob_get_clean();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'Choose your colors with someone who has seen them on real walls.',
  'intro'   => 'Colors look different on a chip, on a screen and on your wall at 4 p.m. Our free in-home consultation helps you pick colors and sheens that work with your light, your floors and your HOA rules.',
  'buttons' => array($book),
  'photo'   => 'Foto: muestras de color sobre una pared, con luz natural',
  // TODO: [CONFIRMAR] alt text for the real hero photo (the brief gives none for this page).
  'overlay' => $overlay,
));
?>

<!-- ===== 01 What happens in the consultation ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">01</span>
      <h2 class="h2-xl">What happens in the consultation</h2>
      <a href="<?php echo esc_url($book[1]); ?>" class="btn btn-action mt-8 hidden lg:inline-flex" data-path="home"><?php echo esc_html($book[0]); ?> <span class="arr">→</span></a>
    </div>
    <div>
      <?php get_template_part('template-parts/steps', null, array('items' => array(
        'We look at the rooms or the exterior in daylight',
        'We bring physical color samples',
        'We check HOA requirements if you have them',
        'We match an existing color if you need to touch up or extend it',
        'You leave with the color names and sheen for each area, written into your estimate',
      ))); ?>
      <a href="<?php echo esc_url($book[1]); ?>" class="btn btn-action mt-10 lg:hidden" data-path="home"><?php echo esc_html($book[0]); ?> <span class="arr">→</span></a>
    </div>
  </div>
</section>

<!-- ===== Real samples on real walls (photos pending) ===== -->
<?php /* TODO: [PENDIENTE: fotos reales de muestras en pared / consulta en casa]. Editors only until then. */ ?>
<?php if (ampro_dev()) : ?>
<section class="bg-surface py-[72px] md:py-[100px]">
  <div class="wrap grid gap-4 sm:grid-cols-3">
    <?php ampro_ph('Foto: muestras físicas sobre la pared', 'aspect-[4/5] w-full rounded-[18px]'); ?>
    <?php ampro_ph('Foto: revisión de colores con el cliente', 'aspect-[4/5] w-full rounded-[18px] sm:mt-12'); ?>
    <?php ampro_ph('Foto: exterior con colores aprobados por HOA', 'aspect-[4/5] w-full rounded-[18px]'); ?>
  </div>
</section>
<?php endif; ?>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(7)));
get_template_part('template-parts/cta-band');

get_footer();
