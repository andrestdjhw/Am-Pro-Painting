<?php
/**
 * Repairs & Surface Prep — /repairs-and-prep/ (BRIEF §4.6).
 * One page, one anchored H2 per service (BRIEF §3: /repairs-and-prep/#drywall-repair…).
 */

add_action('wp_head', function () {
  ampro_service_schema('Repairs & Surface Prep', 'Drywall and texture repair, wallpaper removal, wood rot fixes, power washing, stucco repair and wood staining in Riverside County. Licensed painters.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'The repairs that make paint last.',
  'intro'   => 'Paint only looks as good as the surface under it. These services can be part of a painting project or booked on their own.',
  'photo'   => 'Foto: parche de drywall con textura igualada, antes de pintar',
  // TODO: [CONFIRMAR] alt text for the real hero photo (the brief gives none for this page).
));

// [anchor, H2, text, editor photo note]
$services = array(
  array('drywall-repair', 'Drywall repair & texture matching', 'Holes, cracks, water-damage patches and corner bead. We match the existing texture (orange peel, knockdown or smooth) so the repair disappears under paint.', 'Foto: reparación de drywall terminada'),
  array('wallpaper-removal', 'Wallpaper removal', 'We remove the paper and the glue, repair the wall underneath and prepare it for paint. No shortcuts that leave ridges or residue.', 'Foto: pared después de quitar el papel tapiz'),
  array('wood-rot', 'Minor carpentry & wood rot repair', 'Rotted fascia, trim, window sills and door frames cut out and replaced before painting, so the new paint does not cover a soft spot.', 'Foto: fascia reemplazada antes de pintar'),
  array('power-washing', 'Power washing & stucco repair', 'Exterior surfaces washed to remove dirt and chalking. Hairline stucco cracks filled and blended before the coating goes on.', 'Foto: lavado a presión de un exterior de stucco'),
  array('wood-staining', 'Wood staining', 'Doors, fences, pergolas, decks and rails stained or sealed to bring back the wood and protect it from sun.', 'Foto: pérgola o cerca recién teñida'),
);
?>

<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[280px_1fr] lg:gap-20">

    <!-- Index: sticky on desktop, horizontal scroll on mobile. Active link set by src/lib/scrollSpy.js. -->
    <nav class="spy -mx-5 overflow-x-auto px-5 lg:sticky lg:top-28 lg:mx-0 lg:self-start lg:overflow-visible lg:px-0" aria-label="Repairs & Surface Prep" data-spy>
      <ol class="flex gap-2 lg:flex-col lg:gap-1">
        <?php foreach ($services as $i => $s) : ?>
          <li class="flex-none">
            <a href="#<?php echo esc_attr($s[0]); ?>" class="flex items-center gap-3 rounded-full border border-line px-4 py-2.5 text-[15px] font-bold whitespace-nowrap transition-colors duration-300 hover:border-ink lg:rounded-xl lg:border-transparent lg:whitespace-normal">
              <span class="n font-display text-xs text-muted"><?php printf('%02d', $i + 1); ?></span>
              <?php echo esc_html($s[1]); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>

    <div class="divide-y divide-line">
      <?php foreach ($services as $i => $s) : ?>
        <article id="<?php echo esc_attr($s[0]); ?>" class="grid scroll-mt-28 gap-8 py-12 first:pt-0 last:pb-0 md:grid-cols-[1fr_.9fr] md:gap-12 md:py-16">
          <div>
            <span class="eyebrow"><?php printf('%02d', $i + 1); ?></span>
            <h2 class="text-[32px] font-extrabold md:text-[44px]"><?php echo esc_html($s[1]); ?></h2>
            <p class="mt-5 text-lg text-muted md:text-xl"><?php echo esc_html($s[2]); ?></p>

            <?php if ($s[0] === 'drywall-repair') : ?>
              <ul class="mt-8 grid grid-cols-3 gap-3">
                <?php foreach (array('orange' => 'Orange peel', 'knock' => 'Knockdown', 'smooth' => 'Smooth') as $tx => $label) : ?>
                  <li class="group">
                    <span class="wall <?php echo esc_attr($tx); ?> block aspect-square rounded-[14px] border border-line transition-transform duration-500 group-hover:-translate-y-1" aria-hidden="true"></span>
                    <span class="mt-2 block text-sm font-bold"><?php echo esc_html($label); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
          <div class="overflow-hidden rounded-[18px]">
            <?php ampro_ph($s[3], 'aspect-[4/3] w-full rounded-[18px]'); ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== Not sure what your walls need? ===== -->
<section class="bg-surface py-[72px] md:py-[110px]">
  <div class="wrap grid items-end gap-8 lg:grid-cols-[1.3fr_auto] lg:gap-20">
    <div>
      <h2 class="h2-xl max-w-[760px]">Not sure what your walls need?</h2>
      <p class="mt-6 max-w-[640px] text-lg text-muted md:text-xl">We will look at it during the free estimate and list each repair separately, so you can see what is needed now and what can wait.</p>
    </div>
    <a href="<?php echo esc_url(ampro_url('/free-estimate/')); ?>" class="btn btn-action self-start lg:self-end" data-path="home">Get a Free Estimate <span class="arr">→</span></a>
  </div>
</section>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(6, 10)));
get_template_part('template-parts/cta-band');

get_footer();
