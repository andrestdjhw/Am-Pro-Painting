<?php
/**
 * FAQ — /faq/ (BRIEF §4.15): all 18 questions, one FAQPage schema for the page.
 * Questions that still need a confirmation (#5 warranty, #13 vendor packet, #17 Spanish, #18 RRP)
 * are left out by ampro_faqs() until their flag is true; #4 shows only its confirmed sentence.
 * Groups use the site's own section names (nav labels). The index uses src/lib/scrollSpy.js.
 */

get_header();

// TODO: [PENDIENTE] the brief gives no H1 or intro for /faq/; the page name is used as H1.
$groups = array(
  'residential' => array('Residential', array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 17, 18)),
  'commercial'  => array('Commercial', array(11, 12, 13, 14)),
  'epoxy'       => array('Epoxy Floors', array(15, 16)),
);
$all = array();
foreach ($groups as $key => $g) {
  $groups[$key][1] = ampro_faqs($g[1]);
  $all += $groups[$key][1];
}
$groups = array_filter($groups, function ($g) { return !empty($g[1]); });
?>

<section class="bg-surface pt-8 pb-14 md:pt-12 md:pb-20">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <div class="hero-copy flex flex-wrap items-end justify-between gap-8">
      <h1 class="text-[56px] leading-none font-extrabold md:text-[clamp(72px,9vw,150px)]">FAQ</h1>
      <nav class="spy" aria-label="FAQ" data-spy>
        <ol class="flex flex-wrap gap-2">
          <?php foreach ($groups as $key => $g) : ?>
            <li><a href="#<?php echo esc_attr($key); ?>" class="block rounded-full border-[1.5px] border-line bg-white px-[18px] py-2.5 text-[15px] font-bold transition-colors duration-300 hover:border-ink"><?php echo esc_html($g[0]); ?></a></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    </div>
  </div>
</section>

<?php foreach ($groups as $key => $g) : $first = true; ?>
<section id="<?php echo esc_attr($key); ?>" class="scroll-mt-24 border-b border-line py-[64px] last-of-type:border-0 md:py-[100px]">
  <div class="wrap grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <h2 class="h2-xl"><?php echo esc_html($g[0]); ?></h2>
    </div>
    <div>
      <?php foreach ($g[1] as $n => $f) : ?>
        <details class="faq-item" id="q<?php echo (int) $n; ?>"<?php echo $first ? ' open' : ''; ?>>
          <summary><?php echo esc_html($f['q']); ?></summary>
          <p><?php echo esc_html($f['a']); ?></p>
        </details>
      <?php $first = false; endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?php
ampro_print_schema(ampro_faq_schema($all));
get_template_part('template-parts/cta-band');

get_footer();
