<?php
/**
 * Technical floor form section (form B, BRIEF §5.2) — #floor-form on the epoxy hub and system pages.
 * Args: title (H2), system (option of "System of interest" to preselect, e.g. "Flake").
 * ".form3" is the motion.js reveal hook; data-hides-mbar hides the mobile bar over the form.
 */
$b = ampro_business();
?>
<section class="end scroll-mt-24 bg-surface" id="floor-form">
  <div class="grid lg:min-h-[640px] lg:grid-cols-2">
    <div class="flex flex-col justify-center px-5 pt-[72px] pb-[30px] lg:py-[110px] lg:pr-[70px] lg:pl-[max(48px,calc((100vw-1360px)/2+48px))]">
      <span class="eyebrow">Epoxy Floors</span>
      <h2 class="h2-xl"><?php echo esc_html($args['title']); ?></h2>
      <div class="mt-8 flex flex-wrap gap-3.5">
        <?php ampro_tel_link('phone', 'cta', 'btn btn-ink', 'Call ' . esc_html($b['phone']['display'])); ?>
        <?php ampro_tel_link('office', 'cta', 'btn btn-ghost', 'Office ' . esc_html($b['office']['display'])); ?>
      </div>
      <p class="mt-6 text-sm font-semibold text-muted">CSLB Lic. #<?php echo esc_html($b['license']); ?> · Licensed &amp; Bonded</p>
    </div>
    <div class="flex items-center bg-brand px-5 pt-[30px] pb-[72px] lg:px-[70px] lg:py-[90px]">
      <div class="form3 w-full max-w-[560px] rounded-[18px] bg-white p-6 md:p-[34px]" data-hides-mbar>
        <?php /* TODO: [PENDIENTE] form B "Photos" field (BRIEF §5.2-B) needs file upload support in the lead service. */ ?>
        <div class="ampro-contact-form" data-path="epoxy" data-switcher="false"<?php echo !empty($args['system']) ? ' data-system="' . esc_attr($args['system']) . '"' : ''; ?>></div>
      </div>
    </div>
  </div>
</section>
