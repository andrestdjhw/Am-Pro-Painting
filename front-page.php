<?php
/**
 * Home — layout v3 "Project file" (_reference/mockup-home-v3.html), copy from BRIEF §4.1.
 *
 * Class names such as .hero-copy, .qs, .marq .track, #revreel, #stage .frame, .s3, .row,
 * #filters, #peek, #report .ri, .bafull, .sys, #disc .tx are motion.js hooks (BRIEF §8b):
 * if you rename one, its animation stops without any error.
 */

get_header();

$b = ampro_business();
$dev = ampro_dev();
?>

<!-- ===== Hero: full-bleed photo/video + 3-step quote starter ===== -->
<section class="hero relative flex items-end pt-24 text-white md:h-[calc(100vh-var(--topbar-h))] md:max-h-[940px] md:min-h-[760px] md:pt-0">
  <div class="absolute inset-0">
    <?php // TODO: [PENDIENTE: foto o video real a todo lo ancho (8–12 s, sin sonido)] — no load animation on it (LCP); use fetchpriority="high". ?>
    <?php ampro_ph('Foto o video real a todo lo ancho (8–12 s, sin sonido): cuadrilla terminando un exterior en Riverside County', 'absolute inset-0 flex items-start justify-end pt-28 md:px-12 md:pt-32', true); ?>
    <div class="hero-shade absolute inset-0"></div>
  </div>

  <div class="wrap relative grid items-end gap-7 pb-9 md:gap-16 md:pb-16 lg:grid-cols-[1.25fr_430px]">
    <div class="hero-copy">
      <span class="lbl opacity-85">Perris, CA · Serving Riverside County since 2020</span>
      <h1 class="mt-[18px] mb-[22px] text-[44px] font-extrabold md:text-[clamp(52px,5.6vw,88px)]">
        <span class="ln"><span>Homes and properties</span></span>
        <span class="ln"><span>painted to a</span></span>
        <span class="ln"><span class="text-tint">written scope.</span></span>
      </h1>
      <p class="max-w-[600px] text-[17px] text-white/85 md:text-xl">AM PRO Painting is a family-owned, licensed painting contractor based in Perris. Before the first coat, you get it in writing: what we protect, what we repair, what we finish and how we hand it back.</p>
      <ul class="mt-7 flex flex-wrap gap-x-[26px] gap-y-1.5 text-sm font-semibold text-white/80">
        <li><span class="text-tint">✓</span> CSLB Lic. #<?php echo esc_html($b['license']); ?></li>
        <li><span class="text-tint">✓</span> Licensed &amp; Bonded</li>
        <li><span class="text-tint">✓</span> Family-owned</li>
        <li><span class="text-tint">✓</span> Free written estimates</li>
      </ul>
    </div>

    <div class="qs rounded-2xl bg-white p-5 text-ink shadow-[0_40px_80px_-30px_rgba(0,0,0,.6)] md:p-[26px]" id="qs" data-hides-mbar>
      <div class="ampro-quote-starter"></div>
    </div>
  </div>
  <span class="absolute bottom-[18px] left-1/2 hidden -translate-x-1/2 text-[11px] font-bold tracking-[.2em] text-white/70 md:block" aria-hidden="true">SCROLL</span>
</section>

<!-- ===== City marquee ===== -->
<div class="marq overflow-hidden border-b border-white/10 bg-brand whitespace-nowrap text-white" aria-hidden="true">
  <div class="track inline-flex py-3.5 font-display text-lg font-bold md:py-[18px] md:text-[22px]">
    <?php foreach (ampro_cities() as $c) : ?>
      <span><?php echo esc_html($c['name']); ?><?php if (!empty($c['note'])) : ?> <em class="-ml-3.5 font-sans text-[15px] font-semibold text-tint not-italic"><?php echo esc_html(strtolower($c['note'])); ?></em><?php endif; ?></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ===== Reviews (Trustindex) ===== -->
<?php get_template_part('template-parts/reviews', null, array('title' => 'Clients who got exactly what the scope said.', 'class' => 'pt-[72px] pb-16 md:pt-[120px] md:pb-[90px]')); ?>

<!-- ===== How we work: sticky photo story ===== -->
<?php
$steps = ampro_steps();
?>
<section class="story bg-surface py-[72px] md:py-[120px]">
  <div class="wrap grid gap-0 md:grid-cols-2 md:gap-20">
    <div>
      <div class="sticky top-16 z-2 -mx-5 h-60 overflow-hidden md:top-[110px] md:mx-0 md:h-[calc(100vh-160px)] md:max-h-[680px] md:rounded-[18px]" id="stage">
        <?php foreach ($steps as $i => $s) : ?>
          <div class="frame absolute inset-0 flex items-start<?php echo $i === 0 ? ' on' : ''; ?>">
            <?php // TODO: [PENDIENTE: foto real del paso] ?>
            <?php ampro_ph('Foto ' . ($i + 1) . ' · ' . $s[2], 'absolute inset-0'); ?>
            <span class="absolute bottom-6 left-6 rounded-full bg-white px-4 py-2.5 text-sm font-bold text-ink"><?php printf('%02d · %s', $i + 1, esc_html($s[0])); ?></span>
          </div>
        <?php endforeach; ?>
        <div class="absolute top-5 right-5 bottom-5 w-1 rounded bg-white/50"><i id="progi" class="block h-1/5 w-full rounded bg-action"></i></div>
      </div>
    </div>

    <div class="pt-10 md:pb-[20vh]">
      <div class="mb-8 md:mb-[12vh]">
        <span class="eyebrow">How we work</span>
        <h2 class="h2-xl">From walk-through<br class="hidden md:block"> to sign-off.</h2>
        <p class="mt-[18px] max-w-[480px] text-[19px] text-muted">Every AM PRO project follows the same five steps, whether it is one bedroom or a building.</p>
      </div>
      <ol class="contents">
        <?php foreach ($steps as $i => $s) : ?>
          <li class="s3 flex flex-col justify-center py-10 md:min-h-[46vh] md:py-0<?php echo $i === 0 ? ' on' : ''; ?>" data-i="<?php echo $i; ?>">
            <span class="font-display text-[15px] font-extrabold tracking-[.1em] text-action-deep"><?php printf('STEP %02d', $i + 1); ?></span>
            <h3 class="mt-2.5 mb-3.5 text-[32px] md:text-[44px]"><?php echo esc_html($s[0]); ?></h3>
            <p class="max-w-[470px] text-[19px] text-ink/80"><?php echo esc_html($s[1]); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<!-- ===== Services: editorial list with photo that follows the cursor ===== -->
<?php
// One line per service, taken from the H1 of each page (BRIEF §4.2).
$services = array(
  array('home', 'Homes', 'Interior Painting', 'Interior painting with your home protected first.', '/residential-painting/interior-painting/', 'Interior terminado'),
  array('home', 'Homes', 'Exterior Painting', 'Exterior painting built for Inland Empire sun.', '/residential-painting/exterior-painting/', 'Exterior de stucco'),
  array('home', 'Homes', 'Cabinet & Stair Rail Painting', 'New-looking cabinets and stair rails, without the remodel.', '/residential-painting/cabinet-painting/', 'Gabinetes de cocina'),
  array('home', 'Homes', 'Repairs & Surface Prep', 'The repairs that make paint last.', '/repairs-and-prep/', 'Parche de drywall'),
  array('home', 'Homes', 'Color Consultation', 'Choose your colors with someone who has seen them on real walls.', '/color-consultation/', 'Muestras de color en pared'),
  array('prop', 'Properties', 'Apartment Turns', 'Units painted and ready before the next move-in.', '/commercial-painting/apartment-turns/', 'Unidad lista para rentar'),
  array('prop', 'Properties', 'HOA & Community Repaints', 'Phased repaints your board can approve and your residents can plan around.', '/commercial-painting/hoa-painting/', 'Comunidad HOA'),
  array('prop', 'Business', 'Commercial Property Repaints', 'Commercial repaints scheduled around your business.', '/commercial-painting/property-repaints/', 'Local comercial'),
  array('floor', 'Floors', 'Epoxy Floors', 'Epoxy floors specified around traffic, concrete and reopening time.', '/epoxy-flooring/', 'Piso epóxico flake'),
);
?>
<section class="svc py-[72px] md:py-[120px]">
  <div class="wrap">
    <div class="mb-[34px] md:flex md:items-end md:justify-between">
      <div>
        <span class="eyebrow">Services</span>
        <h2 class="h2-xl">What we paint.</h2>
      </div>
      <div class="mt-[18px] flex flex-wrap gap-2 md:mt-0" id="filters" role="group" aria-label="Filter services">
        <?php foreach (array('all' => 'All', 'home' => 'Homes', 'prop' => 'Properties', 'floor' => 'Floors') as $key => $label) : ?>
          <button type="button" data-f="<?php echo esc_attr($key); ?>" class="cursor-pointer rounded-full border-[1.5px] border-line bg-white px-4 py-[9px] text-sm font-semibold<?php echo $key === 'all' ? ' on' : ''; ?>"><?php echo esc_html($label); ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="relative border-t border-ink">
      <?php foreach ($services as $i => $s) : ?>
        <a href="<?php echo esc_url(ampro_url($s[4])); ?>" class="row relative grid grid-cols-[1fr_44px] items-center gap-x-3.5 gap-y-2 border-b border-line py-5 md:grid-cols-[80px_1fr_1.1fr_150px_60px] md:gap-6 md:py-7" data-c="<?php echo esc_attr($s[0]); ?>"<?php echo $dev ? ' data-img="Foto: ' . esc_attr($s[5]) . '"' : ''; ?>>
          <span class="hidden text-[13px] font-bold text-muted md:block"><?php printf('%02d', $i + 1); ?></span>
          <h3 class="text-[28px] font-extrabold md:text-[clamp(28px,3vw,44px)]"><?php echo esc_html($s[2]); ?></h3>
          <p class="hidden text-base text-muted md:block"><?php echo esc_html($s[3]); ?></p>
          <span class="row-start-2 justify-self-start rounded-full border border-line px-3 py-1.5 text-xs font-bold tracking-[.1em] uppercase md:row-start-auto"><?php echo esc_html($s[1]); ?></span>
          <span class="go col-start-2 row-span-2 row-start-1 grid size-11 place-items-center rounded-full border-[1.5px] border-line md:col-start-auto md:row-span-1 md:row-start-auto md:size-12"><?php echo ampro_icon('arrow', 'size-5'); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="peek ph pointer-events-none fixed top-0 left-0 z-40 hidden h-[220px] w-[300px] items-end rounded-[14px] p-3.5 text-xs font-semibold uppercase md:flex" id="peek" aria-hidden="true"></div>

<!-- ===== Property managers: closeout report ===== -->
<?php
$pm_points = array(
  array('A phase plan.', 'Start date, sequence, access needs and expected handoff for each area.'),
  array('One point of contact.', 'One person from AM PRO answers your calls for the whole job.'),
  array('Resident and tenant coordination.', 'We agree with you who gives notice and when.'),
  array('Punch list and sign-off.', 'We walk each phase with your team and close it in writing.'),
);
if (ampro_confirmed('coi')) {
  $pm_points[] = array('Paperwork ready.', 'License, bond and certificate of insurance on request.');
}
?>
<section class="pm bg-brand py-[72px] text-white md:py-[120px]">
  <div class="wrap grid items-center gap-10 lg:grid-cols-[1fr_520px] lg:gap-[90px]">
    <div>
      <span class="eyebrow text-tint">For property managers, HOAs, owners &amp; GCs</span>
      <h2 class="h2-xl">A repaint your residents and tenants can plan around.</h2>
      <p class="mt-[22px] mb-[30px] max-w-[560px] text-[19px] text-tint">When you manage a property, the risk is not the paint. It is a missed move-in, a complaint from a resident or a phase that runs into the next one. We plan every job with a start, a handoff, a point of contact and a sign-off you can forward to the owner or the board.</p>
      <div class="pts mb-9 grid gap-x-[34px] gap-y-[22px] sm:grid-cols-2">
        <?php foreach ($pm_points as $pt) : ?>
          <div><b class="mb-1 block text-[17px]"><?php echo esc_html($pt[0]); ?></b><span class="text-[15px] text-tint/85"><?php echo esc_html($pt[1]); ?></span></div>
        <?php endforeach; ?>
      </div>
      <div class="flex flex-wrap gap-3.5">
        <a href="<?php echo esc_url(ampro_url('/free-estimate/?path=property')); ?>" class="btn btn-white" data-path="property">Request a Site Walk <span class="arr">→</span></a>
        <?php if (ampro_confirmed('vendor_packet')) : ?>
          <a href="<?php echo esc_url(ampro_url('/commercial-painting/vendor-packet/')); ?>" class="btn btn-ghost">Get Our Vendor Packet</a>
        <?php endif; ?>
      </div>
    </div>

    <?php get_template_part('template-parts/closeout-report', null, array('class' => 'md:rotate-[1.2deg]')); ?>
  </div>
</section>

<?php
// Before / after: the first published project with a before and an after photo (BRIEF §4.1).
$ba = null;
foreach (ampro_get_projects() as $proj) {
  if ($proj['before'] && $proj['after'] && $proj['ok']) { $ba = $proj; break; }
}
?>
<?php if ($ba || $dev) : ?>
<!-- ===== Before / after (full width) ===== -->
<?php // TODO: [PENDIENTE: par real antes/después, mismo encuadre] Until a project has one, only editors see placeholders. ?>
<div class="bafull relative h-[420px] cursor-ew-resize touch-none overflow-hidden select-none md:h-[680px]" id="bafull">
  <?php if ($ba) : ?>
    <?php echo ampro_project_img($ba['before'][0], $ba, 'full', 'before pointer-events-none absolute inset-0 size-full object-cover'); ?>
    <?php echo ampro_project_img($ba['after'][0], $ba, 'full', 'after pointer-events-none absolute inset-0 size-full object-cover'); ?>
  <?php else : ?>
    <?php ampro_ph('Antes', 'before absolute inset-0', true); ?>
    <?php ampro_ph('Después', 'after absolute inset-0 flex justify-end'); ?>
  <?php endif; ?>
  <span class="absolute top-6 left-6 rounded-full bg-ink/80 px-3.5 py-2 text-xs font-extrabold tracking-[.14em] text-white">BEFORE</span>
  <span class="absolute top-6 right-6 rounded-full bg-action px-3.5 py-2 text-xs font-extrabold tracking-[.14em] text-on-action">AFTER</span>
  <div class="handle absolute inset-y-0 left-1/2 w-[3px] -translate-x-1/2 bg-white"></div>
  <?php if ($ba) : ?>
    <a href="<?php echo esc_url($ba['url']); ?>" class="absolute right-4 bottom-4 left-4 max-w-[440px] rounded-[14px] bg-white px-4 py-3.5 text-ink md:right-auto md:bottom-10 md:left-12 md:px-6 md:py-5">
      <span class="lbl text-action-deep"><?php echo esc_html($ba['label']); ?></span>
      <b class="my-1.5 block font-display text-[19px] md:text-2xl"><?php echo esc_html($ba['title']); ?></b>
      <?php if ($ba['line']) : ?><span class="text-[15px] text-muted"><?php echo esc_html($ba['line']); ?></span><?php endif; ?>
    </a>
  <?php else : ?>
    <div class="absolute right-4 bottom-4 left-4 max-w-[440px] rounded-[14px] bg-white px-4 py-3.5 text-ink md:right-auto md:bottom-10 md:left-12 md:px-6 md:py-5">
      <span class="lbl text-action-deep">Exterior · Menifee</span>
      <b class="my-1.5 block font-display text-[19px] md:text-2xl">Full exterior repaint, two-story stucco home</b>
      <span class="text-[15px] text-muted">Pressure wash, stucco crack repair, two coats, trim in semi-gloss.</span>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- ===== Projects reel (editors only until real projects exist) ===== -->
<?php get_template_part('template-parts/projects'); ?>


<!-- ===== Epoxy system picker ===== -->
<?php
get_template_part('template-parts/epoxy-picker', null, array(
  'eyebrow' => 'Epoxy floor systems',
  'title'   => 'Floors specified for how they are used.',
  'lead'    => 'A garage that takes oil and tire marks and a showroom that needs to reopen on schedule need different systems. Tell us about the space and the concrete, and we will recommend flake, quartz, metallic or solid color.',
  'button'  => array('Tell Us About Your Floor', ampro_url('/epoxy-flooring/#floor-form')),
));
?>

<!-- ===== Service area ===== -->
<section class="area3 py-[72px] md:py-[120px]">
  <div class="wrap grid items-start gap-10 lg:grid-cols-[1.1fr_1fr] lg:gap-[70px]">
    <div>
      <span class="eyebrow">Service area</span>
      <h2 class="h2-xl">Based in Perris. Painting across Riverside County.</h2>
      <p class="mt-5 text-[19px] text-muted">Our crews start every day from Perris, so most of the county is a short drive away.</p>
      <div class="citygrid mt-[30px] grid grid-cols-2 gap-2.5 sm:grid-cols-3">
        <?php foreach (ampro_cities() as $i => $c) :
          $url = !empty($c['slug']) ? ampro_url('/service-areas/' . $c['slug'] . '/') : ampro_url('/service-areas/');
          $home = $i === 0; ?>
          <a href="<?php echo esc_url($url); ?>" class="city rounded-xl border px-4 py-3.5 transition-[border-color,translate] duration-200 hover:-translate-y-[3px] <?php echo $home ? 'border-brand bg-brand text-white' : 'border-line hover:border-ink'; ?>">
            <b class="block"><?php echo esc_html($c['name']); ?></b>
            <small class="text-[13px] <?php echo $home ? 'text-tint' : 'text-muted'; ?>"><?php echo esc_html(!empty($c['note']) ? $c['note'] : 'Riverside County'); ?></small>
          </a>
        <?php endforeach; ?>
      </div>
      <p class="mt-3.5 text-[13px] text-muted">Distances are straight-line from Perris. Larger commercial projects outside the county by request.</p>
      <a href="<?php echo esc_url(ampro_url('/service-areas/')); ?>" class="lnk mt-6 inline-flex items-center gap-2 font-bold text-action-deep hover:underline">See service areas <span class="arr">→</span></a>
    </div>
    <?php get_template_part('template-parts/area-map', null, array('class' => 'w-full lg:sticky lg:top-28')); ?>
  </div>
</section>

<!-- ===== FAQ (#1, #2, #4, #11) ===== -->
<?php get_template_part('template-parts/faq', null, array('numbers' => array(1, 2, 4, 11), 'class' => 'pb-[72px] md:pb-[120px]')); ?>

<!-- ===== Final CTA with form ===== -->
<section class="end bg-surface" id="estimate">
  <div class="grid lg:min-h-[640px] lg:grid-cols-2">
    <div class="flex flex-col justify-center px-5 pt-[72px] pb-[30px] lg:py-[110px] lg:pr-[70px] lg:pl-[max(48px,calc((100vw-1360px)/2+48px))]">
      <span class="eyebrow">Free estimate</span>
      <h2 class="text-[38px] font-extrabold md:text-[clamp(40px,4.6vw,72px)]">Get the scope in writing before you decide.</h2>
      <p class="mt-[22px] mb-[30px] max-w-[520px] text-[19px] text-muted">Tell us what you need painted. We walk the space, answer your questions and send a written estimate that lists prep, protection, products and finish. No cost, no pressure.</p>
      <div class="flex flex-wrap gap-3.5">
        <?php ampro_tel_link('phone', 'cta', 'btn btn-ink', 'Call ' . esc_html($b['phone']['display'])); ?>
        <?php ampro_tel_link('office', 'cta', 'btn btn-ghost', 'Office ' . esc_html($b['office']['display'])); ?>
      </div>
    </div>
    <div class="flex items-center bg-brand px-5 pt-[30px] pb-[72px] lg:px-[70px] lg:py-[90px]">
      <div class="form3 w-full max-w-[520px] rounded-[18px] bg-white p-6 md:p-[34px]" data-hides-mbar>
        <h3 class="mb-1.5 text-[26px]">Request a free estimate</h3>
        <small class="mb-[18px] block text-muted">We reply during business hours.</small>
        <div class="ampro-contact-form" data-path="home"></div>
      </div>
    </div>
  </div>
</section>

<?php get_footer();
