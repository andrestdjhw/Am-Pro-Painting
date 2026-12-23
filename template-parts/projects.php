<?php
/**
 * Projects reel (Home and service pages). Args: types (project types to show, e.g. array('Interior')),
 * slots (editor placeholder labels while there are no real projects), class.
 * Real projects with publish permission are shown to everyone (inc/projects.php); until one exists,
 * only editors see placeholder slots. "#projreel" + [data-reel2] are motion.js hooks.
 */
$projects = ampro_get_projects(isset($args['types']) ? $args['types'] : array(), 8, isset($args['city']) ? $args['city'] : '');
if (!$projects && !ampro_dev()) return;
// TODO: [PENDIENTE: proyectos reales] placeholders below are editors-only.
$slots = isset($args['slots']) ? $args['slots'] : array('Apartment turn · Moreno Valley', 'Interior · Perris', 'Epoxy · Temecula', 'HOA · Menifee', 'Cabinets · Riverside');
?>
<section class="projs <?php echo esc_attr(isset($args['class']) ? $args['class'] : 'py-[72px] md:py-[120px]'); ?>">
  <div class="wrap mb-9 flex items-end justify-between gap-6">
    <div>
      <span class="eyebrow">Projects</span>
      <h2 class="h2-xl">Recent work in<br class="hidden md:block"> Riverside County.</h2>
    </div>
    <div class="flex items-center gap-3.5">
      <div class="hidden gap-2.5 md:flex">
        <button type="button" class="reel-btn" data-reel2="-1" aria-label="Previous projects"><?php echo ampro_icon('arrow-left'); ?></button>
        <button type="button" class="reel-btn" data-reel2="1" aria-label="Next projects"><?php echo ampro_icon('arrow'); ?></button>
      </div>
      <a href="<?php echo esc_url(ampro_url('/projects/')); ?>" class="btn btn-ghost hidden sm:inline-flex">See all projects <span class="arr">→</span></a>
    </div>
  </div>
  <div class="reel" id="projreel">
    <?php if ($projects) : ?>
      <?php foreach ($projects as $i => $p) :
        get_template_part('template-parts/project-card', null, array(
          'p'     => $p,
          'class' => 'flex-none snap-start basis-[80vw] ' . ($i % 3 === 0 ? 'md:basis-[720px]' : 'md:basis-[460px]'),
          'img'   => 'h-[380px] w-full md:h-[520px]',
        ));
      endforeach; ?>
    <?php else : ?>
      <?php foreach ($slots as $i => $label) : $wide = $i % 3 === 0; ?>
        <a href="<?php echo esc_url(ampro_url('/projects/')); ?>" class="group flex-none snap-start basis-[80vw] <?php echo $wide ? 'md:basis-[720px]' : 'md:basis-[460px]'; ?>">
          <div class="overflow-hidden rounded-2xl"><?php ampro_ph('Foto real', 'h-[380px] transition-[scale] duration-500 group-hover:scale-[1.03] md:h-[520px]'); ?></div>
          <span class="lbl mt-[18px] mb-1.5 block text-action-deep"><?php echo esc_html($label); ?></span>
          <h3 class="text-2xl">Caso real pendiente</h3>
          <p class="mt-1.5 text-[15px] text-muted">Alcance en una línea.</p>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
