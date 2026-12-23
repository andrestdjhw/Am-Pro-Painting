<?php
/**
 * Thank You — /thank-you/ (BRIEF §5.2). Forms redirect here after a successful send.
 * noindex is set in inc/pages.php.
 */

get_header();

$b = ampro_business();
?>

<section class="bg-surface py-20 md:py-32">
  <div class="wrap hero-copy max-w-[820px] text-center">
    <span class="mx-auto mb-8 grid size-16 place-items-center rounded-full bg-action text-on-action"><?php echo ampro_icon('check', 'size-8'); ?></span>
    <h1 class="text-[42px] font-extrabold md:text-[clamp(52px,5.4vw,80px)]">Thanks, we got your request.</h1>
    <p class="mx-auto mt-6 max-w-[560px] text-lg text-muted md:text-xl">We will call you to schedule your walk-through. If you need us sooner, call <?php ampro_tel_link('phone', 'cta', 'font-bold text-ink underline'); ?>.</p>
    <div class="mt-10 flex flex-wrap justify-center gap-3.5">
      <?php ampro_tel_link('phone', 'cta', 'btn btn-action', 'Call ' . esc_html($b['phone']['display'])); ?>
    </div>
  </div>
</section>

<?php get_footer();
