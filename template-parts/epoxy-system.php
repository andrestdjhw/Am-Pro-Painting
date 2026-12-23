<?php
/**
 * Epoxy system page body (BRIEF §4.12a–d): hero, Where it works, How it is installed, technical form.
 * Args: key (ampro_epoxy_systems() key). No lifespan or cure times until the manufacturer's data sheet arrives.
 */
$systems = ampro_epoxy_systems();
$s       = $systems[$args['key']];
$dev     = ampro_dev();

add_action('wp_head', function () use ($s) {
  ampro_service_schema($s['name'] . ' Epoxy Floors', $s['text']);
});
// TODO: [PENDIENTE] meta description for this page (the brief gives only the meta title).

get_header();

ob_start(); ?>
<div class="absolute right-6 bottom-6 md:-left-14 md:right-auto md:bottom-12" aria-hidden="true">
  <div class="relative size-[150px] overflow-hidden rounded-full border-[6px] border-white shadow-[0_30px_60px_-25px_rgba(0,0,0,.5)] md:size-[210px]">
    <div class="tx <?php echo esc_attr($s['tx']); ?> absolute inset-0 animate-[spin_60s_linear_infinite] motion-reduce:animate-none"></div>
  </div>
  <span class="absolute -bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-ink px-4 py-1.5 text-[13px] font-extrabold whitespace-nowrap text-white"><?php echo esc_html($s['name']); ?></span>
  <?php /* TODO: [PENDIENTE: foto real del acabado] The disc is a sample texture. */ ?>
</div>
<?php
$overlay = ob_get_clean();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Epoxy Floors',
  'title'   => $s['h1'],
  'intro'   => $s['text'],
  'buttons' => array(array('Tell Us About Your Floor', '#floor-form', 'action', 'epoxy')),
  'photo'   => 'Foto: piso ' . $s['name'] . ' terminado',
  // TODO: [CONFIRMAR] alt text for the real hero photo (the brief gives none for this page).
  'overlay' => $overlay,
));
?>

<!-- ===== 01 Where it works ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div>
      <span class="eyebrow">01</span>
      <h2 class="h2-xl">Where it works</h2>
    </div>
    <ul class="feat grid gap-3 sm:grid-cols-2">
      <?php foreach ($s['ideal'] as $place) : ?>
        <li class="group flex items-center gap-4 rounded-[14px] border border-line bg-white px-5 py-4 transition-colors duration-300 hover:border-ink">
          <span class="tx <?php echo esc_attr($s['tx']); ?> size-10 flex-none rounded-full transition-transform duration-500 group-hover:rotate-90" aria-hidden="true"></span>
          <span class="font-display text-xl font-bold md:text-2xl"><?php echo esc_html($place); ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ===== 02 How it is installed ===== -->
<section class="bg-ink py-[72px] text-white md:py-[120px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <span class="eyebrow text-tint">02</span>
      <h2 class="h2-xl">How it is installed</h2>
      <?php if ($dev && !ampro_confirmed('moisture_test')) : ?>
        <?php ampro_dev_note('Paso 1 oculto hasta confirmar la prueba de humedad.'); ?>
      <?php endif; ?>
    </div>
    <?php get_template_part('template-parts/steps', null, array('dark' => true, 'items' => ampro_epoxy_process())); ?>
  </div>
</section>

<?php
get_template_part('template-parts/floor-form', null, array('title' => 'Is it right for your space?', 'system' => $s['option']));
get_template_part('template-parts/cta-band');

get_footer();
