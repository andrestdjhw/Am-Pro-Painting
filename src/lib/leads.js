/**
 * Lead delivery through EmailJS + reCAPTCHA v3 (BRIEF §5.2, §5.3, §9).
 *
 * Keys come from wp-config.php (AMPRO_EMAILJS_* and AMPRO_RECAPTCHA_SITE_KEY) through
 * window.amproData.forms. Until they exist, editors get a console log and a simulated
 * success so the flow can be tested; visitors get the "call us" error message.
 */

const UTM_KEYS = ["utm_source", "utm_medium", "utm_campaign", "gclid"]
const STORE = "ampro_attribution"

/** Remember UTM/gclid from the landing page for the rest of the visit. */
export function captureAttribution() {
  try {
    const q = new URLSearchParams(window.location.search)
    const found = {}
    UTM_KEYS.forEach(k => {
      if (q.get(k)) found[k] = q.get(k)
    })
    if (Object.keys(found).length) sessionStorage.setItem(STORE, JSON.stringify(found))
  } catch (e) {
    /* storage blocked: attribution is optional */
  }
}

function attribution() {
  try {
    return JSON.parse(sessionStorage.getItem(STORE)) || {}
  } catch (e) {
    return {}
  }
}

let recaptchaLoading = null
function recaptchaToken(siteKey) {
  if (!siteKey) return Promise.resolve("")
  if (!recaptchaLoading) {
    recaptchaLoading = new Promise((resolve, reject) => {
      const s = document.createElement("script")
      s.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(siteKey)}`
      s.async = true
      s.onload = () => window.grecaptcha.ready(resolve)
      s.onerror = reject
      document.head.appendChild(s)
    })
  }
  return recaptchaLoading.then(() => window.grecaptcha.execute(siteKey, { action: "lead" }))
}

/** Load reCAPTCHA as soon as someone starts typing, so submit is not delayed. */
export function warmUpRecaptcha() {
  const key = window.amproData?.forms?.recaptchaKey
  if (key) recaptchaToken(key).catch(() => {})
}

async function emailjsSend(cfg, templateId, params) {
  const res = await fetch("https://api.emailjs.com/api/v1.0/email/send", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ service_id: cfg.serviceId, template_id: templateId, user_id: cfg.publicKey, template_params: params })
  })
  if (!res.ok) throw new Error(`EmailJS ${res.status}`)
}

/**
 * Sends a lead. formType: estimate | floor | sitewalk | vendor | chat.
 * Resolves when the business email was accepted; throws otherwise.
 */
export async function sendLead(formType, projectType, values) {
  const data = window.amproData || {}
  const cfg = data.forms?.emailjs || {}
  const params = {
    ...values,
    consent: values.consent ? "Yes" : values.consent === false ? "No" : undefined,
    form_type: formType,
    project_type: projectType || "",
    page: window.location.href,
    submitted_at: new Date().toLocaleString("en-US", { timeZone: "America/Los_Angeles" }),
    ...attribution()
  }

  if (!cfg.publicKey || !cfg.serviceId || !cfg.templateLead) {
    if (data.isDev) {
      console.info("[AM PRO] EmailJS not configured yet. Lead that would be sent:", params)
      return { simulated: true }
    }
    throw new Error("EmailJS not configured")
  }

  params["g-recaptcha-response"] = await recaptchaToken(data.forms.recaptchaKey)
  await emailjsSend(cfg, cfg.templateLead, params)
  // Auto-reply to the client; a failure here must not hide the fact that the lead arrived.
  if (cfg.templateClient && params.email) {
    emailjsSend(cfg, cfg.templateClient, params).catch(() => {})
  }

  window.dataLayer = window.dataLayer || []
  window.dataLayer.push({ event: "generate_lead", form: formType, project_type: projectType || "", city: values.city || "" })
  return { simulated: false }
}

export const SEND_ERROR = "Something went wrong and your request was not sent. Please call us at (951) 564-9466."

/** After a real submit, go to /thank-you/ (BRIEF §5.2). */
export function goToThankYou(result) {
  const url = window.amproData?.links?.thankYou
  if (url && result && !result.simulated) window.location.assign(url)
}
