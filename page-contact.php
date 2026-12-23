<?php
/**
 * Contact — /contact/ (BRIEF §4.19): phones, email, address (only if they receive clients),
 * hours (pending), map and the short form A. HousePainter schema is printed here too (inc/schema.php).
 */

get_header();

$b   = ampro_business();
$dev = ampro_dev();
$a   = $b['address'];

$rows = array(
  array('Main', ampro_tel_link('phone', 'contact', 'hover:text-brand-2', esc_html($b['phone']['display']), true)),
  array('Office', ampro_tel_link('office', 'contact', 'hover:text-brand-2', esc_html($b['office']['display']), true)),
  array('Email', '<a href="mailto:' . esc_attr($b['email']) . '" class="break-words hover:text-brand-2" data-track="email">' . esc_html($b['email']) . '</a>'),
);
if (ampro_confirmed('walk_in')) {
  $rows[] = array('Address', '<a href="' . esc_url($b['maps_url']) . '" target="_blank" rel="noopener" data-track="directions" class="hover:text-brand-2">' . esc_html($a['street'] . ', ' . $a['city'] . ', ' . $a['region'] . ' ' . $a['zip']) . '</a>');
}
if ($b['hours']) {
  $rows[] = array('Hours', esc_html($b['hours']));
}
?>

<section class="bg-surface pt-8 pb-16 md:pt-12 md:pb-24">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="grid items-start gap-12 lg:grid-cols-[1fr_520px] lg:gap-20">
      <div class="hero-copy">
        <span class="eyebrow">Contact</span>
        <h1 class="text-[44px] font-extrabold md:text-[clamp(52px,6vw,96px)]">Talk to AM PRO Painting.</h1>

        <dl class="mt-10 border-t border-ink md:mt-14">
          <?php foreach ($rows as $r) : ?>
            <div class="group grid gap-1 border-b border-line py-5 sm:grid-cols-[140px_1fr] sm:items-baseline sm:gap-6 md:py-6">
              <dt class="lbl text-muted"><?php echo esc_html($r[0]); ?></dt>
              <dd class="font-display text-[22px] leading-tight sm:text-[26px] font-bold md:text-[34px]"><?php echo $r[1]; // escaped above ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>

        <?php if ($dev) : ?>
          <?php if (!ampro_confirmed('walk_in')) ampro_dev_note('Dirección oculta en esta página hasta confirmar si reciben clientes en 916 Regency St.'); ?>
          <?php if (!$b['hours']) ampro_dev_note('Horario pendiente (ampro_business()[\'hours\']).'); ?>
        <?php endif; ?>
        <?php /* TODO: [PENDIENTE: Hours] · [CONFIRMAR: mostrar dirección solo si reciben clientes] */ ?>

        <p class="mt-8 text-sm font-semibold text-muted">CSLB Lic. #<?php echo esc_html($b['license']); ?> · Licensed &amp; Bonded</p>
      </div>

      <div class="form3 w-full rounded-[18px] bg-white p-6 shadow-[0_30px_80px_-40px_rgba(0,0,0,.35)] md:p-[34px] lg:sticky lg:top-28" id="form" data-hides-mbar>
        <h2 class="mb-1.5 text-[26px]">Request a free estimate</h2>
        <small class="mb-[18px] block text-muted">We reply during business hours.</small>
        <div class="ampro-contact-form" data-path="home" data-switcher="false"></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Map ===== -->
<section class="py-[72px] md:py-[110px]">
  <div class="wrap grid items-center gap-10 lg:grid-cols-[1fr_1.1fr] lg:gap-20">
    <div>
      <span class="eyebrow">Service area</span>
      <h2 class="h2-xl">Based in Perris. Painting across Riverside County.</h2>
      <p class="mt-5 max-w-[520px] text-[19px] text-muted">Our crews start every day from Perris, so most of the county is a short drive away.</p>
      <a href="<?php echo esc_url(ampro_url('/service-areas/')); ?>" class="mt-6 inline-flex items-center gap-2 font-bold text-action-deep hover:underline">See service areas <span class="arr">→</span></a>
    </div>
    <?php get_template_part('template-parts/area-map', null, array('current' => 'Perris', 'class' => 'w-full')); ?>
  </div>
</section>

<?php
get_footer();
