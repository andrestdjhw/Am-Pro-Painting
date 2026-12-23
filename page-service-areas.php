<?php
/**
 * Service Areas (hub) — /service-areas/ (BRIEF §4.13).
 * Cities with a page: Perris · Menifee · Moreno Valley · Riverside · Temecula. The rest are listed
 * and get a page when there is a real local project to show (BRIEF §3).
 */

get_header();

$b      = ampro_business();
$pages  = ampro_city_pages();
$cities = ampro_cities();
$with   = array_filter($cities, function ($c) { return !empty($c['slug']); });
$also   = array_filter($cities, function ($c) { return empty($c['slug']); });
?>

<section class="bg-surface pt-8 pb-16 md:pt-12 md:pb-24">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="grid items-center gap-12 lg:grid-cols-[1fr_1fr] lg:gap-16">
      <div class="hero-copy">
        <span class="eyebrow">Service Areas</span>
        <h1 class="text-[42px] font-extrabold md:text-[clamp(48px,5vw,80px)]">Painting contractor serving Riverside County from Perris.</h1>
        <p class="mt-6 max-w-[620px] text-lg text-muted md:text-xl">AM PRO Painting is based at 916 Regency St. in Perris. Our crews paint homes, apartment communities and commercial properties in these cities:</p>
      </div>
      <?php get_template_part('template-parts/area-map', null, array('current' => 'Perris', 'class' => 'w-full max-w-[620px] justify-self-end')); ?>
    </div>
  </div>
</section>

<!-- ===== Cities with a page ===== -->
<section class="py-[72px] md:py-[110px]">
  <div class="wrap">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
      <?php foreach ($with as $c) : $page = $pages[$c['slug']]; $home = $c['name'] === 'Perris'; ?>
        <a href="<?php echo esc_url(ampro_url('/service-areas/' . $c['slug'] . '/')); ?>" class="city group flex min-h-[260px] flex-col justify-between rounded-[18px] border p-6 transition-[border-color,translate,background-color] duration-300 hover:-translate-y-1 <?php echo $home ? 'border-brand bg-brand text-white' : 'border-line hover:border-ink'; ?>">
          <div class="flex items-start justify-between gap-4">
            <span class="lbl <?php echo $home ? 'text-tint' : 'text-muted'; ?>"><?php echo esc_html(!empty($c['note']) ? $c['note'] : ''); ?></span>
            <span class="grid size-10 place-items-center rounded-full border transition-[rotate] duration-300 group-hover:-rotate-45 <?php echo $home ? 'border-white/30' : 'border-line'; ?>"><?php echo ampro_icon('arrow', 'size-4'); ?></span>
          </div>
          <div>
            <h2 class="font-display text-[30px] leading-none font-extrabold"><?php echo esc_html($c['name']); ?></h2>
            <p class="mt-3 text-[15px] <?php echo $home ? 'text-tint' : 'text-muted'; ?>"><?php echo esc_html($page['h1']); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="mt-12 grid gap-8 border-t border-line pt-10 md:grid-cols-[1fr_auto] md:items-end">
      <ul class="flex flex-wrap gap-2.5">
        <?php foreach ($also as $c) : ?>
          <li class="city rounded-full border border-line px-4 py-2 text-[15px] font-bold"><?php echo esc_html($c['name']); ?><?php if (!empty($c['note'])) : ?> <span class="font-semibold text-muted"><?php echo esc_html($c['note']); ?></span><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <?php /* TODO: [CONFIRMAR] Murrieta appears here once ampro_confirmed('murrieta') is true. */ ?>
    </div>
    <p class="mt-4 text-[13px] text-muted">Distances are straight-line from Perris. Larger commercial projects outside the county by request.</p>
  </div>
</section>

<!-- ===== Do not see your city? ===== -->
<section class="bg-surface py-[64px] md:py-[90px]">
  <div class="wrap flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
    <p class="max-w-[760px] font-display text-[26px] leading-tight font-bold md:text-[34px]">Do not see your city? Call <?php ampro_tel_link('phone', 'service-areas', 'underline decoration-2 underline-offset-4 hover:text-brand-2', esc_html($b['phone']['display'])); ?>. <span class="text-muted">For larger commercial projects we travel beyond the county.</span></p>
    <?php ampro_tel_link('phone', 'service-areas', 'btn btn-action flex-none', 'Call ' . esc_html($b['phone']['display'])); ?>
  </div>
</section>

<?php
get_template_part('template-parts/cta-band');

get_footer();
