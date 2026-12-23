<?php
/**
 * Exterior Painting — /residential-painting/exterior-painting/ (BRIEF §4.4).
 */

add_action('wp_head', function () {
  ampro_service_schema('Exterior Painting', 'Stucco, siding, trim and fascia painted for the Inland Empire sun. Power washing, crack and wood rot repair included in your written scope.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'Exterior painting built for Inland Empire sun.',
  'intro'   => 'Heat and sun are hard on paint here. A lasting exterior job starts with prep: washing, scraping, repairing and priming. We put every step in writing, then protect your landscaping, windows and driveway while we work.',
  'photo'   => 'Foto: casa de dos pisos de stucco repintada',
  // TODO: [ajustar ciudad a la foto real]
  'alt'     => 'Two-story stucco home exterior repainted by AM PRO Painting in Menifee',
));

$tones = array('bg-brand', 'bg-brand-2', 'bg-ink', 'bg-action', 'bg-brand-2', 'bg-brand');
?>

<!-- ===== 01 Our exterior prep, step by step ===== -->
<section class="bg-ink py-[72px] text-white md:py-[120px]">
  <div class="wrap grid gap-12 lg:grid-cols-2 lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow text-tint">01</span>
      <h2 class="h2-xl">Our exterior prep, step by step</h2>
      <?php ampro_ph('Foto: lavado a presión / grieta de stucco reparada', 'mt-10 hidden aspect-[4/3] w-full rounded-[18px] lg:block', true); ?>
    </div>
    <?php get_template_part('template-parts/steps', null, array('dark' => true, 'items' => array(
      'Power wash to remove dirt, chalking and loose paint.',
      'Scrape and sand failing areas; prime bare spots.',
      'Repair hairline stucco cracks and minor wood rot on fascia and trim.',
      'Caulk gaps around windows, doors and trim.',
      'Mask windows, fixtures and plants; cover walkways and driveway.',
      'Apply the coating system listed in your scope.',
      'Walk the house with you and finish the punch list.',
    ))); ?>
  </div>
</section>

<!-- ===== 02 Surfaces we paint (paint-chip cards) ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">02</span>
    <h2 class="h2-xl mb-10 md:mb-14">Surfaces we paint</h2>
    <div class="chips grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6 lg:gap-4">
      <?php foreach (array('Stucco', 'Wood and fiber cement siding', 'Fascia, eaves and trim', 'Garage and entry doors', 'Block walls and fences', 'Railings and wrought iron') as $i => $surface) : ?>
        <div class="chip flex flex-col overflow-hidden rounded-(--radius-chip) border border-line bg-white">
          <span class="band block h-16 <?php echo esc_attr($tones[$i]); ?>"></span>
          <span class="flex min-h-[96px] items-end p-4 font-display text-lg leading-tight font-bold md:text-xl"><?php echo esc_html($surface); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== 03 HOA colors? We check first. ===== -->
<section class="pb-[72px] md:pb-[120px]">
  <div class="wrap">
    <div class="grid items-center gap-8 rounded-[18px] bg-surface p-7 md:grid-cols-[auto_1fr] md:gap-12 md:p-12">
      <span class="grid size-20 place-items-center rounded-2xl bg-brand text-white md:size-24">
        <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
      </span>
      <div>
        <span class="eyebrow">03</span>
        <h2 class="text-[32px] font-extrabold md:text-[44px]">HOA colors? We check first.</h2>
        <p class="mt-4 max-w-[760px] text-lg text-muted">Many Riverside County communities require approved colors. Send us your HOA's color list or approval letter and we will match it, or help you prepare the color request.</p>
      </div>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/projects', null, array('types' => array('Exterior'), 'slots' => array('Exterior · Menifee', 'Exterior · Temecula', 'Exterior · Perris', 'Exterior · Moreno Valley'), 'class' => 'bg-surface py-[72px] md:py-[120px]'));
get_template_part('template-parts/faq', null, array('numbers' => array(2, 4, 5, 8)));
get_template_part('template-parts/cta-band');

get_footer();
