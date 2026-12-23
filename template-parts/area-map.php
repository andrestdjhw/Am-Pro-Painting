<?php
/**
 * Schematic service-area map: Perris at the center, rings at 10 and 20 miles, one dot per city
 * (ampro_cities(), so Murrieta stays hidden until confirmed). Decorative placement only; the
 * printed distances are the ones in BRIEF §4.1. ".map-pin" is the pulse hook (motion.css).
 * Labels are hidden below 640px (dots only): pages using the map list the cities next to it.
 * Args: current (city name to highlight), compact (true → dots only; the caller prints a caption),
 *   class (wrapper classes, sets the size).
 */
$b       = ampro_business();
$pos     = ampro_city_positions();
$current = isset($args['current']) ? $args['current'] : '';
$compact = !empty($args['compact']);
$west    = array('Riverside', 'Lake Elsinore', 'Wildomar', 'Canyon Lake');
$k       = 2; // % of the box per mile (21 mi ≈ 42%)
// TODO: replace with a real static map (grayscale) of Riverside County if the client wants one.
?>
<div class="amap relative aspect-square overflow-hidden rounded-[18px] bg-surface <?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?>">
  <div class="absolute inset-0 bg-[linear-gradient(var(--color-line)_1px,transparent_1px),linear-gradient(90deg,var(--color-line)_1px,transparent_1px)] bg-size-[40px_40px] opacity-60" aria-hidden="true"></div>
  <?php foreach (array(10, 20) as $ring) : ?>
    <div class="absolute top-1/2 left-1/2 -translate-1/2 rounded-full border-[1.5px] border-dashed border-brand-2/60" style="width: <?php echo $ring * $k * 2; ?>%; height: <?php echo $ring * $k * 2; ?>%" aria-hidden="true"></div>
  <?php endforeach; ?>

  <ul>
    <?php foreach (ampro_cities() as $c) :
      if ($c['name'] === 'Perris' || !isset($pos[$c['name']])) continue;
      list($deg, $mi) = $pos[$c['name']];
      $x = 50 + sin(deg2rad($deg)) * $mi * $k;
      $y = 50 - cos(deg2rad($deg)) * $mi * $k;
      $on = $c['name'] === $current;
      $left = in_array($c['name'], $west, true);
      $tag = !empty($c['slug']) ? 'a' : 'span';
      $href = !empty($c['slug']) ? ' href="' . esc_url(ampro_url('/service-areas/' . $c['slug'] . '/')) . '"' : ''; ?>
      <li class="absolute" style="left: <?php echo round($x, 2); ?>%; top: <?php echo round($y, 2); ?>%">
        <<?php echo $tag . $href; ?> class="group absolute top-0 left-0 flex -translate-y-1/2 items-center gap-2 whitespace-nowrap <?php echo $left ? '-translate-x-full flex-row-reverse pr-0' : ''; ?>">
          <span class="relative <?php echo $left ? 'translate-x-1/2' : '-translate-x-1/2'; ?> block size-3 flex-none rounded-full border-2 border-white <?php echo $on ? 'bg-action' : 'bg-brand-2'; ?> shadow"></span>
          <span class="<?php echo $compact ? 'sr-only' : 'max-sm:sr-only'; ?> rounded-full px-2.5 py-1 text-[12px] font-bold transition-colors md:text-[13px] <?php echo $on ? 'bg-ink text-white' : 'bg-white/90 text-ink' . (!empty($c['slug']) ? ' group-hover:bg-ink group-hover:text-white' : ''); ?>">
            <?php echo esc_html($c['name']); ?><?php if (!empty($c['note'])) : ?> <span class="font-semibold opacity-60"><?php echo esc_html($c['note']); ?></span><?php endif; ?>
          </span>
        </<?php echo $tag; ?>>
      </li>
    <?php endforeach; ?>
  </ul>

  <a href="<?php echo esc_url($b['maps_url']); ?>" target="_blank" rel="noopener" data-track="directions" class="map-pin absolute top-1/2 left-1/2 -translate-1/2 rounded-full bg-action px-3.5 py-2 text-[13px] font-extrabold text-on-action <?php echo $current === 'Perris' ? 'ring-4 ring-action/25' : ''; ?>">PERRIS</a>
</div>
