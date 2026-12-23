<?php
/**
 * Legal page layout (Privacy Policy, Terms). Args: title (H1), sections (array of [heading, html]),
 * intro (html string or array of paragraphs, optional). Drafts from BRIEF §5.8–5.9, to be reviewed by 828 legal. noindex (inc/pages.php).
 */
$b = ampro_business();
?>
<section class="bg-surface pt-8 pb-12 md:pt-12 md:pb-16">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <?php ampro_dev_note('Borrador del brief: lo revisa quien lleve lo legal en 828 antes de lanzar. Faltan nombre legal y fecha.'); ?>
    <h1 class="text-[44px] leading-none font-extrabold md:text-[clamp(56px,6vw,96px)]"><?php echo esc_html($args['title']); ?></h1>
    <?php if ($b['legal_updated']) : ?>
      <p class="mt-6 text-[15px] font-semibold text-muted">Last updated: <?php echo esc_html($b['legal_updated']); ?>.</p>
    <?php endif; ?>
    <?php /* TODO: [PENDIENTE: {fecha}] "Last updated" shows once ampro_business()['legal_updated'] is set. */ ?>
  </div>
</section>

<section class="py-[56px] md:py-[90px]">
  <div class="wrap grid gap-12 lg:grid-cols-[260px_1fr] lg:gap-20">
    <?php if (count($args['sections']) > 2) : ?>
      <nav class="self-start lg:sticky lg:top-28" aria-label="<?php echo esc_attr($args['title']); ?>" data-spy>
        <ol class="grid gap-1 border-l border-line">
          <?php foreach ($args['sections'] as $sec) : ?>
            <li><a href="#<?php echo esc_attr(sanitize_title($sec[0])); ?>" class="-ml-px block border-l-2 border-transparent py-1.5 pl-4 text-[14px] font-semibold text-muted transition-colors hover:text-ink [&.on]:border-ink [&.on]:text-ink"><?php echo esc_html($sec[0]); ?></a></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php else : ?>
      <div></div>
    <?php endif; ?>

    <div class="max-w-[760px]">
      <?php foreach ((array) (isset($args['intro']) ? $args['intro'] : array()) as $para) : ?>
        <p class="mb-5 text-lg leading-relaxed md:text-xl"><?php echo $para; // trusted template HTML ?></p>
      <?php endforeach; ?>
      <?php foreach ($args['sections'] as $sec) : ?>
        <div id="<?php echo esc_attr(sanitize_title($sec[0])); ?>" class="scroll-mt-28 border-b border-line py-8 last:border-0">
          <h2 class="font-display text-2xl font-extrabold md:text-[28px]"><?php echo esc_html($sec[0]); ?></h2>
          <p class="mt-3 text-lg leading-relaxed text-muted"><?php echo $sec[1]; // trusted template HTML ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
