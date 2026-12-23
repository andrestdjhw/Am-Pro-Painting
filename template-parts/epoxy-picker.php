<?php
/**
 * Epoxy system picker (mockup v3): list of systems + texture disc. motion.js swaps the disc on
 * hover/click of each ".sys" (data-s = texture class in #disc). Only one picker per page (#systems, #disc).
 * Args:
 *   eyebrow, title (H2), lead (optional paragraph)
 *   links   true → each system is a link to its page (hub); false → buttons (Home)
 *   button  [label, url] optional white button under the list
 *   class   section classes
 */
$dev     = ampro_dev();
$systems = ampro_epoxy_systems();
$links   = !empty($args['links']);
$class   = isset($args['class']) ? $args['class'] : 'bg-ink py-[72px] text-white md:py-[120px]';
$first   = true;
?>
<section class="epx <?php echo esc_attr($class); ?>"<?php echo !empty($args['id']) ? ' id="' . esc_attr($args['id']) . '"' : ''; ?>>
  <div class="wrap grid items-center gap-10 md:grid-cols-2 md:gap-20">
    <div>
      <?php if (!empty($args['eyebrow'])) : ?><span class="eyebrow text-tint"><?php echo esc_html($args['eyebrow']); ?></span><?php endif; ?>
      <h2 class="h2-xl"><?php echo esc_html($args['title']); ?></h2>
      <?php if (!empty($args['lead'])) : ?>
        <p class="mt-5 text-[19px] text-white/70"><?php echo esc_html($args['lead']); ?></p>
      <?php endif; ?>
      <div class="mt-[30px] mb-8 grid gap-2.5" id="systems" role="list">
        <?php foreach ($systems as $key => $s) :
          $tag   = $links ? 'a' : 'button';
          $attrs = $links ? ' href="' . esc_url(ampro_url($s['path'])) . '"' : ' type="button"'; ?>
          <<?php echo $tag . $attrs; ?> role="listitem" class="sys group flex cursor-pointer items-center justify-between gap-6 rounded-[14px] border-[1.5px] border-white/15 px-[22px] py-[18px] text-left transition-[border-color,background-color] duration-300<?php echo $first ? ' on' : ''; ?>" data-s="<?php echo esc_attr($s['tx']); ?>">
            <b class="font-display text-2xl"><?php echo esc_html($s['name']); ?></b>
            <span class="flex items-center gap-4">
              <span class="hidden max-w-[300px] text-right text-sm text-white/60 sm:block"><?php echo esc_html($s['short']); ?></span>
              <?php if ($links) echo ampro_icon('arrow', 'size-5 flex-none transition-transform duration-300 group-hover:translate-x-1'); ?>
            </span>
          </<?php echo $tag; ?>>
        <?php $first = false; endforeach; ?>
      </div>
      <?php if (!empty($args['button'])) : ?>
        <a href="<?php echo esc_url($args['button'][1]); ?>" class="btn btn-white" data-path="epoxy"><?php echo esc_html($args['button'][0]); ?> <span class="arr">→</span></a>
      <?php endif; ?>
    </div>
    <div class="relative mx-auto aspect-square w-full max-w-[320px] overflow-hidden rounded-full shadow-[inset_0_0_0_10px_rgba(255,255,255,.06)] md:max-w-none" id="disc" aria-hidden="true">
      <?php /* TODO: [PENDIENTE: foto real de cada acabado] These textures are samples. */ ?>
      <?php $first = true; foreach ($systems as $s) : ?>
        <div class="tx <?php echo esc_attr($s['tx']); ?> absolute inset-0<?php echo $first ? ' on' : ''; ?>"></div>
      <?php $first = false; endforeach; ?>
      <?php if ($dev) : ?>
        <span class="absolute bottom-[12%] left-1/2 -translate-x-1/2 rounded-full bg-white px-4 py-2 text-[13px] font-bold whitespace-nowrap text-ink">Textura de muestra · foto real en el sitio</span>
      <?php endif; ?>
    </div>
  </div>
</section>
