</main>

<div id="ampro-footer"></div>

<?php // Mobile bar (828 standard): hides while a form is on screen. ?>
<div class="mbar fixed inset-x-0 bottom-0 z-70 grid grid-cols-2 gap-2.5 border-t border-line bg-white p-2.5 md:hidden">
  <?php ampro_tel_link('phone', 'mbar', 'btn btn-ghost h-12.5', 'Call'); ?>
  <a href="<?php echo is_page('free-estimate') ? '#form' : esc_url(ampro_url('/free-estimate/')); ?>" class="btn btn-action h-12.5">Free Estimate</a>
</div>

<div id="ampro-chatbot"></div>

<?php // Cookie notice (BRIEF §5.4). assets/js/cookies.js shows it until the visitor chooses; footer "Cookie Settings" reopens it. ?>
<div class="cookies fixed inset-x-3 bottom-3 z-90 max-w-[520px] rounded-[18px] border border-line bg-white p-5 text-ink shadow-[0_30px_80px_-30px_rgba(0,0,0,.45)] md:right-auto md:bottom-6 md:left-6 md:p-6" id="cookies" role="dialog" aria-live="polite" aria-labelledby="cookies-text" data-hides-mbar hidden>
  <p class="text-[15px] leading-relaxed" id="cookies-text">We use cookies to understand how visitors use our site and to improve it. You can accept all cookies or choose which ones to allow. <a href="<?php echo esc_url(ampro_url('/privacy-policy/')); ?>" class="font-bold underline">Privacy Policy</a></p>
  <?php /* TODO: [CONFIRMAR con 828 legal] "Necessary", "Always on", "Analytics" and "Save" are not in the brief. */ ?>
  <div class="mt-4 grid gap-2 border-t border-line pt-4" id="cookies-settings" hidden>
    <label class="flex items-center justify-between gap-4 text-[15px] font-bold">Necessary <span class="text-sm font-semibold text-muted">Always on</span></label>
    <label class="flex cursor-pointer items-center justify-between gap-4 text-[15px] font-bold" for="cookies-analytics">Analytics
      <input type="checkbox" id="cookies-analytics" class="peer sr-only">
      <span class="relative h-7 w-12 flex-none rounded-full bg-line transition-colors peer-checked:bg-ink peer-focus-visible:ring-2 peer-focus-visible:ring-ink peer-focus-visible:ring-offset-2 after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5" aria-hidden="true"></span>
    </label>
  </div>
  <div class="mt-4 flex flex-wrap gap-2.5">
    <button type="button" class="btn btn-action h-11 px-5" data-cookies="accept">Accept all</button>
    <button type="button" class="btn btn-ghost h-11 px-5" data-cookies="settings">Settings</button>
    <button type="button" class="btn btn-ink h-11 px-5" data-cookies="save" hidden>Save</button>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
