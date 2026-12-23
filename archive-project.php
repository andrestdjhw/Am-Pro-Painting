<?php
/**
 * Projects — /projects/ (BRIEF §4.17).
 * Filters: All · Homes · Properties & HOAs · Commercial · Epoxy Floors (src/lib/projectFilter.js;
 * ?type=homes|properties|commercial|epoxy preselects one). Only groups that have projects get a button.
 * Visitors only see projects with publish permission (inc/projects.php).
 */

get_header();

$dev      = ampro_dev();
$projects = array();
while (have_posts()) {
  the_post();
  $projects[] = ampro_project(get_the_ID());
}
wp_reset_postdata();

$groups  = array_unique(array_filter(wp_list_pluck($projects, 'group')));
$filters = array_filter(ampro_project_filters(), function ($key) use ($groups) {
  return $key === 'all' || in_array($key, $groups, true);
}, ARRAY_FILTER_USE_KEY);
?>

<section class="bg-surface pt-8 pb-14 md:pt-12 md:pb-20">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="hero-copy flex flex-wrap items-end justify-between gap-8">
      <div>
        <span class="eyebrow">Projects</span>
        <h1 class="max-w-[900px] text-[42px] font-extrabold md:text-[clamp(48px,5.4vw,88px)]">Projects across Riverside County.</h1>
      </div>
      <?php if (count($filters) > 2) : ?>
        <div class="flex flex-wrap gap-2" role="group" aria-label="Projects" data-pfilters>
          <?php foreach ($filters as $key => $label) : ?>
            <button type="button" class="pf rounded-full border-[1.5px] border-line bg-white px-[18px] py-2.5 text-[15px] font-bold transition-colors duration-300 hover:border-ink" data-pf="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html($label); ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="py-[72px] md:py-[110px]">
  <div class="wrap">
    <?php if ($projects) : ?>
      <div class="columns-1 gap-8 md:columns-2 md:gap-10" data-pgrid>
        <?php foreach ($projects as $i => $p) :
          get_template_part('template-parts/project-card', null, array(
            'p'     => $p,
            'class' => 'mb-14 break-inside-avoid',
            'img'   => 'w-full ' . (in_array($i % 4, array(0, 3), true) ? 'aspect-[4/5]' : 'aspect-[4/3]'),
          ));
        endforeach; ?>
      </div>
    <?php else : ?>
      <?php /* TODO: [PENDIENTE: proyectos reales con permiso de publicar] (BRIEF §1, §4.17). Visitors see only the H1 and the CTA until then. */ ?>
      <?php if ($dev) : ?>
        <?php ampro_dev_note('Aún no hay proyectos. Créalos en Projects → Add project y marca el permiso de publicar. Los visitantes no ven esta sección (y la página queda en noindex) hasta que exista al menos uno.'); ?>
        <div class="mt-8 columns-1 gap-8 md:columns-2 md:gap-10">
          <?php foreach (array('Exterior · Menifee', 'Interior · Perris', 'Apartment turn · Moreno Valley', 'Epoxy · Temecula') as $i => $label) : ?>
            <div class="mb-14 break-inside-avoid">
              <?php ampro_ph('Foto real del proyecto', 'w-full rounded-2xl ' . (in_array($i % 4, array(0, 3), true) ? 'aspect-[4/5]' : 'aspect-[4/3]')); ?>
              <span class="lbl mt-[18px] mb-1.5 block text-action-deep"><?php echo esc_html($label); ?></span>
              <h3 class="text-2xl">Caso real pendiente</h3>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php
get_template_part('template-parts/cta-band');

get_footer();
