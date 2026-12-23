<?php
/**
 * Apartment Turns — /commercial-painting/apartment-turns/ (BRIEF §4.9).
 */

add_action('wp_head', function () {
  ampro_service_schema('Apartment Turnover Painting', 'Make-ready painting for vacant units in Perris, Moreno Valley, Riverside and nearby. Paint match, touch-ups and a ready unit before the next move-in.');
});

get_header();

$buttons = array(array('Request a Site Walk', ampro_url('/free-estimate/?path=property'), 'action', 'property'));
if (ampro_confirmed('vendor_packet')) {
  $buttons[] = array('Get Our Vendor Packet', ampro_url('/commercial-painting/vendor-packet/'), 'ghost');
}

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Commercial painting',
  'title'   => 'Units painted and ready before the next move-in.',
  'intro'   => 'A turn has a hard deadline: the next lease. Tell us the release date, the unit type, the condition and when you need it back. We confirm what we can deliver before we commit, and we hand it back with keys, paint match and touch-ups done.',
  'buttons' => $buttons,
  'photo'   => 'Foto: unidad vacía lista para rentar',
  'alt'     => 'Vacant apartment unit painted and ready for move-in by AM PRO Painting',
));
?>

<!-- ===== 01 What we need → 02 What you get back ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid items-stretch gap-5 lg:grid-cols-[1fr_auto_1fr]">
    <div class="rounded-[18px] border border-line bg-white p-7 md:p-10">
      <div class="mb-8 flex items-center justify-between border-b border-dashed border-line pb-5">
        <span class="eyebrow mb-0">01</span>
        <span class="lbl text-muted">Work order</span>
      </div>
      <h2 class="mb-8 text-[32px] font-extrabold md:text-[42px]">What we need from you to quote a turn</h2>
      <?php get_template_part('template-parts/checklist', null, array('items' => array('Unit release date and expected handback', 'Unit type and size', 'Current condition (photos help)', 'Your standard colors and sheens', 'Access and key process', 'Other trades working in the unit'))); ?>
    </div>

    <div class="grid place-items-center" aria-hidden="true">
      <span class="grid size-14 rotate-90 place-items-center rounded-full bg-action text-on-action lg:rotate-0"><?php echo ampro_icon('arrow', 'size-6'); ?></span>
    </div>

    <div class="rounded-[18px] bg-brand p-7 text-white md:p-10">
      <div class="mb-8 flex items-center justify-between border-b border-dashed border-white/20 pb-5">
        <span class="eyebrow mb-0 text-tint">02</span>
        <span class="lbl text-tint">Handoff</span>
      </div>
      <h2 class="mb-8 text-[32px] font-extrabold md:text-[42px]">What you get back</h2>
      <?php get_template_part('template-parts/checklist', null, array('dark' => true, 'items' => array('Walls, ceilings, trim and doors painted to your property standard', 'Holes and dings patched', 'Paint matched to your existing colors', 'Floors, fixtures and appliances protected', 'Unit cleaned of our materials', 'Sign-off with photos when you need them'))); ?>
    </div>
  </div>
</section>

<!-- ===== 03 Same standard, every unit. ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
    <div>
      <span class="eyebrow">03</span>
      <h2 class="h2-xl">Same standard, every unit.</h2>
      <p class="mt-6 max-w-[520px] text-lg text-muted md:text-xl">We keep your colors, sheens and product list on file, so unit 12 looks like unit 112.</p>
    </div>
    <?php // Two identical unit "chips": the same color, sheen and product on file. Decorative. ?>
    <div class="chips flex items-center justify-center gap-4 md:gap-8" aria-hidden="true">
      <?php foreach (array('12', '112') as $i => $unit) : ?>
        <?php if ($i) : ?><span class="font-display text-5xl font-extrabold text-muted md:text-7xl">=</span><?php endif; ?>
        <div class="chip w-[150px] overflow-hidden rounded-(--radius-chip) border border-line bg-white shadow-[0_24px_50px_-30px_rgba(0,0,0,.35)] md:w-[210px]">
          <span class="band block h-40 bg-brand-2 md:h-56"></span>
          <span class="block p-4 md:p-5">
            <b class="block font-display text-2xl font-extrabold md:text-3xl">Unit <?php echo esc_html($unit); ?></b>
          </span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(11, 12, 13)));
get_template_part('template-parts/cta-band', null, array('variant' => 'commercial'));

get_footer();
