<?php
/**
 * Página en español — /es/ (BRIEF §4.21). Copy is literal and the only Spanish on the site.
 * Visitors get a 404 until ampro_confirmed('spanish') is true (inc/pages.php); then hreflang
 * es-US ↔ en-US with the Home is printed and "Se habla español" in the top bar links here.
 * The site chrome (navbar, footer, mobile bar) stays in English: "No traducir todo el sitio" (§11.8).
 */

get_header();

$b = ampro_business();
?>

<section class="relative overflow-hidden bg-surface pt-10 pb-16 md:pt-16 md:pb-24">
  <div class="wrap">
    <?php if (!ampro_confirmed('spanish')) ampro_dev_note('Solo editores: esta página da 404 a los visitantes hasta confirmar quién atiende en español (flag "spanish").'); ?>
    <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
      <div class="hero-copy">
        <span class="eyebrow">Español</span>
        <h1 class="text-[42px] font-extrabold md:text-[clamp(48px,5vw,80px)]">Pintores en Riverside County que hablan su idioma.</h1>
        <p class="mt-6 max-w-[620px] text-lg text-muted md:text-xl">AM PRO Painting es una empresa familiar de Perris con licencia de contratista de California (CSLB #<?php echo esc_html($b['license']); ?>). Pintamos casas por dentro y por fuera, gabinetes, pisos epóxicos y propiedades comerciales. Antes de empezar, le entregamos por escrito qué vamos a proteger, qué vamos a reparar y cómo queda terminado.</p>
        <div class="mt-8 flex flex-wrap gap-3.5">
          <?php ampro_tel_link('phone', 'es', 'btn btn-action', 'Llame al ' . esc_html($b['phone']['display']) . ' <span class="arr">→</span>'); ?>
          <a href="<?php echo esc_url(ampro_url('/free-estimate/')); ?>" class="btn btn-ghost" data-path="home">Pida su estimado gratis</a>
        </div>
      </div>

      <div class="relative">
        <?php /* TODO: [PENDIENTE: foto real] alt en español (no está en el brief). */ ?>
        <?php ampro_ph('Foto: Antonio o Brenda con un cliente', 'aspect-[4/5] max-h-[620px] w-full rounded-[18px] md:aspect-[5/6]'); ?>
        <div class="absolute right-4 bottom-4 rounded-2xl bg-ink p-6 text-white shadow-[0_30px_60px_-30px_rgba(0,0,0,.55)] md:-left-12 md:right-auto md:bottom-12 md:p-8">
          <?php ampro_tel_link('phone', 'es-card', 'block font-display text-[30px] leading-none font-extrabold hover:underline md:text-[44px]', esc_html($b['phone']['display'])); ?>
          <span class="mt-4 block border-t border-white/20 pt-3 text-sm font-bold text-tint">CSLB #<?php echo esc_html($b['license']); ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
