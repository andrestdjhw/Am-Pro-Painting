import React from "react"

/** One field from src/lib/forms.js, with label, error and accessible wiring. */
export default function FormField({ field, value, error, onChange, onBlur, uid, compact = false }) {
  const id = `${uid}-${field.name}`
  const errId = `${id}-err`
  const common = {
    id,
    name: field.name,
    "aria-invalid": error ? "true" : undefined,
    "aria-describedby": error ? errId : undefined,
    onBlur
  }
  if (field.type === "checkbox") {
    return (
      <div>
        <label htmlFor={id} className="flex cursor-pointer items-start gap-3 text-[13.5px] leading-snug text-muted">
          <input {...common} type="checkbox" checked={!!value} onChange={e => onChange(field.name, e.target.checked)} className="mt-0.5 size-[18px] flex-none accent-[var(--color-action)]" />
          <span>{field.label}</span>
        </label>
        {error && <p id={errId} className="field-error">{error}</p>}
      </div>
    )
  }

  let control
  if (field.type === "select") {
    control = (
      <select {...common} value={value} onChange={e => onChange(field.name, e.target.value)} className="field" required={field.required}>
        <option value="" disabled>
          {compact ? field.label : "Select one"}
        </option>
        {field.options.map(o => (
          <option key={o} value={o}>
            {o}
          </option>
        ))}
      </select>
    )
  } else if (field.type === "textarea") {
    control = <textarea {...common} value={value} onChange={e => onChange(field.name, e.target.value)} className="field" rows={3} placeholder={compact ? field.label : undefined} />
  } else {
    control = (
      <input
        {...common}
        type={field.type}
        value={value}
        onChange={e => onChange(field.name, e.target.value)}
        className="field"
        autoComplete={field.autoComplete}
        inputMode={field.inputMode}
        required={field.required}
        placeholder={compact ? field.label : undefined}
      />
    )
  }

  return (
    <div>
      {/* Compact forms use placeholders; date inputs have none, so their label stays visible. */}
      <label htmlFor={id} className={compact && field.type !== "date" ? "sr-only" : "field-label"}>
        {field.label}
      </label>
      {control}
      {error && <p id={errId} className="field-error">{error}</p>}
    </div>
  )
}
