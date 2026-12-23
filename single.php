<?php
/**
 * Blog article — /blog/{slug}/ (BRIEF §5.10): byline "Antonio Martínez, AM PRO Painting", date,
 * real photo, contents built from the H2s, internal link to the service page, CTA at the end.
 */

get_header();

while (have_posts()) : the_post();
  $id = get_the_ID();
  list($content, $toc) = ampro_post_toc(apply_filters('the_content', get_the_content()));
  $service = ampro_post_service($id);
  $draft = get_post_status() !== 'publish';
?>

<section class="bg-surface pt-8 pb-12 md:pt-12 md:pb-16">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <?php if ($draft) ampro_dev_note('Borrador: falta el cuerpo del artículo (600–900 palabras) y la foto real. Los visitantes no lo ven.'); ?>
    <div class="hero-copy max-w-[1000px]">
      <h1 class="text-[38px] leading-[1.05] font-extrabold md:text-[clamp(46px,4.6vw,72px)]"><?php the_title(); ?></h1>
      <p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-[15px] font-semibold text-muted">
        <span class="grid size-9 place-items-center rounded-full bg-ink font-display text-xs font-extrabold text-white" aria-hidden="true">AM</span>
        <span class="text-ink"><?php echo esc_html(ampro_byline()); ?></span>
        <span aria-hidden="true">·</span>
        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
      </p>
    </div>
  </div>
</section>

<div class="wrap -mt-2 md:-mt-4">
  <?php if (has_post_thumbnail()) : ?>
    <?php the_post_thumbnail('full', array('class' => 'aspect-[16/8] w-full rounded-[18px] object-cover', 'loading' => 'eager')); ?>
  <?php else : ?>
    <?php ampro_ph('Foto real del artículo (sin stock ni IA)', 'aspect-[16/8] w-full rounded-[18px]'); ?>
  <?php endif; ?>
</div>

<section class="py-[56px] md:py-[90px]">
  <div class="wrap grid gap-12 lg:grid-cols-[260px_1fr] lg:gap-20">
    <?php if ($toc) : ?>
      <nav class="self-start lg:sticky lg:top-28" aria-label="<?php the_title_attribute(); ?>" data-spy>
        <ol class="grid gap-1 border-l border-line">
          <?php foreach ($toc as $i => $t) : ?>
            <li><a href="#<?php echo esc_attr($t[0]); ?>" class="-ml-px block border-l-2 border-transparent py-1.5 pl-4 text-[14px] font-semibold text-muted transition-colors hover:text-ink [&.on]:border-ink [&.on]:bg-transparent [&.on]:text-ink"><?php echo esc_html($t[1]); ?></a></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php else : ?>
      <div></div>
    <?php endif; ?>

    <div class="min-w-0">
      <article class="prose prose-lg max-w-[720px] prose-headings:scroll-mt-28 prose-headings:font-display prose-headings:font-extrabold prose-headings:text-ink prose-h2:mt-14 prose-p:text-muted prose-a:font-bold prose-a:text-ink prose-strong:text-ink prose-li:text-muted prose-img:rounded-[14px]">
        <?php echo $content; // the_content filters already applied ?>
      </article>

      <?php if ($service) : ?>
        <a href="<?php echo esc_url(ampro_url($service[0])); ?>" class="group mt-14 flex max-w-[720px] items-center justify-between gap-6 rounded-[18px] bg-ink p-7 text-white transition-colors duration-300 hover:bg-brand md:p-9">
          <span>
            <b class="block font-display text-[24px] leading-tight md:text-[30px]"><?php echo esc_html($service[1]); ?></b>
            <?php if ($service[2]) : ?><span class="mt-2 block text-tint"><?php echo esc_html($service[2]); ?></span><?php endif; ?>
          </span>
          <span class="grid size-12 flex-none place-items-center rounded-full bg-white text-ink transition-[rotate] duration-300 group-hover:-rotate-45"><?php echo ampro_icon('arrow', 'size-5'); ?></span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
endwhile;

get_template_part('template-parts/cta-band');

get_footer();
