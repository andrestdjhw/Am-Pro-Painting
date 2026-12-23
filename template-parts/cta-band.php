<?php
/**
 * Final CTA band, before the footer on every page (BRIEF §4.0).
 * Args: variant 'residential' (default) | 'commercial'.
 * ".cta-band > *" is the motion.js reveal hook.
 */
$commercial = isset($args['variant']) && $args['variant'] === 'commercial';
$b = ampro_business();
?>
<section class="relative overflow-hidden bg-brand py-[72px] text-white md:py-[110px]">
  <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[34%] grid-cols-4 gap-3 opacity-[.05] lg:grid" aria-hidden="true">
    <?php for ($i = 0; $i < 4; $i++) : ?><span class="rounded-t-md bg-white" style="margin-top: <?php echo 40 + $i * 36; ?>px"></span><?php endfor; ?>
  </div>
  <div class="wrap cta-band relative grid items-end gap-10 lg:grid-cols-[1.3fr_auto] lg:gap-20">
    <div>
      <span class="eyebrow text-tint">Free estimate</span>
      <h2 class="h2-xl max-w-[820px]"><?php echo $commercial ? 'Plan your next turn or repaint with us.' : 'Get the scope in writing before you decide.'; ?></h2>
      <p class="mt-6 max-w-[640px] text-lg text-tint md:text-[19px]">Tell us what you need painted. We walk the space, answer your questions and send a written estimate that lists prep, protection, products and finish. No cost, no pressure.</p>
    </div>
    <div class="flex flex-wrap gap-3.5 lg:flex-col">
      <?php if ($commercial) : ?>
        <a href="<?php echo esc_url(ampro_url('/free-estimate/?path=property')); ?>" class="btn btn-white" data-path="property">Request a Site Walk <span class="arr">→</span></a>
      <?php else : ?>
        <a href="<?php echo esc_url(ampro_url('/free-estimate/')); ?>" class="btn btn-white">Get a Free Estimate <span class="arr">→</span></a>
      <?php endif; ?>
      <?php if ($commercial && ampro_confirmed('vendor_packet')) : ?>
        <a href="<?php echo esc_url(ampro_url('/commercial-painting/vendor-packet/')); ?>" class="btn btn-ghost">Get Our Vendor Packet</a>
      <?php endif; ?>
      <?php ampro_tel_link('phone', 'cta', 'btn btn-ghost', 'Call ' . esc_html($b['phone']['display'])); ?>
    </div>
  </div>
</section>
