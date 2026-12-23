/**
 * Form definitions (BRIEF §5.2). Shared by ContactForm, QuoteStarter and the Chatbot.
 *
 * group: "project" fields describe the job, "contact" fields describe the person.
 * QuoteStarter shows project fields in step 2 and contact fields in step 3, and skips
 * fields marked starter: false to keep the hero card short.
 */

const PHONE_FIELD = { name: "phone", label: "Phone", type: "tel", required: true, group: "contact", autoComplete: "tel" }
const EMAIL_FIELD = { name: "email", label: "Email", type: "email", required: true, group: "contact", autoComplete: "email" }
const NAME_FIELD = { name: "name", label: "Name", type: "text", required: true, group: "contact", autoComplete: "name" }
const CITY_FIELD = { name: "city", label: "City", type: "text", required: true, group: "project", autoComplete: "address-level2" }

export const FORMS = {
  // A. Free Estimate (residential / general)
  estimate: {
    submit: "Send My Request",
    projectTypeField: "project_type",
    fields: [
      { name: "project_type", label: "Project type", type: "select", required: true, group: "project", options: ["Interior painting", "Exterior painting", "Interior & exterior", "Cabinets / stair rails", "Repairs & prep", "Color consultation", "Other"] },
      CITY_FIELD,
      NAME_FIELD,
      PHONE_FIELD,
      EMAIL_FIELD,
      { name: "best_time", label: "Best time to call", type: "select", group: "project", options: ["Morning", "Afternoon", "Evening"] },
      { name: "message", label: "Tell us about the project (optional)", type: "textarea", group: "project", starter: false },
      // TODO: Photos (optional, up to 5). EmailJS does not send files from the browser: needs an upload service.
      { name: "consent", label: "I agree to be contacted about my estimate by phone, text or email.", type: "checkbox", required: true, group: "contact" }
    ]
  },
  // B. Floor form (epoxy)
  floor: {
    submit: "Send My Request",
    projectTypeField: "space_type",
    fields: [
      { name: "space_type", label: "Space type", type: "select", required: true, group: "project", options: ["Garage", "Patio / porch", "Showroom / retail", "Commercial kitchen", "Warehouse", "Other"] },
      { name: "sqft", label: "Approx. square feet", type: "text", group: "project", inputMode: "numeric" },
      { name: "concrete", label: "Concrete condition", type: "select", group: "project", options: ["New", "Good", "Cracks or pits", "Existing coating", "Not sure"] },
      { name: "system", label: "System of interest", type: "select", group: "project", options: ["Flake", "Quartz", "Metallic", "Solid color", "Recommend one"] },
      { name: "back_in_use", label: "When does the space need to be back in use?", type: "text", group: "project" },
      CITY_FIELD,
      NAME_FIELD,
      PHONE_FIELD,
      EMAIL_FIELD
      // TODO: Photos (see form A).
    ]
  },
  // C. Site Walk (commercial)
  sitewalk: {
    submit: "Request a Site Walk",
    projectTypeField: "scope",
    fields: [
      { name: "property_type", label: "Property type", type: "select", required: true, group: "project", options: ["Apartment community", "HOA / condo", "Retail", "Office", "Warehouse", "Other"] },
      { name: "scope", label: "Scope", type: "select", required: true, group: "project", options: ["Unit turns", "Common areas", "Exterior repaint", "Interior repaint", "Other"] },
      { name: "units", label: "Number of units or buildings", type: "text", group: "project" },
      { name: "start_date", label: "Target start date", type: "date", group: "project" },
      { name: "role", label: "Your role", type: "select", group: "contact", options: ["Property manager", "HOA board / manager", "Owner", "General contractor", "Other"] },
      { name: "company", label: "Company", type: "text", group: "contact", autoComplete: "organization" },
      NAME_FIELD,
      PHONE_FIELD,
      EMAIL_FIELD,
      { name: "city", label: "Property address or city", type: "text", required: true, group: "project", autoComplete: "street-address" },
      { name: "notes", label: "Notes", type: "textarea", group: "project", starter: false }
    ]
  }
}

/** The four paths (Home / Property / Business / Floor) and the form each one opens. */
export const PATHS = [
  { key: "home", form: "estimate", label: "Home", title: "My home", hint: "Interior, exterior, cabinets" },
  { key: "property", form: "sitewalk", label: "Property", title: "A property I manage", hint: "Turns, HOAs, common areas" },
  { key: "business", form: "sitewalk", label: "Business", title: "My business", hint: "Office, retail, warehouse" },
  { key: "epoxy", form: "floor", label: "Floor", title: "An epoxy floor", hint: "Garage or commercial" }
]

export function pathByKey(key) {
  return PATHS.find(p => p.key === key) || PATHS[0]
}

export function emptyValues(formKey, preset = {}) {
  const values = {}
  FORMS[formKey].fields.forEach(f => {
    values[f.name] = f.type === "checkbox" ? false : ""
  })
  return { ...values, ...preset }
}

/** Returns the error message for one field, or "" (copy from BRIEF §5.2). */
export function validateField(field, value) {
  if (field.type === "checkbox") return field.required && !value ? "Please check this box to continue." : ""
  const v = String(value || "").trim()
  if (field.name === "phone") return v.replace(/\D/g, "").replace(/^1(?=\d{10}$)/, "").length === 10 ? "" : "Please enter a 10-digit phone number."
  if (!field.required && !v) return ""
  if (!v) return `Please add your ${field.label.replace(/ \(optional\)$/, "").toLowerCase()}.`
  if (field.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return "Please add your email."
  return ""
}

export function validate(fields, values) {
  const errors = {}
  fields.forEach(f => {
    const err = validateField(f, values[f.name])
    if (err) errors[f.name] = err
  })
  return errors
}
