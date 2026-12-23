<?php
/**
 * Breadcrumbs. Usage: get_template_part('template-parts/breadcrumbs', null, array('class' => '...'));
 */
$trail = ampro_breadcrumb_trail();
$last = count($trail) - 1;
?>
<nav aria-label="Breadcrumb" class="<?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?>">
  <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] font-semibold text-muted">
    <?php foreach ($trail as $i => $crumb) : ?>
      <li class="flex items-center gap-2">
        <?php if ($i < $last) : ?>
          <a href="<?php echo esc_url($crumb[1]); ?>" class="hover:text-ink"><?php echo esc_html($crumb[0]); ?></a>
          <span aria-hidden="true">/</span>
        <?php else : ?>
          <span aria-current="page" class="text-ink"><?php echo esc_html($crumb[0]); ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
