<?php
/**
 * Numbered vertical steps; the line fills and each number lights up in order
 * (motion.js: .vsteps .vfill + .step.on). Args: items (strings or [title, text]), dark (bool).
 */
$dark = !empty($args['dark']);
?>
<div class="vsteps relative self-start <?php echo $dark ? 'vsteps-dark' : ''; ?>">
  <span class="absolute top-3 bottom-10 left-[21px] w-0.5 <?php echo $dark ? 'bg-white/15' : 'bg-line'; ?>" aria-hidden="true"><i class="vfill block h-full w-full <?php echo $dark ? 'bg-white' : 'bg-action'; ?>"></i></span>
  <ol>
    <?php foreach ($args['items'] as $i => $item) : ?>
      <li class="step relative flex gap-5 pb-8 last:pb-0">
        <span class="num relative grid size-11 flex-none place-items-center rounded-full border-2 font-display text-[15px] font-extrabold <?php echo $dark ? 'border-white/25 bg-ink text-white/70' : 'border-line bg-white text-muted'; ?>"><?php printf('%02d', $i + 1); ?></span>
        <div class="pt-2">
          <?php if (is_array($item)) : ?>
            <b class="block font-display text-xl leading-tight md:text-2xl"><?php echo esc_html($item[0]); ?></b>
            <p class="mt-1.5 text-[17px] <?php echo $dark ? 'text-white/70' : 'text-muted'; ?>"><?php echo esc_html($item[1]); ?></p>
          <?php else : ?>
            <p class="text-lg leading-snug md:text-xl"><?php echo esc_html($item); ?></p>
          <?php endif; ?>
        </div>
      </li>
    <?php endforeach; ?>
  </ol>
</div>
