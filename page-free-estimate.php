<?php
/**
 * Free Estimate — /free-estimate/ (BRIEF §4.16).
 *
 * The path chips (BRIEF §4.0) sit above the form and swap it: Home → form A,
 * Property / Business → form C (site walk), Floor → form B (BRIEF §5.2).
 * ?type=color preselects "Color consultation"; ?path=property|business|epoxy preselects a chip.
 */

get_header();

$b = ampro_business();
?>

<section class="bg-surface pt-8 pb-12 md:pt-12 md:pb-16">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="hero-copy max-w-[860px]">
      <span class="eyebrow">Free estimate</span>
      <h1 class="text-[42px] font-extrabold md:text-[clamp(52px,5.4vw,84px)]">Get a free, written painting estimate.</h1>
      <p class="mt-6 max-w-[620px] text-lg text-muted md:text-xl">Tell us about the project. We will call you to schedule a walk-through, then send a written scope and price.</p>
    </div>

    <h2 class="mt-12 mb-5 font-sans text-xs font-semibold tracking-[.16em] text-muted uppercase md:mt-16">Where are we painting?</h2>
    <div id="estimate-chips"></div>
  </div>
</section>

<section class="pt-10 pb-[72px] md:pt-14 md:pb-[120px]">
  <div class="wrap grid items-start gap-10 lg:grid-cols-[1fr_400px] lg:gap-16">
    <div class="form3 rounded-[18px] border border-line bg-white p-5 shadow-[0_30px_60px_-40px_rgba(0,0,0,.35)] md:p-10" id="form" data-hides-mbar>
      <div class="ampro-contact-form" data-switcher="chips" data-chips="#estimate-chips" data-path="home"></div>
    </div>

    <aside class="rounded-[18px] bg-surface p-6 md:p-8 lg:sticky lg:top-28">
      <p class="text-[15px] font-semibold text-muted">Prefer to talk?</p>
      <?php ampro_tel_link('phone', 'cta', 'mt-1 flex items-center gap-2.5 font-display text-[26px] font-extrabold tracking-tight whitespace-nowrap hover:underline', ampro_icon('phone', 'size-6 flex-none') . 'Call ' . esc_html($b['phone']['display'])); ?>
      <?php ampro_tel_link('office', 'cta', 'mt-2 inline-block text-[15px] font-semibold text-muted hover:text-ink', 'Office ' . esc_html($b['office']['display'])); ?>
      <?php if ($b['hours']) : ?>
        <p class="mt-2 text-[15px] text-muted">Hours: <?php echo esc_html($b['hours']); ?></p>
      <?php else : ?>
        <?php // TODO: [PENDIENTE: horario] shows here once filled in inc/site-data.php ?>
      <?php endif; ?>

      <h2 class="mt-8 border-t border-line pt-8 text-2xl font-extrabold">From walk-through to <span class="whitespace-nowrap">sign-off.</span></h2>
      <div class="vsteps relative mt-6">
        <span class="absolute top-2 bottom-12 left-[17px] w-0.5 bg-line" aria-hidden="true"><i class="vfill block h-full w-full bg-action"></i></span>
        <ol>
        <?php foreach (ampro_steps() as $i => $s) : ?>
          <li class="step relative flex gap-4 pb-5 last:pb-0">
            <span class="num relative grid size-9 flex-none place-items-center rounded-full border-2 border-line bg-surface font-display text-sm font-extrabold text-muted"><?php echo $i + 1; ?></span>
            <div class="pt-1">
              <b class="block font-display text-lg leading-tight"><?php echo esc_html($s[0]); ?></b>
              <p class="mt-1 text-[15px] leading-snug text-muted"><?php echo esc_html($s[1]); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
        </ol>
      </div>

      <p class="mt-8 border-t border-line pt-6 text-sm text-muted"><b class="text-ink">CSLB Lic. #<?php echo esc_html($b['license']); ?></b> · Licensed &amp; Bonded</p>
    </aside>
  </div>
</section>

<?php get_footer();
