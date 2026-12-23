<?php
/**
 * 404 (BRIEF §5.5). WordPress sends the 404 status before this template.
 */

get_header();

$links = array(
  array('Residential Painting', '/residential-painting/'),
  array('Commercial Painting', '/commercial-painting/'),
  array('Epoxy Floors', '/epoxy-flooring/'),
  array('Free Estimate', '/free-estimate/'),
);
?>

<section class="relative overflow-hidden bg-surface py-[90px] md:py-[150px]">
  <!-- A wall being rolled over: three fresh coats slide across, then the headline. Decorative only. -->
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <span class="coat absolute inset-y-0 left-0 w-1/3 bg-tint/50"></span>
    <span class="coat absolute inset-y-0 left-1/3 w-1/3 bg-tint/30 [animation-delay:.15s]"></span>
    <span class="coat absolute inset-y-0 left-2/3 w-1/3 bg-tint/15 [animation-delay:.3s]"></span>
  </div>

  <div class="wrap hero-copy relative">
    <span class="block font-display text-[110px] leading-[.8] font-extrabold tracking-[-.05em] text-ink/10 md:text-[220px]" aria-hidden="true">404</span>
    <h1 class="mt-4 max-w-[900px] text-[44px] font-extrabold md:text-[clamp(56px,6vw,96px)]">This page got painted over.</h1>
    <p class="mt-6 max-w-[640px] text-lg text-muted md:text-xl">The page you are looking for moved or no longer exists. Try one of these:</p>
    <ul class="mt-8 flex flex-wrap gap-2.5">
      <?php foreach ($links as $l) : ?>
        <li><a href="<?php echo esc_url(ampro_url($l[1])); ?>" class="group inline-flex items-center gap-2 rounded-full border-[1.5px] border-line bg-white px-5 py-3 text-[15px] font-bold transition-colors duration-300 hover:border-ink hover:bg-ink hover:text-white"><?php echo esc_html($l[0]); ?> <?php echo ampro_icon('arrow', 'size-4 transition-transform duration-300 group-hover:translate-x-0.5'); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-action mt-10">Go to the homepage <span class="arr">→</span></a>
  </div>
</section>

<?php
get_footer();
