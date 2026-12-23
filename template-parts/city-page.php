<?php
/**
 * City page body (BRIEF §4.14): own H1, intro and two H2s per city; a real local project above the
 * CTA when one exists. Data: ampro_city_pages() in inc/site-data.php. Arg: slug.
 * TODO: [PENDIENTE] the brief asks for ~350 words per city but only gives H1, intro and H2s;
 * the H2 sections show the related services until the client approves more copy.
 */
$pages = ampro_city_pages();
$city  = $pages[$args['slug']];
$cards = ampro_service_cards();
$dev   = ampro_dev();

get_header();

ob_start(); ?>
<div class="absolute right-4 bottom-4 w-[220px] rounded-2xl border border-line bg-white p-2 shadow-[0_30px_60px_-30px_rgba(0,0,0,.45)] md:-left-12 md:right-auto md:bottom-10 md:w-[300px]">
  <?php get_template_part('template-parts/area-map', null, array('current' => $city['name'], 'compact' => true, 'class' => 'w-full')); ?>
  <?php foreach (ampro_cities() as $c) if ($c['name'] === $city['name']) $note = isset($c['note']) ? $c['note'] : ''; ?>
  <p class="flex items-center gap-2 px-2 pt-2.5 pb-1 text-[13px] font-bold">
    <span class="size-2.5 rounded-full bg-action" aria-hidden="true"></span><?php echo esc_html($city['name']); ?>
    <?php if (!empty($note)) : ?><span class="font-semibold text-muted"><?php echo esc_html($note); ?></span><?php endif; ?>
  </p>
</div>
<?php
$overlay = ob_get_clean();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Service Areas',
  'title'   => $city['h1'],
  'intro'   => $city['text'],
  'photo'   => 'Foto: proyecto real en ' . $city['name'],
  // TODO: [CONFIRMAR] alt text for the real photo (the brief gives none for city pages).
  'overlay' => $overlay,
));
if ($dev && $args['slug'] === 'perris' && !ampro_confirmed('perris_hoods')) {
  echo '<div class="wrap pt-6">';
  ampro_dev_note('Falta confirmar los vecindarios (Villages of Avalon, Green Valley, May Ranch). Mientras tanto la frase va sin ellos.');
  echo '</div>';
}
if ($dev && $args['slug'] === 'riverside' && !ampro_confirmed('rrp')) {
  echo '<div class="wrap pt-6">';
  ampro_dev_note('"if built before 1978, lead-safe practices" oculto hasta confirmar la certificación EPA RRP.');
  echo '</div>';
}

foreach ($city['sections'] as $i => $sec) :
  list($h2, $text, $links) = $sec;
  $alt = $i % 2 === 1;
?>
<section class="<?php echo $alt ? 'bg-surface' : ''; ?> py-[72px] md:py-[110px]">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div>
      <span class="eyebrow"><?php printf('%02d', $i + 1); ?></span>
      <h2 class="h2-xl"><?php echo esc_html($h2); ?></h2>
      <?php if ($text) : ?><p class="mt-6 max-w-[520px] text-lg text-muted md:text-xl"><?php echo esc_html($text); ?></p><?php endif; ?>
      <?php if ($dev && !$text) ampro_dev_note('Texto pendiente para esta sección (~350 palabras por ciudad, BRIEF §4.14).'); ?>
    </div>
    <?php if ($links) : ?>
      <div class="grid content-start gap-3 <?php echo count($links) > 1 ? 'sm:grid-cols-2' : ''; ?>">
        <?php foreach ($links as $path) : if (!isset($cards[$path])) continue; ?>
          <a href="<?php echo esc_url(ampro_url($path)); ?>" class="group flex min-h-[180px] flex-col justify-between gap-6 rounded-[18px] border border-line bg-white p-6 transition-[border-color,translate] duration-300 hover:-translate-y-1 hover:border-ink md:p-7">
            <span class="flex items-center justify-between gap-4">
              <b class="font-display text-[22px] leading-tight md:text-2xl"><?php echo esc_html($cards[$path][0]); ?></b>
              <span class="grid size-10 flex-none place-items-center rounded-full border border-line transition-[rotate,background-color,color] duration-300 group-hover:-rotate-45 group-hover:bg-ink group-hover:text-white"><?php echo ampro_icon('arrow', 'size-4'); ?></span>
            </span>
            <span class="text-[15px] text-muted"><?php echo esc_html($cards[$path][1]); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="self-center rounded-[18px] bg-ink p-8 text-white md:p-12">
        <span class="lbl text-tint">CSLB Lic. #<?php echo esc_html(ampro_business()['license']); ?> · Licensed &amp; Bonded</span>
        <div class="mt-6 flex flex-wrap gap-3">
          <?php $b = ampro_business(); ampro_tel_link('phone', 'city', 'btn btn-white', 'Call ' . esc_html($b['phone']['display'])); ?>
          <a href="<?php echo esc_url($b['maps_url']); ?>" target="_blank" rel="noopener" data-track="directions" class="btn btn-ghost border-white/30 text-white">916 Regency St., Perris</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach;

// A real local project goes above the CTA (BRIEF §4.14).
get_template_part('template-parts/projects', null, array('city' => $city['name'], 'slots' => array('Proyecto en ' . $city['name']), 'class' => 'py-[72px] md:py-[110px]'));
if (!empty($city['faq'])) get_template_part('template-parts/faq', null, array('numbers' => $city['faq']));
get_template_part('template-parts/cta-band');

get_footer();
