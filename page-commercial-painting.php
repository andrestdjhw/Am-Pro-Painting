<?php
/**
 * Commercial Painting (hub) — /commercial-painting/ (BRIEF §4.8).
 */

add_action('wp_head', function () {
  ampro_service_schema('Commercial Painting', 'Apartment turns, HOA repaints and commercial property painting in Riverside County. Phased schedules, documented handoffs, licensed and bonded crews.');
});

get_header();

$buttons = array(array('Request a Site Walk', ampro_url('/free-estimate/?path=property'), 'action', 'property'));
if (ampro_confirmed('vendor_packet')) {
  $buttons[] = array('Get Our Vendor Packet', ampro_url('/commercial-painting/vendor-packet/'), 'ghost');
}

get_template_part('template-parts/page-hero', null, array(
  'eyebrow'      => 'For property managers, HOAs, owners & GCs',
  'title'        => 'A repaint your residents and tenants can plan around.',
  'intro'        => 'When you manage a property, the risk is not the paint. It is a missed move-in, a complaint from a resident or a phase that runs into the next one. We plan every job with a start, a handoff, a point of contact and a sign-off you can forward to the owner or the board.',
  'buttons'      => $buttons,
  'photo'        => 'Foto: edificio de departamentos o centro comercial pintado por AM PRO',
  'alt'          => 'Apartment community exterior repainted by AM PRO Painting in Riverside County',
  'overlay_part' => 'template-parts/closeout-report',
));

$take_on = array(
  array('Apartment Turns', 'Vacant units painted, touched up and handed back ready for the next lease.', '/commercial-painting/apartment-turns/', 'bg-brand'),
  array('HOA & Community Repaints', 'Buildings, walls, gates and common areas repainted in phases, with resident notice built into the schedule.', '/commercial-painting/hoa-painting/', 'bg-brand-2'),
  array('Commercial Property Repaints', 'Retail, office and warehouse interiors and exteriors, scheduled around your hours.', '/commercial-painting/property-repaints/', 'bg-ink'),
  array('Epoxy Floors', 'Showrooms, storefronts, commercial kitchens and warehouses.', '/epoxy-flooring/', 'bg-action'),
);

$includes = array(
  array('Written scope with exclusions.', 'Areas, surfaces, products, colors and what is not included.'),
  array('A phase plan.', 'Start date, sequence, access needs and expected handoff for each area.'),
  array('One point of contact.', 'One person from AM PRO answers your calls for the whole job.'),
  array('Resident and tenant coordination.', 'We agree with you who gives notice and when.'),
  array('Punch list and sign-off.', 'We walk each phase with your team and close it in writing.'),
);
if (ampro_confirmed('coi')) {
  $includes[] = array('Paperwork ready.', 'License, bond and certificate of insurance on request.');
}
?>

<!-- ===== 01 What we take on ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">01</span>
    <h2 class="h2-xl mb-10 md:mb-14">What we take on</h2>
    <div class="grid gap-4 md:grid-cols-2 md:gap-5">
      <?php foreach ($take_on as $i => $t) : ?>
        <a href="<?php echo esc_url(ampro_url($t[2])); ?>" class="proj group grid overflow-hidden rounded-[18px] border border-line bg-white transition-[border-color,translate,box-shadow] duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-[0_24px_50px_-30px_rgba(0,0,0,.4)] sm:grid-cols-[180px_1fr]">
          <div class="relative min-h-[160px] overflow-hidden">
            <?php ampro_ph('Foto: ' . $t[0], 'absolute inset-0 transition-[scale] duration-500 group-hover:scale-[1.04]'); ?>
            <span class="absolute inset-x-0 top-0 h-2 <?php echo esc_attr($t[3]); ?>"></span>
          </div>
          <div class="flex flex-col items-start justify-between gap-6 p-6 md:p-8">
            <div>
              <span class="lbl text-muted"><?php printf('%02d', $i + 1); ?></span>
              <h3 class="mt-2 text-[26px] font-extrabold md:text-[30px]"><?php echo esc_html($t[0]); ?></h3>
              <p class="mt-2 text-[15px] text-muted md:text-base"><?php echo esc_html($t[1]); ?></p>
            </div>
            <span class="grid size-11 place-items-center rounded-full border-[1.5px] border-line transition-[background-color,color,border-color,rotate] duration-300 group-hover:-rotate-45 group-hover:border-action group-hover:bg-action group-hover:text-on-action" aria-hidden="true"><?php echo ampro_icon('arrow'); ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== 02 What every commercial job includes (spec sheet) ===== -->
<section class="bg-brand py-[72px] text-white md:py-[120px]">
  <div class="wrap grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow text-tint">02</span>
      <h2 class="h2-xl">What every commercial job includes</h2>
    </div>
    <ol class="border-t border-white/15">
      <?php foreach ($includes as $i => $inc) : ?>
        <li class="proj grid grid-cols-[48px_1fr] gap-x-4 gap-y-2 border-b border-white/15 py-6 md:grid-cols-[64px_1fr_1.3fr] md:gap-8 md:py-7">
            <span class="font-display text-sm font-extrabold text-tint"><?php printf('%02d', $i + 1); ?></span>
            <b class="font-display text-xl leading-tight md:text-2xl"><?php echo esc_html($inc[0]); ?></b>
            <span class="col-start-2 text-[17px] text-tint md:col-start-auto"><?php echo esc_html($inc[1]); ?></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ===== 03 Start with one building, one turn or one phase. ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <div class="grid items-center gap-10 rounded-[18px] bg-surface p-7 md:p-14 lg:grid-cols-[1.2fr_.8fr] lg:gap-16">
      <div>
        <span class="eyebrow">03</span>
        <h2 class="h2-xl">Start with one building, one turn or one phase.</h2>
        <p class="mt-6 max-w-[640px] text-lg text-muted md:text-xl">You do not have to hand us a portfolio to find out how we work. Give us one unit, one common area or one exterior phase. Judge the schedule, the communication and the closeout, then decide on the next one.</p>
        <a href="<?php echo esc_url(ampro_url('/free-estimate/?path=property')); ?>" class="btn btn-action mt-8" data-path="property">Request a Site Walk <span class="arr">→</span></a>
      </div>
      <?php // Three stacked "phase" chips: one, then the next. Decorative. ?>
      <div class="chips grid grid-cols-3 gap-3" aria-hidden="true">
        <?php foreach (array('bg-action', 'bg-brand-2', 'bg-brand') as $i => $tone) : ?>
          <div class="chip flex flex-col overflow-hidden rounded-(--radius-chip) border border-line bg-white <?php echo array('', 'opacity-60', 'opacity-35')[$i]; ?>">
            <span class="band block h-24 md:h-32 <?php echo esc_attr($tone); ?>"></span>
            <span class="p-3 font-display text-sm font-bold md:p-4 md:text-base"><?php printf('%02d', $i + 1); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/projects', null, array('types' => array('Apartment turn', 'HOA', 'Commercial'), 'slots' => array('Apartment turn · Moreno Valley', 'HOA · Menifee', 'Retail · Riverside', 'Common areas · Perris'), 'class' => 'pb-[72px] md:pb-[120px]'));
get_template_part('template-parts/faq', null, array('numbers' => array(11, 12, 13, 14), 'class' => 'bg-surface py-[72px] md:py-[120px]'));
get_template_part('template-parts/cta-band', null, array('variant' => 'commercial'));

get_footer();
