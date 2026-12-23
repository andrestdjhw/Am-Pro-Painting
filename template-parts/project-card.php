<?php
/**
 * Project card (BRIEF §4.1 format): photo · label "Type · City" · title · one-line scope.
 * Args: p (ampro_project() array), class (wrapper classes), img (image classes, sets the height).
 * ".proj" is the motion.js reveal hook.
 */
$p   = $args['p'];
$img = isset($args['img']) ? $args['img'] : 'aspect-[4/3] w-full';
?>
<a href="<?php echo esc_url($p['url']); ?>" class="proj group block <?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?>" data-group="<?php echo esc_attr($p['group']); ?>">
  <div class="relative overflow-hidden rounded-2xl bg-surface">
    <?php if ($p['cover']) : ?>
      <?php echo ampro_project_img($p['cover'], $p, 'large', 'object-cover transition-[scale] duration-700 group-hover:scale-[1.04] ' . $img); ?>
    <?php else : ?>
      <?php ampro_ph('Proyecto sin foto', 'transition-[scale] duration-700 group-hover:scale-[1.04] ' . $img); ?>
    <?php endif; ?>
    <?php if (!$p['ok']) : ?>
      <span class="absolute top-4 left-4 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-ink">Sin permiso de publicar · solo editores</span>
    <?php endif; ?>
    <span class="absolute right-4 bottom-4 grid size-12 translate-y-2 place-items-center rounded-full bg-white text-ink opacity-0 transition-[opacity,translate] duration-300 group-hover:translate-y-0 group-hover:opacity-100" aria-hidden="true"><?php echo ampro_icon('arrow', 'size-5 -rotate-45'); ?></span>
  </div>
  <?php if ($p['label']) : ?><span class="lbl mt-[18px] mb-1.5 block text-action-deep"><?php echo esc_html($p['label']); ?></span><?php endif; ?>
  <h3 class="text-2xl"><?php echo esc_html($p['title']); ?></h3>
  <?php if ($p['line']) : ?><p class="mt-1.5 text-[15px] text-muted"><?php echo esc_html($p['line']); ?></p><?php endif; ?>
</a>
