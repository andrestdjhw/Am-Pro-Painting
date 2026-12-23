<?php
/**
 * Commercial Property Repaints — /commercial-painting/property-repaints/ (BRIEF §4.11).
 */

add_action('wp_head', function () {
  ampro_service_schema('Commercial Property Repaints', 'Office, retail, restaurant and warehouse painting in Riverside County, scheduled around your business hours. Licensed, bonded, written scope.');
});

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Commercial painting',
  'title'   => 'Commercial repaints scheduled around your business.',
  'intro'   => 'A tenant move-in, a reopening, a new brand or a lease milestone. Whatever is driving the repaint, we work to your date and your hours, so customers and staff are not working around us.',
  'buttons' => array(array('Request a Site Walk', ampro_url('/free-estimate/?path=business'), 'action', 'business')),
  'photo'   => 'Foto: local comercial / oficina repintada',
  'alt'     => 'Retail storefront repainted by AM PRO Painting in Riverside County',
));

$spaces = array(
  array('Offices and suites', 'Oficina'),
  array('Retail stores and storefronts', 'Local comercial'),
  array('Restaurants', 'Restaurante'),
  array('Medical and service businesses', 'Consultorio'),
  array('Warehouses and light industrial interiors', 'Bodega'),
  array('Building exteriors', 'Exterior de edificio'),
);
$dev = ampro_dev();
?>

<!-- ===== 01 Spaces we paint (editorial list with photo that follows the cursor) ===== -->
<section class="svc py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">01</span>
    <h2 class="h2-xl mb-10 md:mb-14">Spaces we paint</h2>
    <div class="relative border-t border-ink">
      <?php foreach ($spaces as $i => $s) : ?>
        <div class="row relative grid grid-cols-[48px_1fr] items-center gap-x-4 border-b border-line py-6 md:grid-cols-[80px_1fr_60px] md:gap-6 md:py-8"<?php echo $dev ? ' data-img="Foto: ' . esc_attr($s[1]) . '"' : ''; ?>>
          <span class="text-[13px] font-bold text-muted"><?php printf('%02d', $i + 1); ?></span>
          <h3 class="text-[26px] font-extrabold md:text-[clamp(28px,3vw,44px)]"><?php echo esc_html($s[0]); ?></h3>
          <span class="go hidden size-12 place-items-center rounded-full border-[1.5px] border-line md:grid"><?php echo ampro_icon('check', 'size-5'); ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="peek ph pointer-events-none fixed top-0 left-0 z-40 hidden h-[220px] w-[300px] items-end rounded-[14px] p-3.5 text-xs font-semibold uppercase md:flex" id="peek" aria-hidden="true"></div>

<!-- ===== 02 For general contractors ===== -->
<section class="bg-ink py-[72px] text-white md:py-[120px]">
  <div class="wrap grid items-end gap-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-20">
    <div>
      <span class="eyebrow text-tint">02</span>
      <h2 class="h2-xl">For general contractors</h2>
      <p class="mt-6 max-w-[620px] text-xl leading-relaxed text-white/75">We bid with a clear scope and exclusions, a realistic schedule and the crew we will actually send. Send us the plans or the scope and the bid date.</p>
    </div>
    <div class="flex flex-wrap gap-3.5 lg:justify-end">
      <a href="<?php echo esc_url(ampro_url('/free-estimate/?path=business')); ?>" class="btn btn-white" data-path="business">Request a Site Walk <span class="arr">→</span></a>
      <a href="mailto:<?php echo esc_attr(ampro_biz('email')); ?>" class="btn btn-ghost" data-track="email"><?php echo esc_html(ampro_biz('email')); ?></a>
    </div>
  </div>
</section>

<?php
get_template_part('template-parts/faq', null, array('numbers' => array(11, 14)));
get_template_part('template-parts/cta-band', null, array('variant' => 'commercial'));

get_footer();
