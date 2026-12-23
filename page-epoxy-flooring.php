<?php
/**
 * Epoxy Floors (hub) — /epoxy-flooring/ (BRIEF §4.12).
 */

add_action('wp_head', function () {
  ampro_service_schema('Epoxy Floors', 'Flake, quartz, metallic and solid color epoxy floors for garages, showrooms and commercial spaces in Perris and Riverside County. Free estimate.');
});

get_header();

$dev     = ampro_dev();
$systems = ampro_epoxy_systems();

ob_start(); ?>
<div class="absolute right-4 bottom-4 left-4 rounded-2xl border border-line bg-white p-5 text-ink shadow-[0_30px_60px_-30px_rgba(0,0,0,.45)] sm:left-auto sm:w-[320px] md:-left-10 md:right-auto md:bottom-10">
  <span class="lbl text-muted">Four systems</span>
  <ul class="mt-4 grid grid-cols-2 gap-3">
    <?php foreach ($systems as $s) : ?>
      <li>
        <a href="<?php echo esc_url(ampro_url($s['path'])); ?>" class="group flex items-center gap-2.5 rounded-xl p-1.5 text-[15px] font-bold transition-colors hover:bg-surface">
          <span class="tx <?php echo esc_attr($s['tx']); ?> size-9 flex-none rounded-full ring-1 ring-line transition-transform duration-500 group-hover:rotate-90" aria-hidden="true"></span>
          <?php echo esc_html($s['name']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php
$overlay = ob_get_clean();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Epoxy Floors',
  'title'   => 'Epoxy floors specified around traffic, concrete and reopening time.',
  'intro'   => 'A good floor starts with the concrete under it. We look at the slab, ask how the space is used and how soon you need it back, then recommend the system. Decorative garage floors and commercial floors are different jobs, and we treat them that way.',
  'buttons' => array(array('Tell Us About Your Floor', '#floor-form', 'action', 'epoxy')),
  'photo'   => 'Foto: piso epóxico terminado en un garage de la zona',
  // TODO: [CONFIRMAR] alt text for the real hero photo (the brief gives none for this page).
  'overlay' => $overlay,
));

// 01 Four systems — TODO: [PENDIENTE: foto real de cada acabado] for the 4 cards (sample textures for now).
get_template_part('template-parts/epoxy-picker', null, array(
  'eyebrow' => '01',
  'title'   => 'Four systems',
  'links'   => true,
));
?>

<!-- ===== 02 Garage or commercial? ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">02</span>
    <h2 class="h2-xl mb-10 md:mb-14">Garage or commercial?</h2>
    <div class="two grid gap-5 md:grid-cols-2">
      <?php foreach (array(
        array('Garage & home', 'Garages, patios, porches and laundry rooms. Resists oil stains, tire marks and dirt, and cleans with a mop.', 'Foto: garage con piso flake', 'bg-surface', 'text-muted'),
        array('Commercial', 'Showrooms, storefronts, commercial kitchens, clinics and warehouses. We ask about traffic, cleaning, slip resistance and when the space has to reopen before we recommend a system.', 'Foto: piso epóxico en local comercial', 'bg-ink text-white', 'text-white/70'),
      ) as $c) : ?>
        <div class="group overflow-hidden rounded-[18px] <?php echo esc_attr($c[3]); ?>">
          <div class="overflow-hidden">
            <?php ampro_ph($c[2], 'aspect-[16/10] w-full transition-transform duration-700 group-hover:scale-[1.03]', strpos($c[3], 'bg-ink') !== false); ?>
          </div>
          <div class="p-7 md:p-10">
            <h3 class="text-[28px] font-extrabold md:text-[34px]"><?php echo esc_html($c[0]); ?></h3>
            <p class="mt-3 max-w-[520px] text-lg <?php echo esc_attr($c[4]); ?>"><?php echo esc_html($c[1]); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== 03 Our floor process ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow">03</span>
      <h2 class="h2-xl">Our floor process</h2>
      <?php if ($dev && !ampro_confirmed('moisture_test')) : ?>
        <?php ampro_dev_note('Paso 1 oculto hasta confirmar la prueba de humedad: "Inspect the concrete and check for moisture and cracks".'); ?>
      <?php endif; ?>
    </div>
    <?php get_template_part('template-parts/steps', null, array('items' => ampro_epoxy_process())); ?>
  </div>
</section>

<!-- ===== Colors and blends (#colors; /color-chart redirects here) ===== -->
<?php /* TODO: [PENDIENTE: carta de colores del proveedor de epóxico; hoy está en /color-chart en Wix] Show the section to visitors once it exists. */ ?>
<?php if ($dev) : ?>
<section class="scroll-mt-24 py-[72px] md:py-[120px]" id="colors">
  <div class="wrap">
    <span class="eyebrow">04</span>
    <h2 class="h2-xl mb-10">Colors and blends</h2>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
      <?php for ($i = 0; $i < 6; $i++) ampro_ph('Muestra de color', 'aspect-square w-full rounded-[14px]'); ?>
    </div>
    <?php ampro_dev_note('Pendiente: carta de colores del proveedor. Esta sección solo la ven los editores.'); ?>
  </div>
</section>
<?php endif; ?>

<?php
get_template_part('template-parts/floor-form', null, array('title' => 'Tell us about your floor'));
get_template_part('template-parts/faq', null, array('numbers' => array(15, 16)));
get_template_part('template-parts/cta-band');

get_footer();
