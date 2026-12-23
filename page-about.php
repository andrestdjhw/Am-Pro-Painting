<?php
/**
 * About — /about/ (BRIEF §4.18).
 * Copy is literal. Pending items: Antonio's years as a subcontractor (ampro_business()['years_painting']),
 * insured crews ('coi' flag → "Responsibility"), photos of Antonio, Brenda and the crew.
 */

get_header();

$b   = ampro_business();
$dev = ampro_dev();

// "Antonio spent [CONFIRMAR: X] years…": without the number the placeholder is simply left out (BRIEF §1:
// no invented years). TODO: [CONFIRMAR: X] fill 'years_painting' in inc/site-data.php.
$years = $b['years_painting'] ? $b['years_painting'] . ' ' : '';
$story = sprintf(
  'AM PRO stands for Antonio Martínez. Antonio spent %syears painting for other contractors as a subcontractor, doing the work and seeing how projects were run. In 2020 he started AM PRO Painting with his family, and in 2021 the company received its California contractor license, #%s.',
  $years,
  $b['license']
);

// Monogram card over the hero photo: "AM" = Antonio Martínez (from the copy above).
ob_start(); ?>
<div class="absolute right-4 bottom-4 rounded-2xl bg-ink p-6 text-white shadow-[0_30px_60px_-30px_rgba(0,0,0,.55)] md:-left-12 md:right-auto md:bottom-12 md:p-8" aria-hidden="true">
  <span class="block font-display text-[88px] leading-[.8] font-extrabold tracking-[-.04em] md:text-[120px]">AM</span>
  <span class="mt-4 block border-t border-white/20 pt-3 text-sm font-bold tracking-[.12em] text-tint uppercase">Antonio Martínez</span>
</div>
<?php
$overlay = ob_get_clean();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'About',
  'title'   => "A painter's company, started by a painter.",
  'intro'   => $story,
  'photo'   => 'Foto: Antonio y Brenda en una obra (PENDIENTE)',
  // TODO: [CONFIRMAR] alt text for the real photo (the brief gives none for this page).
  'overlay' => $overlay,
));
if ($dev && !$years) {
  echo '<div class="wrap pt-6">';
  ampro_dev_note('Falta confirmar cuántos años pintó Antonio como subcontratista ([CONFIRMAR: X]). Mientras tanto la frase va sin número.');
  echo '</div>';
}

$values = array();
if (ampro_confirmed('coi')) {
  $values[] = array('Responsibility.', 'Every crew member is insured, so you and your property are protected.');
}
$values[] = array('Honesty.', 'The scope is in writing. If something changes, you approve it before we do it.');
$values[] = array('Commitment.', 'We walk the finished work with you and fix the punch list before we call it done.');
?>

<!-- ===== Today ===== -->
<section class="py-[72px] md:py-[130px]">
  <div class="wrap grid gap-10 lg:grid-cols-[1fr_340px] lg:items-end lg:gap-20">
    <p class="font-display text-[28px] leading-[1.2] font-bold md:text-[clamp(32px,3.4vw,52px)]">Today AM PRO paints homes, apartment communities and commercial properties across Riverside County from our base in Perris. <span class="text-muted">The goal has not changed since the first job: do what we promised, protect the client's property and leave them happy with the result.</span></p>
    <ul class="trust grid gap-3 text-[15px] font-bold">
      <?php foreach (array('Family-owned since 2020', 'CSLB Lic. #' . $b['license'], 'Licensed & Bonded') as $chip) : ?>
        <li class="flex items-center gap-3 rounded-[14px] border border-line px-5 py-4">
          <span class="grid size-6 flex-none place-items-center rounded-full bg-ink text-white"><?php echo ampro_icon('check', 'size-3.5'); ?></span>
          <?php echo esc_html($chip); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ===== What we hold ourselves to ===== -->
<section class="bg-ink py-[72px] text-white md:py-[120px]">
  <div class="wrap">
    <h2 class="h2-xl mb-12 max-w-[760px] md:mb-16">What we hold ourselves to</h2>
    <?php if ($dev && !ampro_confirmed('coi')) : ?>
      <?php ampro_dev_note('"Responsibility" (cuadrillas aseguradas) oculto hasta confirmar el COI.'); ?>
    <?php endif; ?>
    <div class="pts grid gap-px overflow-hidden rounded-[18px] bg-white/15 <?php echo count($values) === 3 ? 'md:grid-cols-3' : 'md:grid-cols-2'; ?>">
      <?php foreach ($values as $i => $v) : ?>
        <div class="group relative bg-ink p-8 transition-colors duration-500 hover:bg-brand md:p-12">
          <span class="font-display text-sm font-extrabold text-white/40"><?php printf('%02d', $i + 1); ?></span>
          <h3 class="mt-10 font-display text-[40px] leading-none font-extrabold md:mt-16 md:text-[56px]"><?php echo esc_html($v[0]); ?></h3>
          <p class="mt-5 max-w-[420px] text-lg text-white/70"><?php echo esc_html($v[1]); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== The people ===== -->
<?php /* TODO: [PENDIENTE: foto de Antonio y Brenda, foto del equipo con uniforme]. Editors only until then. */ ?>
<?php if ($dev) : ?>
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <h2 class="h2-xl mb-10 md:mb-14">The people</h2>
    <div class="grid gap-4 md:grid-cols-[1fr_1.4fr] md:gap-5">
      <?php ampro_ph('Foto: Antonio y Brenda', 'aspect-[4/5] w-full rounded-[18px]'); ?>
      <?php ampro_ph('Foto: el equipo con uniforme', 'aspect-[4/5] w-full rounded-[18px] md:aspect-auto md:h-full'); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
get_template_part('template-parts/brands');
get_template_part('template-parts/reviews');
get_template_part('template-parts/cta-band');

get_footer();
