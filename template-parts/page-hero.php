<?php
/**
 * Hero for inner pages: breadcrumbs, eyebrow, H1, intro, buttons and a tall photo.
 * Args:
 *   eyebrow, title (H1), intro
 *   buttons  array of [label, url, style('action'|'ghost'), data-path?]; default: Free Estimate + Call
 *   photo    editor note for the placeholder; alt  final alt text (BRIEF §4) for the real photo
 *   scope    true → overlay the "scope sheet" card (BRIEF §4.1), animated by motion.css (.scope .tick)
 *   overlay_part  template part drawn over the photo (e.g. template-parts/closeout-report)
 *   overlay  optional HTML string placed over the photo instead of the scope card
 * ".hero-copy > *" is the motion.js entrance hook.
 */
$b = ampro_business();
$buttons = isset($args['buttons']) ? $args['buttons'] : array(array('Get a Free Estimate', ampro_url('/free-estimate/'), 'action'));
?>
<section class="relative overflow-hidden bg-surface pt-8 pb-14 md:pt-12 md:pb-20">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
      <div class="hero-copy">
        <?php if (!empty($args['eyebrow'])) : ?><span class="eyebrow"><?php echo esc_html($args['eyebrow']); ?></span><?php endif; ?>
        <h1 class="text-[42px] font-extrabold md:text-[clamp(48px,5vw,80px)]"><?php echo esc_html($args['title']); ?></h1>
        <p class="mt-6 max-w-[620px] text-lg text-muted md:text-xl"><?php echo esc_html($args['intro']); ?></p>
        <div class="mt-8 flex flex-wrap gap-3.5">
          <?php foreach ($buttons as $btn) : ?>
            <a href="<?php echo esc_url($btn[1]); ?>" class="btn btn-<?php echo esc_attr($btn[2]); ?>"<?php echo !empty($btn[3]) ? ' data-path="' . esc_attr($btn[3]) . '"' : ''; ?>><?php echo esc_html($btn[0]); ?><?php echo $btn[2] === 'action' ? ' <span class="arr">→</span>' : ''; ?></a>
          <?php endforeach; ?>
          <?php ampro_tel_link('phone', 'hero', 'btn btn-ghost', 'Call ' . esc_html($b['phone']['display'])); ?>
        </div>
        <p class="mt-6 text-sm font-semibold text-muted">CSLB Lic. #<?php echo esc_html($b['license']); ?> · Licensed &amp; Bonded</p>
      </div>

      <div class="relative">
        <?php /* TODO: [PENDIENTE: foto real] use $args['alt'] as alt, fetchpriority="high", no load animation (LCP). */ ?>
        <?php ampro_ph(isset($args['photo']) ? $args['photo'] : 'Foto real del servicio', 'aspect-[4/5] max-h-[620px] w-full rounded-[18px] md:aspect-[5/6]'); ?>

        <?php if (!empty($args['scope'])) : ?>
          <div class="scope absolute right-4 bottom-4 left-4 rounded-2xl border border-line bg-white p-5 text-ink shadow-[0_30px_60px_-30px_rgba(0,0,0,.45)] sm:left-auto sm:w-[340px] md:-left-10 md:right-auto md:bottom-10 md:p-6">
            <span class="lbl text-muted">Scope sheet — every project</span>
            <ul class="mt-4 space-y-3 text-[15px]">
              <?php foreach (array(
                array('Protected:', 'floors, furniture, fixtures, landscaping'),
                array('Repaired:', 'drywall, texture, wood rot, stucco cracks'),
                array('Finished:', 'products, sheen and colors listed by area'),
                array('Signed off:', 'final walk-through with you'),
              ) as $row) : ?>
                <li class="flex gap-3">
                  <span class="tick mt-0.5 grid size-5 flex-none place-items-center rounded bg-brand-2 text-white"><?php echo ampro_icon('check', 'size-3.5'); ?></span>
                  <span><b><?php echo esc_html($row[0]); ?></b> <?php echo esc_html($row[1]); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
            <p class="mt-4 border-t border-dashed border-line pt-3 text-[13px] font-semibold text-muted">Changes only with your written approval.</p>
          </div>
        <?php elseif (!empty($args['overlay_part'])) : ?>
          <div class="relative z-1 mx-4 -mt-24 md:absolute md:bottom-10 md:-left-12 md:mx-0 md:mt-0 md:w-[400px]">
            <?php get_template_part($args['overlay_part'], null, isset($args['overlay_args']) ? $args['overlay_args'] : array()); ?>
          </div>
        <?php elseif (!empty($args['overlay'])) : ?>
          <?php echo $args['overlay']; // trusted template HTML ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
