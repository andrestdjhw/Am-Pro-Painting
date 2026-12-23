<?php
/**
 * Blog — /blog/ (BRIEF §5.10). Lists posts (inc/blog.php). Visitors see published posts only;
 * editors also see drafts, marked. While nothing is published the page is noindex.
 */

get_header();

$dev   = ampro_dev();
$paged = max(1, (int) get_query_var('paged'));
$q     = ampro_blog_query($paged);
// TODO: [PENDIENTE] the brief gives no H1 or intro for /blog/; the page name is used as H1.
?>

<section class="bg-surface pt-8 pb-14 md:pt-12 md:pb-20">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="hero-copy">
      <h1 class="text-[56px] leading-none font-extrabold md:text-[clamp(72px,9vw,150px)]">Blog</h1>
    </div>
  </div>
</section>

<section class="py-[72px] md:py-[110px]">
  <div class="wrap">
    <?php if ($q->have_posts()) : ?>
      <div class="grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
        <?php $i = 0; while ($q->have_posts()) : $q->the_post();
          $id = get_the_ID();
          $lead = $i === 0 && $paged === 1;
          $draft = get_post_status() !== 'publish'; ?>
          <a href="<?php echo esc_url(ampro_post_url($id)); ?>" class="proj group block <?php echo $lead ? 'md:col-span-2 lg:col-span-3 lg:grid lg:grid-cols-[1.3fr_1fr] lg:items-center lg:gap-14' : ''; ?>">
            <div class="relative overflow-hidden rounded-2xl">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('class' => 'w-full object-cover transition-[scale] duration-700 group-hover:scale-[1.04] ' . ($lead ? 'aspect-[16/10]' : 'aspect-[4/3]'))); ?>
              <?php else : ?>
                <?php ampro_ph('Foto real del artículo', 'w-full transition-[scale] duration-700 group-hover:scale-[1.04] ' . ($lead ? 'aspect-[16/10]' : 'aspect-[4/3]')); ?>
              <?php endif; ?>
              <?php if ($draft) : ?><span class="absolute top-4 left-4 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-ink">Borrador · solo editores</span><?php endif; ?>
            </div>
            <div>
              <span class="lbl mt-[18px] mb-2 block text-muted"><?php echo $draft ? 'Draft' : esc_html(get_the_date()); ?></span>
              <h2 class="<?php echo $lead ? 'text-[32px] md:text-[44px]' : 'text-2xl'; ?> leading-tight font-extrabold transition-colors group-hover:text-brand-2"><?php the_title(); ?></h2>
              <?php if (has_excerpt()) : ?><p class="mt-3 text-muted <?php echo $lead ? 'text-lg md:text-xl' : 'text-[15px]'; ?>"><?php echo esc_html(wp_trim_words(get_the_excerpt(), $lead ? 50 : 24, '…')); ?></p><?php endif; ?>
            </div>
          </a>
        <?php $i++; endwhile; wp_reset_postdata(); ?>
      </div>

      <?php if ($q->max_num_pages > 1) : ?>
        <nav class="mt-16 flex justify-center gap-2" aria-label="Blog pages">
          <?php echo paginate_links(array('total' => $q->max_num_pages, 'current' => $paged, 'base' => trailingslashit(get_permalink()) . 'page/%#%/', 'format' => '', 'prev_text' => '←', 'next_text' => '→')); ?>
        </nav>
      <?php endif; ?>
    <?php else : ?>
      <?php /* TODO: [PENDIENTE] publish the four articles once their body (600–900 words) is approved. Visitors see only the H1 and the CTA until then. */ ?>
      <?php ampro_dev_note('No hay artículos publicados todavía.'); ?>
    <?php endif; ?>
  </div>
</section>

<?php
get_template_part('template-parts/cta-band');

get_footer();
