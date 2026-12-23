<?php
/**
 * "Paints we use" strip (BRIEF §4.0) — Home, Residential, About.
 * Brands are shown only as "Paints we use", never as certified/partner.
 * Hidden from visitors until the client confirms the brands (flag 'brands').
 */
$show_brands = ampro_confirmed('brands');
if (!$show_brands && !ampro_dev()) return;
?>
<section class="border-y border-line py-10 md:py-12">
  <div class="wrap flex flex-col gap-6 md:flex-row md:items-center md:gap-12">
    <span class="lbl flex-none text-muted">Paints we use</span>
    <?php if (!$show_brands) ampro_dev_note('Marcas por confirmar con el cliente (BRIEF §1). Logos en gris; se muestran al poner ampro_confirmed(\'brands\') en true.'); ?>
    <ul class="flex flex-wrap items-center gap-x-10 gap-y-4 font-display text-xl font-bold text-muted md:text-2xl">
      <?php foreach (array('Sherwin-Williams', 'Dunn-Edwards', 'Behr', 'Vista Paint') as $brand) : ?>
        <li><?php echo esc_html($brand); // TODO: logo files (grayscale SVG) ?></li>
      <?php endforeach; ?>
    </ul>
    <span class="hidden h-8 w-px bg-line md:block" aria-hidden="true"></span>
    <ul class="flex items-center gap-8 text-sm font-bold text-muted">
      <?php if (ampro_confirmed('bbb')) : ?><li>BBB Accredited Business</li><?php endif; ?>
      <li><a href="https://www.cslb.ca.gov/" target="_blank" rel="noopener" class="hover:text-ink">CSLB Lic. #<?php echo esc_html(ampro_biz('license')); ?></a></li>
    </ul>
  </div>
</section>
