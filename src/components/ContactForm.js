import React, { useId, useRef, useState } from "react"
import { createPortal } from "react-dom"
import FormField from "./FormField"
import { CheckIcon } from "./icons"
import { FORMS, PATHS, emptyValues, pathByKey, validate, validateField } from "../lib/forms"
import { SEND_ERROR, goToThankYou, sendLead, warmUpRecaptcha } from "../lib/leads"

const SHORT_FIELDS = ["sqft", "units", "start_date", "name", "phone", "email", "city", "company", "role", "best_time", "concrete", "system"]

/**
 * ContactForm (BRIEF §5.2): Free Estimate (A), Floor (B) and Site Walk (C).
 *
 * Mount points: <div class="ampro-contact-form" data-path="home|property|business|epoxy"
 *   data-switcher="true|false" data-type="color">
 * data-switcher="true": Home / Property / Business / Floor tabs above the form (v3 final CTA).
 * data-switcher="chips" + data-chips="#selector": the four path chips (BRIEF §4.0) are drawn
 *   into that element (a React portal), so the page can place them above the whole layout.
 * ?type=color preselects "Color consultation" (BRIEF §4.16).
 * data-system="Flake|Quartz|Metallic|Solid color" preselects "System of interest" on form B (system pages, §4.12a–d).
 */
export default function ContactForm({ data, path = "home", switcher = true, type = "", chipsTarget = "", system = "" }) {
  const uid = useId().replace(/:/g, "")
  const query = new URLSearchParams(window.location.search)
  const urlType = query.get("type") || type
  // ?path=property|business|epoxy preselects the tab (e.g. "Request a Site Walk" links).
  const [pathKey, setPathKey] = useState(pathByKey(switcher && query.get("path") ? query.get("path") : path).key)
  const formKey = pathByKey(pathKey).form
  const form = FORMS[formKey]
  const preset =
    urlType === "color" && formKey === "estimate"
      ? { project_type: "Color consultation" }
      : system && formKey === "floor"
        ? { system }
        : {}
  const [values, setValues] = useState(() => emptyValues(formKey, preset))
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState("idle") // idle | sending | done | error
  const started = useRef(false)

  function switchPath(key) {
    const nextForm = pathByKey(key).form
    setPathKey(key)
    // Keep what the person already typed in the shared fields (name, phone, email, city).
    setValues(v => {
      const next = emptyValues(nextForm)
      Object.keys(next).forEach(k => {
        if (k in v && FORMS[nextForm].fields.find(f => f.name === k)?.group === "contact") next[k] = v[k]
      })
      next.city = v.city || ""
      return next
    })
    setErrors({})
  }

  function onChange(name, value) {
    if (!started.current) {
      started.current = true
      warmUpRecaptcha()
    }
    setValues(v => ({ ...v, [name]: value }))
    if (errors[name]) {
      const field = form.fields.find(f => f.name === name)
      setErrors(e => ({ ...e, [name]: validateField(field, value) }))
    }
  }

  async function submit(e) {
    e.preventDefault()
    const found = validate(form.fields, values)
    setErrors(found)
    const first = Object.keys(found)[0]
    if (first) {
      document.getElementById(`${uid}-${first}`)?.focus()
      return
    }
    setStatus("sending")
    try {
      const result = await sendLead(formKey, values[form.projectTypeField], { ...values, path: pathKey })
      setStatus("done")
      goToThankYou(result)
    } catch (err) {
      setStatus("error")
    }
  }

  if (status === "done") {
    return (
      <div className="py-6 text-center" role="status" aria-live="polite">
        <span className="mx-auto grid size-14 place-items-center rounded-full bg-action text-on-action">
          <CheckIcon className="size-7" />
        </span>
        <h3 className="mt-5 text-[26px] font-extrabold">Thanks, we got your request.</h3>
        <p className="mt-2 text-muted">
          We will call you to schedule your walk-through. If you need us sooner, call{" "}
          <a href={`tel:${data.phone.tel}`} data-track="call" data-location="cta" className="font-bold text-ink underline">
            {data.phone.display}
          </a>
          .
        </p>
      </div>
    )
  }

  const chipsEl = switcher === "chips" && chipsTarget ? document.querySelector(chipsTarget) : null
  const tones = { brand: "bg-brand", "brand-2": "bg-brand-2", ink: "bg-ink", action: "bg-action" }
  // ".chips", ".chip" and ".band" are motion.js / motion.css hooks (fan-in, hover lift).
  const chips = chipsEl && (
    <div className="chips grid grid-cols-2 gap-3 lg:grid-cols-4" role="tablist" aria-label="Where are we painting?">
      {data.paths.map(p => {
        const on = pathKey === p.key
        return (
          <button
            key={p.key}
            type="button"
            role="tab"
            aria-selected={on}
            aria-controls={`${uid}-form`}
            data-path={p.key}
            onClick={() => switchPath(p.key)}
            className={`chip flex cursor-pointer flex-col overflow-hidden rounded-(--radius-chip) border bg-white text-left ${on ? "border-ink ring-1 ring-ink" : "border-line"}`}
          >
            <span className={`band relative block h-16 ${tones[p.tone]}`}>
              {on && (
                <span className="absolute top-3 right-3 grid size-7 place-items-center rounded-full bg-white text-ink">
                  <CheckIcon className="size-4" />
                </span>
              )}
            </span>
            <span className="block p-4 md:p-5">
              <b className="block font-display text-lg leading-tight md:text-xl">{p.title}</b>
              <span className="mt-1.5 hidden text-sm text-muted sm:block">{p.text}</span>
            </span>
          </button>
        )
      })}
    </div>
  )

  return (
    <form id={`${uid}-form`} onSubmit={submit} noValidate data-form={formKey}>
      {chips && createPortal(chips, chipsEl)}
      {switcher === true && (
        <div className="mb-3.5 flex rounded-full bg-surface p-1" role="tablist" aria-label="What are we painting?">
          {PATHS.map(p => (
            <button
              key={p.key}
              type="button"
              role="tab"
              aria-selected={pathKey === p.key}
              data-path={p.key}
              onClick={() => switchPath(p.key)}
              className={`flex-1 cursor-pointer rounded-full px-1 py-2.5 text-sm font-bold transition-colors ${pathKey === p.key ? "bg-ink text-white" : "text-muted hover:text-ink"}`}
            >
              {p.label}
            </button>
          ))}
        </div>
      )}

      <div className="grid grid-cols-1 gap-x-2.5 gap-y-3 sm:grid-cols-2">
        {form.fields.map(f => (
          <div key={`${formKey}-${f.name}`} className={SHORT_FIELDS.includes(f.name) && f.label.length < 30 ? "" : "sm:col-span-2"}>
            <FormField field={f} value={values[f.name]} error={errors[f.name]} onChange={onChange} uid={uid} compact />
          </div>
        ))}
      </div>

      {status === "error" && (
        <p className="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-semibold text-red-800" role="alert">
          {SEND_ERROR}
        </p>
      )}

      <button type="submit" className="btn btn-action mt-4 w-full" disabled={status === "sending"} aria-busy={status === "sending"}>
        {status === "sending" ? "Sending…" : form.submit} <span className="arr">→</span>
      </button>
      {/* reCAPTCHA v3 notice, required when the badge is hidden */}
      {data.forms?.recaptchaKey && (
        <p className="mt-3 text-center text-[11.5px] text-muted">
          This site is protected by reCAPTCHA and the Google{" "}
          <a href="https://policies.google.com/privacy" className="underline">Privacy Policy</a> and{" "}
          <a href="https://policies.google.com/terms" className="underline">Terms of Service</a> apply.
        </p>
      )}
    </form>
  )
}
