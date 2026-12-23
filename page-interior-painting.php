<?php
/**
 * Interior Painting — /residential-painting/interior-painting/ (BRIEF §4.3).
 */

add_action('wp_head', function () {
  ampro_service_schema('Interior Painting', 'Walls, ceilings, trim and doors painted with full furniture and floor protection. Licensed, family-owned painters. Free in-home estimate.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'Interior painting with your home protected first.',
  'intro'   => 'Walls, ceilings, trim, doors and baseboards, one room or the whole house. We move and cover furniture, protect floors, patch and sand before we paint, and leave each room ready to use.',
  'photo'   => 'Foto: paredes y molduras pintadas en una casa de Perris',
  'alt'     => 'Interior walls and trim painted by AM PRO Painting in a Perris home',
));

$sheens = array(
  array('Flat / matte', 'Ceilings and low-traffic rooms. Hides small wall imperfections.', 0),
  array('Eggshell', 'Living rooms and bedrooms. A soft look that wipes clean.', .12),
  array('Satin', 'Kitchens, bathrooms, hallways and kids\' rooms. Easier to scrub.', .24),
  array('Semi-gloss', 'Trim, doors and cabinets. Tough and easy to clean.', .42),
);
?>

<!-- ===== 01 What is included ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">01</span>
      <h2 class="h2-xl">What is included</h2>
    </div>
    <div class="rounded-[18px] border border-line p-7 md:p-10">
      <?php get_template_part('template-parts/checklist', null, array(
        'class' => 'sm:grid-cols-2 gap-y-5',
        'items' => array('Furniture moved to the center and covered', 'Floors covered wall to wall', 'Holes, cracks and dents patched and sanded', 'Texture matched on drywall repairs', 'Caulk on trim gaps', 'Primer where the surface needs it', 'Two finish coats unless the scope says otherwise', 'Daily cleanup and a final walk-through'),
      )); ?>
    </div>
  </div>
</section>

<!-- ===== 02 Choosing the right finish: sheen from flat to semi-gloss ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">02</span>
    <h2 class="h2-xl mb-10 md:mb-14">Choosing the right finish</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
      <?php foreach ($sheens as $i => $s) : ?>
        <div class="group overflow-hidden rounded-[18px] border border-line bg-white">
          <div class="sheen relative h-48 transition-[background-position] duration-700 md:h-56" style="--gloss: <?php echo esc_attr($s[2]); ?>">
            <span class="absolute top-4 left-4 rounded-full bg-white/90 px-3 py-1 text-xs font-extrabold tracking-[.1em] text-ink"><?php printf('%02d', $i + 1); ?></span>
          </div>
          <div class="p-6">
            <h3 class="text-2xl font-extrabold"><?php echo esc_html($s[0]); ?></h3>
            <p class="mt-2 text-[15px] text-muted"><?php echo esc_html($s[1]); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="mt-8 flex items-start gap-3 text-[17px] font-semibold"><?php echo ampro_icon('check', 'size-5 mt-0.5 flex-none'); ?>The scope lists the sheen for each area, so there are no surprises when the paint goes on.</p>
  </div>
</section>

<!-- ===== 03 Living at home while we paint ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid items-center gap-10 lg:grid-cols-2 lg:gap-20">
    <?php ampro_ph('Foto: muebles cubiertos y piso protegido', 'aspect-[4/3] w-full rounded-[18px]'); ?>
    <div>
      <span class="eyebrow">03</span>
      <h2 class="h2-xl">Living at home while we paint</h2>
      <p class="mt-6 max-w-[560px] text-lg text-muted md:text-xl">We work room by room so you always have a usable space. We agree on start and finish times each day, keep the paint and supplies in one area, and tell you when a room is ready to use again.</p>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/projects', null, array('types' => array('Interior'), 'slots' => array('Interior · Perris', 'Interior · Menifee', 'Interior · Riverside', 'Interior · Temecula'), 'class' => 'bg-surface py-[72px] md:py-[120px]'));
get_template_part('template-parts/faq', null, array('numbers' => array(1, 2, 3, 6)));
get_template_part('template-parts/cta-band');

get_footer();
