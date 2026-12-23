<?php
/**
 * Phase closeout report (Home v3 §4.1): rows tick one by one, then the signature writes itself.
 * Marked "Example": no real names. "#report", ".ri", ".cb", ".sig .line i" are motion.js hooks,
 * so use it once per page. Args: class.
 */
$report_rows = array(
  array('Resident notice sent', 'Mgmt'),
  array('Walkways and vehicles protected', 'AM PRO'),
  array('Stucco cracks repaired', 'AM PRO'),
  array('Body, trim and doors painted', 'AM PRO'),
  array('Punch list closed', 'Both'),
  array('Photos sent to manager', 'AM PRO'),
);
?>
<div class="report <?php echo esc_attr(isset($args['class']) ? $args['class'] : ''); ?> rounded-2xl bg-white p-[22px] text-ink shadow-[0_40px_80px_-30px_rgba(0,0,0,.6)] md:p-[30px]" id="report">
      <header class="mb-2 flex justify-between border-b border-line pb-3.5">
        <div><b class="font-display text-[22px]">Phase closeout</b><small class="block text-[13px] text-muted">Building C · exterior repaint · Example</small></div>
        <span class="self-start rounded-full bg-tint px-2.5 py-[5px] text-xs font-extrabold text-brand">COMPLETE</span>
      </header>
      <?php foreach ($report_rows as $r) : ?>
        <div class="ri grid grid-cols-[24px_1fr_auto] items-center gap-3 border-b border-dashed border-line py-3 text-[15px]">
          <span class="cb grid size-[22px] place-items-center rounded-md border-2 border-line text-[13px] font-extrabold text-transparent">✓</span>
          <span><?php echo esc_html($r[0]); ?></span>
          <small class="text-[13px] text-muted"><?php echo esc_html($r[1]); ?></small>
        </div>
      <?php endforeach; ?>
      <div class="sig mt-5 flex items-end justify-between">
        <div class="line relative h-10 w-[220px] border-b-[1.5px] border-ink"><i class="absolute bottom-1 left-1.5 text-[30px] whitespace-nowrap text-brand-2 not-italic">Property Manager</i></div>
        <small class="text-xs text-muted">Accepted · date</small>
      </div>
    </div>
