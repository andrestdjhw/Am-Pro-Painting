<?php
/**
 * HOA & Community Repaints — /commercial-painting/hoa-painting/ (BRIEF §4.10).
 */

add_action('wp_head', function () {
  ampro_service_schema('HOA & Community Repaints', 'Phased exterior repaints for HOAs and communities in Riverside County. Board-ready proposals, resident notice planning and a closeout record per area.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Commercial painting',
  'title'   => 'Phased repaints your board can approve and your residents can plan around.',
  'intro'   => 'HOA projects run on budgets, board meetings and resident notice. We build the proposal around your calendar: phases by building or area, who notifies residents and when, controlled access and a closeout record for each phase.',
  'buttons' => array(array('Request a Site Walk', ampro_url('/free-estimate/?path=property'), 'action', 'property')),
  'photo'   => 'Foto: comunidad HOA repintada por fases',
  'alt'     => 'HOA community buildings repainted in phases by AM PRO Painting in Riverside County',
));

$steps = array(
  'Site walk with the manager and, if you want, a board member.',
  'Proposal by phase, with products, colors and exclusions, ready to present to the board.',
  'Resident notice schedule agreed with management.',
  'Work by building or area, with daily cleanup and safe walkways.',
  'Walk-through and written closeout for each phase.',
);

$community = array('Building exteriors', 'Perimeter and block walls', 'Gates, railings and wrought iron', 'Carports and garages', 'Pool areas and clubhouse interiors');
if (ampro_confirmed('curbs')) {
  $community[] = 'Curbs and parking-lot markings';
}
?>

<!-- ===== 01 How an HOA repaint works with us (horizontal phase line) ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">01</span>
    <h2 class="h2-xl mb-12 max-w-[900px] md:mb-16">How an HOA repaint works with us</h2>
    <?php // ".steps .fill" + ".step.on .num": the line fills and each number lights up (motion #6). ?>
    <div class="steps relative">
      <span class="absolute top-[22px] right-[10%] left-[10%] hidden h-0.5 bg-line md:block" aria-hidden="true"><i class="fill block h-full w-full bg-action"></i></span>
      <ol class="relative grid gap-8 md:grid-cols-5 md:gap-6">
      <?php foreach ($steps as $i => $step) : ?>
        <li class="step relative flex gap-5 md:flex-col md:items-center md:text-center">
          <span class="num relative grid size-11 flex-none place-items-center rounded-full border-2 border-line bg-white font-display text-[15px] font-extrabold text-muted"><?php printf('%02d', $i + 1); ?></span>
          <p class="pt-2 text-[17px] leading-snug md:pt-0 md:text-lg"><?php echo esc_html($step); ?></p>
        </li>
      <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<!-- ===== 02 What we paint in communities ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
    <?php ampro_ph('Foto: áreas comunes / alberca / bardas de la comunidad', 'aspect-[4/3] w-full rounded-[18px]'); ?>
    <div>
      <span class="eyebrow">02</span>
      <h2 class="h2-xl mb-8">What we paint in communities</h2>
      <?php get_template_part('template-parts/checklist', null, array('items' => $community, 'class' => 'gap-y-4')); ?>
      <a href="<?php echo esc_url(ampro_url('/free-estimate/?path=property')); ?>" class="btn btn-action mt-10" data-path="property">Request a Site Walk <span class="arr">→</span></a>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(12, 13, 14)));
get_template_part('template-parts/cta-band', null, array('variant' => 'commercial'));

get_footer();
