<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php // TODO: [PENDIENTE: ID de GTM / GA4] Carlos provides it; paste the snippet here. ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-100 focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Skip to content</a>

<?php $b = ampro_business(); ?>
<div class="topbar relative z-51 flex h-[var(--topbar-h)] items-center justify-center gap-3 bg-ink text-xs text-tint md:gap-[26px] md:text-[13px]">
  <?php ampro_tel_link('phone', 'topbar', 'flex items-center gap-1.5 font-bold text-white hover:underline', ampro_icon('phone', 'size-3.5') . esc_html($b['phone']['display'])); ?>
  <?php ampro_tel_link('office', 'topbar', 'hidden hover:text-white md:inline', 'Office ' . esc_html($b['office']['display'])); ?>
  <span><b class="text-white">CSLB Lic. #<?php echo esc_html($b['license']); ?></b> · Licensed &amp; Bonded</span>
  <?php if (ampro_confirmed('spanish')) : ?>
    <a href="<?php echo esc_url(ampro_url('/es/')); ?>" class="hidden hover:text-white hover:underline md:inline" hreflang="es-US" lang="es">Se habla español</a>
  <?php endif; ?>
</div>

<div id="ampro-navbar"></div>

<main id="main">
