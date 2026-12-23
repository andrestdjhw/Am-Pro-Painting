import React, { useId, useRef, useState } from "react"
import FormField from "./FormField"
import { ArrowLeftIcon, CheckIcon } from "./icons"
import { FORMS, PATHS, emptyValues, pathByKey, validate, validateField } from "../lib/forms"
import { SEND_ERROR, goToThankYou, sendLead, warmUpRecaptcha } from "../lib/leads"

/**
 * Hero quote starter for Home v3 (BRIEF §4.1): 3 steps.
 * 1. What are we painting? + City or ZIP code
 * 2. Project fields of form A, B or C (by option)
 * 3. Contact details, then send
 *
 * Mounted inside <div class="qs"> (PHP), which carries the motion.css entrance animation.
 * Class names here avoid motion.js hooks (.opt, .qs .bar) so React keeps full control.
 */
export default function QuoteStarter({ data }) {
  const uid = useId().replace(/:/g, "")
  const [step, setStep] = useState(1)
  const [pathKey, setPathKey] = useState("home")
  const formKey = pathByKey(pathKey).form
  const form = FORMS[formKey]
  const [values, setValues] = useState(() => emptyValues("estimate"))
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState("idle")
  const started = useRef(false)

  const cityField = form.fields.find(f => f.name === "city")
  const step1Fields = [{ ...cityField, label: "City or ZIP code" }]
  const step2Fields = form.fields.filter(f => f.group === "project" && f.name !== "city" && f.starter !== false)
  const step3Fields = form.fields.filter(f => f.group === "contact")
  const stepFields = { 1: step1Fields, 2: step2Fields, 3: step3Fields }[step]

  function choose(key) {
    setPathKey(key)
    const nextForm = pathByKey(key).form
    setValues(v => ({ ...emptyValues(nextForm), city: v.city }))
    setErrors({})
  }

  function onChange(name, value) {
    if (!started.current) {
      started.current = true
      warmUpRecaptcha()
    }
    setValues(v => ({ ...v, [name]: value }))
    if (errors[name]) {
      const field = stepFields.find(f => f.name === name)
      if (field) setErrors(e => ({ ...e, [name]: validateField(field, value) }))
    }
  }

  async function next(e) {
    e.preventDefault()
    const found = validate(stepFields, values)
    setErrors(found)
    const first = Object.keys(found)[0]
    if (first) {
      document.getElementById(`${uid}-${first}`)?.focus()
      return
    }
    if (step < 3) {
      setStep(step + 1)
      return
    }
    setStatus("sending")
    try {
      const result = await sendLead(formKey, values[form.projectTypeField], { ...values, path: pathKey, source: "hero" })
      setStatus("done")
      goToThankYou(result)
    } catch (err) {
      setStatus("error")
    }
  }

  const phoneLink = (
    <a href={`tel:${data.phone.tel}`} data-track="call" data-location="hero" className="font-bold text-ink hover:underline">
      {data.phone.display}
    </a>
  )

  if (status === "done") {
    return (
      <div className="py-4 text-center" role="status" aria-live="polite">
        <span className="mx-auto grid size-14 place-items-center rounded-full bg-action text-on-action">
          <CheckIcon className="size-7" />
        </span>
        <h2 className="mt-4 text-2xl font-extrabold">Thanks, we got your request.</h2>
        <p className="mt-2 text-[15px] text-muted">We will call you to schedule your walk-through. If you need us sooner, call {phoneLink}.</p>
      </div>
    )
  }

  return (
    <form onSubmit={next} noValidate data-form={formKey}>
      <div className="mb-3.5 flex items-center justify-between gap-3">
        <b className="font-display text-xl md:text-2xl">What are we painting?</b>
        <small className="text-xs font-bold whitespace-nowrap text-muted" aria-live="polite">
          Step {step} of 3
        </small>
      </div>
      <div className="mb-[18px] h-1 overflow-hidden rounded bg-line" aria-hidden="true">
        <i className="block h-full bg-action transition-[width] duration-500 ease-(--ease-out)" style={{ width: `${(step / 3) * 100}%` }} />
      </div>

      {step === 1 && (
        <>
          <div className="grid grid-cols-2 gap-2.5" role="radiogroup" aria-label="What are we painting?">
            {PATHS.map(p => {
              const on = pathKey === p.key
              return (
                <button
                  key={p.key}
                  type="button"
                  role="radio"
                  aria-checked={on}
                  data-path={p.key}
                  onClick={() => choose(p.key)}
                  className={`cursor-pointer rounded-xl border-[1.5px] p-3 text-left transition-[border-color,background-color,translate] duration-200 hover:-translate-y-0.5 md:p-3.5 ${on ? "border-action bg-action/[.07]" : "border-line bg-white"}`}
                >
                  <b className="block text-[15px] leading-tight">{p.title}</b>
                  <span className="block text-[12.5px] leading-snug text-muted">{p.hint}</span>
                </button>
              )
            })}
          </div>
          <div className="mt-3.5 flex flex-col gap-2.5 sm:flex-row sm:items-start">
            <div className="flex-1 [&_.field]:rounded-full [&_.field]:h-[54px]">
              <FormField field={step1Fields[0]} value={values.city} error={errors.city} onChange={onChange} uid={uid} compact />
            </div>
            <button type="submit" className="btn btn-action">
              Continue <span className="arr">→</span>
            </button>
          </div>
        </>
      )}

      {step > 1 && (
        <div className="grid gap-2.5">
          {stepFields.map(f => (
            <FormField key={`${formKey}-${f.name}`} field={f} value={values[f.name]} error={errors[f.name]} onChange={onChange} uid={uid} compact />
          ))}
          {status === "error" && (
            <p className="rounded-xl bg-red-50 px-4 py-3 text-sm font-semibold text-red-800" role="alert">
              {SEND_ERROR}
            </p>
          )}
          <div className="mt-1 flex gap-2.5">
            <button type="button" onClick={() => setStep(step - 1)} className="btn btn-ghost px-4 text-ink" aria-label="Back">
              <ArrowLeftIcon className="size-5" />
            </button>
            <button type="submit" className="btn btn-action flex-1" disabled={status === "sending"} aria-busy={status === "sending"}>
              {step < 3 ? "Continue" : status === "sending" ? "Sending…" : form.submit} <span className="arr">→</span>
            </button>
          </div>
        </div>
      )}

      <span className="mt-3.5 block text-center text-[13.5px] text-muted">Prefer to talk? {phoneLink}</span>
    </form>
  )
}
