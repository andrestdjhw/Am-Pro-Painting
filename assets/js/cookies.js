/**
 * Cookie notice (BRIEF §5.4) + Google Consent Mode v2.
 * The consent default ("denied") is set inline in <head> (inc/setup.php) before GTM/GA load;
 * this file shows the notice until the visitor chooses and sends the update.
 * Choice: localStorage "ampro_consent" = {"analytics": true|false, "ts": …}.
 * Any link to #cookie-settings (footer "Cookie Settings", Privacy Policy) reopens the settings.
 */
(function () {
  var KEY = 'ampro_consent';
  var box = document.getElementById('cookies');
  if (!box) return;
  var settings = document.getElementById('cookies-settings');
  var toggle = document.getElementById('cookies-analytics');
  var saveBtn = box.querySelector('[data-cookies="save"]');
  var settingsBtn = box.querySelector('[data-cookies="settings"]');

  function read() {
    try { return JSON.parse(localStorage.getItem(KEY)); } catch (e) { return null; }
  }
  function apply(analytics) {
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    gtag('consent', 'update', { analytics_storage: analytics ? 'granted' : 'denied' });
    window.dataLayer.push({ event: 'consent_update', analytics_consent: analytics });
  }
  function store(analytics) {
    try { localStorage.setItem(KEY, JSON.stringify({ analytics: analytics, ts: Date.now() })); } catch (e) {}
    apply(analytics);
    close();
  }
  function open(withSettings) {
    var c = read();
    toggle.checked = !!(c && c.analytics);
    settings.hidden = !withSettings;
    saveBtn.hidden = !withSettings;
    settingsBtn.hidden = !!withSettings;
    box.hidden = false;
    requestAnimationFrame(function () { box.classList.add('in'); });
  }
  function close() {
    box.classList.remove('in');
    setTimeout(function () { box.hidden = true; }, 300);
  }

  box.addEventListener('click', function (e) {
    var b = e.target.closest('[data-cookies]');
    if (!b) return;
    var a = b.getAttribute('data-cookies');
    if (a === 'accept') store(true);
    if (a === 'settings') open(true);
    if (a === 'save') store(toggle.checked);
  });

  document.addEventListener('click', function (e) {
    var l = e.target.closest('a[href$="#cookie-settings"]');
    if (!l) return;
    e.preventDefault();
    open(true);
  });

  var saved = read();
  if (saved) apply(!!saved.analytics);
  else setTimeout(function () { open(false); }, 800);
})();
