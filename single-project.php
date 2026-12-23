<?php
/**
 * Project case — /projects/{slug}/ (BRIEF §4.17).
 * H1 "{Scope} in {City}" · file card (type, city, property, scope, duration only if given) ·
 * The challenge · What we did · Handoff · photos · client review if it exists.
 * ".bafull" is the motion.js before/after hook (drag + hint).
 */

get_header();

$p   = ampro_project(get_queried_object_id());
$dev = ampro_dev();
$commercial = in_array($p['group'], array('properties', 'commercial'), true);

$facts = array_filter(array(
  'Type'     => $p['type'],
  'City'     => $p['city'],
  'Property' => $p['property'],
  'Duration' => $p['duration'], // only when the client gives it (BRIEF §4.17)
));
$story = array_filter(array(
  'The challenge' => $p['challenge'],
  'What we did'   => $p['did'],
  'Handoff'       => $p['handoff'],
));
$photos = array_filter(array('Before' => $p['before'], 'During' => $p['during'], 'After' => $p['after']));
?>

<section class="bg-surface pt-8 pb-12 md:pt-12 md:pb-16">
  <div class="wrap">
    <?php get_template_part('template-parts/breadcrumbs', null, array('class' => 'mb-10 md:mb-14')); ?>
    <?php if (!$p['ok']) ampro_dev_note('Este proyecto no tiene permiso de publicar: los visitantes reciben un 404.'); ?>
    <div class="hero-copy max-w-[1000px]">
      <?php if ($p['label']) : ?><span class="eyebrow"><?php echo esc_html($p['label']); ?></span><?php endif; ?>
      <h1 class="text-[40px] font-extrabold md:text-[clamp(48px,5vw,80px)]"><?php echo esc_html($p['h1']); ?></h1>
      <?php if ($p['line']) : ?><p class="mt-6 max-w-[720px] text-lg text-muted md:text-xl"><?php echo esc_html($p['line']); ?></p><?php endif; ?>
    </div>
  </div>
</section>

<!-- ===== Lead image: before/after slider when both exist, otherwise the cover ===== -->
<?php if ($p['before'] && $p['after']) : ?>
  <div class="bafull relative h-[420px] cursor-ew-resize touch-none overflow-hidden select-none md:h-[720px]" id="bafull">
    <?php echo ampro_project_img($p['before'][0], $p, 'full', 'before pointer-events-none absolute inset-0 size-full object-cover', 'eager'); ?>
    <?php echo ampro_project_img($p['after'][0], $p, 'full', 'after pointer-events-none absolute inset-0 size-full object-cover', 'eager'); ?>
    <span class="absolute top-6 left-6 rounded-full bg-ink/80 px-3.5 py-2 text-xs font-extrabold tracking-[.14em] text-white">BEFORE</span>
    <span class="absolute top-6 right-6 rounded-full bg-action px-3.5 py-2 text-xs font-extrabold tracking-[.14em] text-on-action">AFTER</span>
    <div class="handle absolute inset-y-0 left-1/2 w-[3px] -translate-x-1/2 bg-white"></div>
  </div>
<?php elseif ($p['cover']) : ?>
  <div class="overflow-hidden">
    <?php echo ampro_project_img($p['cover'], $p, 'full', 'h-[420px] w-full object-cover md:h-[720px]', 'eager'); ?>
  </div>
<?php elseif ($dev) : ?>
  <?php ampro_ph('Foto principal del proyecto (o par antes/después)', 'h-[420px] w-full md:h-[640px]'); ?>
<?php endif; ?>

<!-- ===== File card + story ===== -->
<section class="py-[72px] md:py-[110px]">
  <div class="wrap grid gap-12 lg:grid-cols-[380px_1fr] lg:gap-20">
    <aside class="self-start rounded-[18px] border border-line p-7 lg:sticky lg:top-28 md:p-8">
      <?php if ($facts) : ?>
        <dl class="grid gap-5">
          <?php foreach ($facts as $label => $value) : ?>
            <div class="grid grid-cols-[110px_1fr] gap-4 border-b border-dashed border-line pb-4">
              <dt class="lbl pt-1 text-muted"><?php echo esc_html($label); ?></dt>
              <dd class="font-semibold"><?php echo esc_html($value); ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>
      <?php foreach (array('Scope' => $p['scope'], 'Products' => $p['products'], 'Site restrictions' => $p['restrictions']) as $label => $items) : if (!$items) continue; ?>
        <div class="mt-6">
          <span class="lbl text-muted"><?php echo esc_html($label); ?></span>
          <ul class="mt-3 space-y-2.5">
            <?php foreach ($items as $item) : ?>
              <li class="flex gap-3 text-[15px]">
                <span class="mt-0.5 grid size-5 flex-none place-items-center rounded bg-brand-2 text-white"><?php echo ampro_icon('check', 'size-3.5'); ?></span>
                <span><?php echo esc_html($item); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </aside>

    <div class="max-w-[760px]">
      <?php foreach ($story as $title => $text) : ?>
        <div class="border-b border-line py-10 first:pt-0 last:border-0">
          <h2 class="text-[32px] font-extrabold md:text-[44px]"><?php echo esc_html($title); ?></h2>
          <div class="mt-5 space-y-4 text-lg text-muted md:text-xl"><?php echo wpautop(esc_html($text)); ?></div>
        </div>
      <?php endforeach; ?>

      <?php if ($p['review']) : ?>
        <figure class="mt-6 rounded-[18px] bg-ink p-8 text-white md:p-12">
          <blockquote class="font-display text-2xl leading-snug md:text-[30px]">“<?php echo esc_html($p['review']); ?>”</blockquote>
          <?php if ($p['review_by']) : ?><figcaption class="mt-6 text-sm font-bold text-tint">— <?php echo esc_html($p['review_by']); ?></figcaption><?php endif; ?>
        </figure>
      <?php endif; ?>

      <?php if (!$story && $dev) ampro_dev_note('Faltan "The challenge", "What we did" y "Handoff" en este proyecto.'); ?>
    </div>
  </div>
</section>

<!-- ===== Photos: before / during / after ===== -->
<?php if ($photos) : ?>
<section class="bg-surface py-[72px] md:py-[110px]">
  <div class="wrap space-y-14">
    <?php foreach ($photos as $label => $ids) : ?>
      <div>
        <span class="eyebrow"><?php echo esc_html($label); ?></span>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
          <?php foreach ($ids as $i => $att) : ?>
            <a href="<?php echo esc_url(wp_get_attachment_image_url($att, 'full')); ?>" class="group block overflow-hidden rounded-[14px] <?php echo $i === 0 && count($ids) > 2 ? 'col-span-2 row-span-2' : ''; ?>" target="_blank" rel="noopener">
              <?php echo ampro_project_img($att, $p, 'large', 'aspect-square size-full object-cover transition-[scale] duration-700 group-hover:scale-[1.04]'); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<div class="wrap py-12">
  <a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>" class="btn btn-ghost">See all projects <span class="arr">→</span></a>
</div>

<?php
get_template_part('template-parts/cta-band', null, $commercial ? array('variant' => 'commercial') : array());

get_footer();
