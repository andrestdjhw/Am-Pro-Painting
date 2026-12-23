<?php
/**
 * Fallback template. Each page of the site map (BRIEF §3) gets its own template;
 * this one only renders plain WordPress content until then.
 */

get_header(); ?>

<div class="wrap py-16 md:py-24">
  <div class="prose prose-lg max-w-3xl prose-headings:font-display prose-headings:tracking-tight">
    <?php if (have_posts()) :
      while (have_posts()) : the_post(); ?>
        <article <?php post_class('mb-16'); ?>>
          <?php if (is_singular()) : ?>
            <h1><?php the_title(); ?></h1>
          <?php else : ?>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php endif; ?>
          <?php the_content(); ?>
        </article>
      <?php endwhile;
    endif; ?>
  </div>
</div>

<?php get_footer();
