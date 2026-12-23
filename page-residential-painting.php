<?php
/**
 * Residential Painting (hub) — /residential-painting/ (BRIEF §4.2).
 */

get_header();

get_template_part('template-parts/page-hero', null, array(
  'eyebrow' => 'Residential painting',
  'title'   => 'House painting with nothing left to guess.',
  'intro'   => 'Painting a home should not mean wondering what is under the drop cloth. Before we start, you get a written scope: rooms or walls, repairs, products, colors and sheen. During the job, your home is covered and cleaned up every day. At the end, we walk it with you.',
  'buttons' => array(
    array('Get a Free Estimate', ampro_url('/free-estimate/'), 'action', 'home'),
    array('Book a Free Color Consultation', ampro_url('/free-estimate/?type=color'), 'ghost', 'home'),
  ),
  'photo'   => 'Foto: sala o cocina terminada',
  'alt'     => 'Living room freshly painted by AM PRO Painting in Riverside County',
  'scope'   => true,
));

// Cards: one line each, taken from the H1 of each page (BRIEF §4.2).
$services = array(
  array('Interior Painting', 'Interior painting with your home protected first.', '/residential-painting/interior-painting/', 'Foto: interior terminado'),
  array('Exterior Painting', 'Exterior painting built for Inland Empire sun.', '/residential-painting/exterior-painting/', 'Foto: exterior de stucco'),
  array('Cabinet & Stair Rail Painting', 'New-looking cabinets and stair rails, without the remodel.', '/residential-painting/cabinet-painting/', 'Foto: gabinetes de cocina'),
  array('Repairs & Surface Prep', 'The repairs that make paint last.', '/repairs-and-prep/', 'Foto: parche de drywall'),
  array('Color Consultation', 'Choose your colors with someone who has seen them on real walls.', '/color-consultation/', 'Foto: muestras de color en pared'),
);
?>

<!-- ===== 01 What we paint (bento) ===== -->
<section class="py-[72px] md:py-[120px]">
  <div class="wrap">
    <span class="eyebrow">01</span>
    <h2 class="h2-xl mb-10 md:mb-14">What we paint</h2>
    <div class="grid gap-4 md:grid-cols-6 md:gap-5">
      <?php foreach ($services as $i => $s) : $big = $i < 2; ?>
        <a href="<?php echo esc_url(ampro_url($s[2])); ?>" class="group relative flex flex-col overflow-hidden rounded-[18px] border border-line bg-white transition-[border-color,translate,box-shadow] duration-300 hover:-translate-y-1 hover:border-ink hover:shadow-[0_24px_50px_-30px_rgba(0,0,0,.4)] <?php echo $big ? 'md:col-span-3' : 'md:col-span-2'; ?>">
          <div class="overflow-hidden">
            <?php ampro_ph($s[3], ($big ? 'h-[260px] md:h-[360px]' : 'h-[220px]') . ' transition-[scale] duration-500 group-hover:scale-[1.03]'); ?>
          </div>
          <div class="flex flex-1 items-end justify-between gap-6 p-6 md:p-7">
            <div>
              <h3 class="<?php echo $big ? 'text-[28px] md:text-[34px]' : 'text-2xl'; ?> font-extrabold"><?php echo esc_html($s[0]); ?></h3>
              <p class="mt-2 text-[15px] text-muted md:text-base"><?php echo esc_html($s[1]); ?></p>
            </div>
            <span class="grid size-11 flex-none place-items-center rounded-full border-[1.5px] border-line transition-[background-color,color,border-color,rotate] duration-300 group-hover:-rotate-45 group-hover:border-action group-hover:bg-action group-hover:text-on-action"><?php echo ampro_icon('arrow'); ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== 02 Protected / 03 Repaired: two sheets of the scope ===== -->
<section class="bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid gap-5 lg:grid-cols-2">
    <?php foreach (array(
      array('02', 'What gets protected', array('Floors and carpets covered with drop cloths and paper', 'Furniture moved and wrapped', 'Outlets, switch plates and hardware removed and replaced', 'Windows, fixtures and landscaping masked or covered', 'Work areas cleaned at the end of each day')),
      array('03', 'What gets repaired before we paint', array('Nail holes and dents', 'Drywall cracks and patches with texture matched', 'Wood rot on trim and fascia (minor carpentry)', 'Peeling and failing paint scraped and primed', 'Hairline stucco cracks')),
    ) as $sheet) : ?>
      <div class="rounded-[18px] border border-line bg-white p-7 md:p-10">
        <div class="mb-8 flex items-center justify-between border-b border-dashed border-line pb-5">
          <span class="eyebrow mb-0"><?php echo esc_html($sheet[0]); ?></span>
          <span class="lbl text-muted">Scope sheet</span>
        </div>
        <h2 class="mb-8 text-[32px] font-extrabold md:text-[44px]"><?php echo esc_html($sheet[1]); ?></h2>
        <?php get_template_part('template-parts/checklist', null, array('items' => $sheet[2])); ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== 04 Ready to sell, or staying for years? ===== -->
<section class="bg-ink py-[72px] text-white md:py-[120px]">
  <div class="wrap grid items-end gap-10 lg:grid-cols-2 lg:gap-20">
    <div>
      <span class="eyebrow text-tint">04</span>
      <h2 class="h2-xl">Ready to sell, or staying for years?</h2>
    </div>
    <p class="text-xl leading-relaxed text-white/75 md:text-2xl">Tell us. If you are listing soon, we focus on clean, neutral colors and the rooms buyers see first. If you are staying, we talk about durability, washable finishes and colors you will still like in five years.</p>
  </div>
</section>

<?php
get_template_part('template-parts/brands');
get_template_part('template-parts/projects', null, array('types' => array('Interior', 'Exterior', 'Cabinets'), 'slots' => array('Exterior · Menifee', 'Interior · Perris', 'Cabinets · Riverside', 'Exterior · Temecula', 'Interior · Moreno Valley')));
get_template_part('template-parts/reviews', null, array('class' => 'pb-[72px] md:pb-[120px]'));
get_template_part('template-parts/faq', null, array('numbers' => array(1, 2, 5, 6, 7), 'class' => 'pb-[72px] md:pb-[120px]'));
get_template_part('template-parts/cta-band');

get_footer();
