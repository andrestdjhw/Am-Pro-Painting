<?php
/**
 * Cabinet & Stair Rail Painting — /residential-painting/cabinet-painting/ (BRIEF §4.5).
 */

add_action('wp_head', function () {
  ampro_service_schema('Cabinet & Stair Rail Painting', 'Refresh kitchen and bathroom cabinets and stair rails without replacing them. Careful prep, durable finishes and a free estimate in Perris and nearby.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'New-looking cabinets and stair rails, without the remodel.',
  'intro'   => 'Painting cabinets and rails is detail work. Doors and hardware come off, every surface is cleaned and sanded, and the finish goes on in thin, even coats so it holds up to daily use.',
  'photo'   => 'Foto: gabinetes de cocina terminados',
  'alt'     => 'Kitchen cabinets painted by AM PRO Painting in Riverside County',
));

$steps = array(
  'Remove doors, drawers and hardware; label everything.',
  'Degrease and clean all surfaces.',
  'Sand and fill dents and gaps.',
  'Prime with a bonding primer.',
  'Apply a hard, cabinet-grade finish.',
  'Reinstall doors and hardware and adjust.',
);
?>

<!-- ===== 01 How we paint cabinets ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">01</span>
    <h2 class="h2-xl mb-10 md:mb-14">How we paint cabinets</h2>
    <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
      <?php foreach ($steps as $i => $step) : ?>
        <li class="proj group relative flex min-h-[220px] flex-col justify-between overflow-hidden rounded-[18px] border border-line bg-white p-7 transition-colors duration-300 hover:border-ink md:min-h-[260px]">
          <span class="font-display text-[72px] leading-none font-extrabold text-line transition-colors duration-300 group-hover:text-ink md:text-[96px]"><?php printf('%02d', $i + 1); ?></span>
          <p class="mt-6 text-xl leading-snug font-semibold"><?php echo esc_html($step); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ===== 02 Stair rails and banisters ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid items-center gap-10 lg:grid-cols-2 lg:gap-20">
    <div>
      <span class="eyebrow">02</span>
      <h2 class="h2-xl">Stair rails and banisters</h2>
      <p class="mt-6 max-w-[560px] text-lg text-muted md:text-xl">Wood rails, spindles and newel posts sanded and painted or stained. Wrought-iron rails cleaned and repainted. We protect the stairs and walls around them.</p>
    </div>
    <?php ampro_ph('Foto: barandal de escalera terminado', 'aspect-[4/3] w-full rounded-[18px]'); ?>
  </div>
</section>

<!-- ===== 03 Staining instead of paint? ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <a href="<?php echo esc_url(ampro_url('/repairs-and-prep/#wood-staining')); ?>" class="group grid items-center gap-8 rounded-[18px] border border-line p-7 transition-colors duration-300 hover:border-ink md:grid-cols-[1fr_auto] md:p-12">
      <div>
        <span class="eyebrow">03</span>
        <h2 class="text-[32px] font-extrabold md:text-[44px]">Staining instead of paint?</h2>
        <p class="mt-4 max-w-[720px] text-lg text-muted">If you want to keep the wood grain, we also offer wood staining. Ask about it during your estimate.</p>
      </div>
      <span class="grid size-16 place-items-center rounded-full border-[1.5px] border-line transition-[background-color,color,border-color,rotate] duration-300 group-hover:-rotate-45 group-hover:border-action group-hover:bg-action group-hover:text-on-action"><?php echo ampro_icon('arrow', 'size-6'); ?></span>
    </a>
  </div>
</section>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(3, 9), 'class' => 'bg-surface py-[72px] md:py-[120px]'));
get_template_part('template-parts/cta-band');

get_footer();
