<?php
/**
 * Reviews (BRIEF §4.0): Trustindex with Google reviews. No hand-written stars or counts.
 * Args: title (default: the §4.0 title), class.
 * Until the Trustindex shortcode exists only editors see placeholder cards.
 * "#revreel" + [data-reel] are motion.js hooks (arrows and mouse drag).
 */
$b = ampro_business();
if (!$b['trustindex'] && !ampro_dev()) return;
$title = isset($args['title']) ? $args['title'] : 'What homeowners and property managers say.';
$slots = isset($args['slots']) ? $args['slots'] : array('Exterior · Menifee', 'Interior · Perris', 'Apartment turn · Moreno Valley', 'Epoxy · Temecula', 'Cabinets · Riverside');
?>
<section class="revs <?php echo esc_attr(isset($args['class']) ? $args['class'] : 'py-[72px] md:py-[120px]'); ?>">
  <div class="wrap mb-10 grid items-end gap-10 md:grid-cols-[1fr_auto]">
    <div>
      <span class="eyebrow">Reviews</span>
      <h2 class="h2-xl max-w-[900px]"><?php echo esc_html($title); ?></h2>
    </div>
    <div class="hidden gap-2.5 md:flex">
      <button type="button" class="reel-btn" data-reel="-1" aria-label="Previous reviews"><?php echo ampro_icon('arrow-left'); ?></button>
      <button type="button" class="reel-btn" data-reel="1" aria-label="Next reviews"><?php echo ampro_icon('arrow'); ?></button>
    </div>
  </div>

  <?php if ($b['trustindex']) : ?>
    <div class="wrap"><?php echo do_shortcode($b['trustindex']); ?></div>
  <?php else : ?>
    <?php // TODO: [PENDIENTE: Google Business Profile + Trustindex] 3–5 real reviews, word for word. Editors only. ?>
    <div class="reel" id="revreel">
      <?php foreach ($slots as $i => $slot) : ?>
        <div class="flex min-h-[280px] flex-none basis-[84vw] snap-start flex-col rounded-2xl p-[30px] md:basis-[400px] <?php echo $i === 0 ? 'bg-brand text-white' : 'bg-surface'; ?>">
          <p class="mb-auto text-lg leading-[1.45] opacity-70">Reseña real de Google, palabra por palabra (Trustindex).</p>
          <div class="mt-6 flex items-center gap-3">
            <i class="size-10 rounded-full bg-line"></i>
            <div><b>Nombre como aparece</b><small class="block text-[13px] opacity-70"><?php echo esc_html($slot); ?></small></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($b['review_url']) : ?>
    <div class="wrap mt-2.5"><a href="<?php echo esc_url($b['review_url']); ?>" class="lbl text-action-deep hover:underline" target="_blank" rel="noopener">Leave a review →</a></div>
  <?php endif; ?>
</section>
