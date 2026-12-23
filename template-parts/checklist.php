<?php
/**
 * Checklist with the "ticked box" marker (BRIEF §8: check in a brand-2 square).
 * Args: items (strings), class (for the <ul>, e.g. columns), dark (bool, for dark sections).
 */
$dark = !empty($args['dark']);
?>
<ul class="grid gap-x-10 gap-y-3.5 <?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?>">
  <?php foreach ($args['items'] as $item) : ?>
    <li class="flex gap-3 text-[17px] leading-snug">
      <span class="mt-0.5 grid size-[22px] flex-none place-items-center rounded-md <?php echo $dark ? 'bg-white text-brand' : 'bg-brand-2 text-white'; ?>"><?php echo ampro_icon('check', 'size-3.5'); ?></span>
      <span><?php echo esc_html($item); ?></span>
    </li>
  <?php endforeach; ?>
</ul>
