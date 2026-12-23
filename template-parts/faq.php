<?php
/**
 * FAQ accordion + FAQPage schema. Args: numbers (FAQ numbers from BRIEF §4.15), class.
 * Items that still need a client confirmation are skipped by ampro_faqs().
 * "details.faq-item" is the motion.js reveal hook.
 */
$faqs = ampro_faqs(isset($args['numbers']) ? $args['numbers'] : array(1, 2, 4, 11));
if (!$faqs) return;
?>
<section class="<?php echo esc_attr(isset($args['class']) ? $args['class'] : 'py-[72px] md:py-[120px]'); ?>">
  <div class="wrap grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div>
      <span class="eyebrow">FAQ</span>
      <?php // TODO: [CONFIRMAR con Eunice] this heading comes from mockup v3, not from the brief. ?>
      <h2 class="h2-xl">Questions we hear before every estimate.</h2>
    </div>
    <div>
      <?php $first = true; foreach ($faqs as $f) : ?>
        <details class="faq-item"<?php echo $first ? ' open' : ''; ?>>
          <summary><?php echo esc_html($f['q']); ?></summary>
          <p><?php echo esc_html($f['a']); ?></p>
        </details>
      <?php $first = false; endforeach; ?>
    </div>
  </div>
  <?php ampro_print_schema(ampro_faq_schema($faqs)); ?>
</section>
