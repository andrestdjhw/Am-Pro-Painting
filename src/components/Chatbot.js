import React, { useEffect, useId, useRef, useState } from "react"
import FormField from "./FormField"
import { ChatIcon, CloseIcon, SendIcon } from "./icons"
import { validate } from "../lib/forms"
import { sendLead, warmUpRecaptcha } from "../lib/leads"

/**
 * Chatbot (BRIEF §5.1): short script with quick replies, a few free-text answers from the
 * FAQ, and a lead form at the end of each path. Never gives prices.
 * ".chat" on the launcher is the motion.css hook for the two pulses at 4 s.
 */

const NAME = { name: "name", label: "Name", type: "text", required: true, autoComplete: "name" }
const PHONE = { name: "phone", label: "Phone", type: "tel", required: true, autoComplete: "tel" }
const EMAIL = { name: "email", label: "Email", type: "email", required: true, autoComplete: "email" }
const EMAIL_OPTIONAL = { ...EMAIL, label: "Email (optional)", required: false }
const COMPANY = { name: "company", label: "Company", type: "text", autoComplete: "organization" }

const PRICE_ANSWER = "Every project is different, so we price after a free walk-through. The estimate is written and itemized, with no obligation."

function flows(d) {
  const propertyThanks = "Thanks. We will reach out to schedule a site walk." + (d.confirmed.vendorPacket ? " Need our W-9 and COI? Ask for our vendor packet." : "")
  return {
    home: {
      formType: "estimate",
      steps: [
        { key: "scope", say: "Great. Is it inside, outside or both?", options: ["Interior", "Exterior", "Both", "Cabinets"] },
        { key: "city", say: "What city is the home in?", input: "City" },
        { key: "contact", say: "Want a free estimate? Leave your name and phone and we will call to schedule a walk-through.", fields: [NAME, PHONE, EMAIL_OPTIONAL] }
      ],
      thanks: v => `Thanks, ${v.name}. We will call you during business hours. If it's urgent, call ${d.phone.display}.`
    },
    property: {
      formType: "sitewalk",
      steps: [
        { key: "scope", say: "What kind of work?", options: ["Unit turn", "Common areas", "Exterior repaint", "Other"] },
        { key: "units", say: "How many units or buildings, roughly?", input: "Units or buildings" },
        { key: "timeline", say: "When do you need it done?", input: "Timeline" },
        { key: "contact", say: "Name, company, phone and email", fields: [NAME, COMPANY, PHONE, EMAIL] }
      ],
      thanks: () => propertyThanks
    },
    business: {
      formType: "sitewalk",
      steps: [
        { key: "scope", say: "What type of space?", options: ["Office", "Retail", "Restaurant", "Warehouse", "Other"] },
        { key: "after_hours", say: "Do you need the work done after hours?", options: ["Yes", "No", "Not sure"] },
        { key: "contact", say: "Name, company, phone and email", fields: [NAME, COMPANY, PHONE, EMAIL] }
      ],
      thanks: () => propertyThanks
    },
    epoxy: {
      formType: "floor",
      steps: [
        { key: "scope", say: "Is it a garage or a commercial space?", options: ["Garage", "Commercial space"] },
        { key: "sqft", say: "About how many square feet?", input: "Square feet" },
        { key: "condition", say: "Any cracks, stains or old coating?", options: ["Yes", "No", "Not sure"] },
        { key: "contact", fields: [NAME, PHONE, EMAIL] }
      ],
      thanks: () => "Thanks. We will call to set up a time to look at the concrete."
    }
  }
}

const MENU = [
  { key: "home", label: "My home" },
  { key: "property", label: "A property I manage" },
  { key: "business", label: "My business" },
  { key: "epoxy", label: "An epoxy floor" },
  { key: "person", label: "Talk to a person" }
]

/** Free-text answers taken from the FAQ (BRIEF §4.15). */
function answer(text, d) {
  const t = text.toLowerCase()
  const faq = q => d.faq.find(f => f.q.startsWith(q))?.a
  if (/price|cost|how much|quote|charge|rate|\$/.test(t)) return PRICE_ANSWER
  if (/licen|insur|bond|cslb/.test(t)) return faq("Are you licensed")
  if (/warrant|guarantee/.test(t)) return faq("Do you offer a warranty")
  if (/free|estimate/.test(t)) return faq("Are your estimates really free")
  if (/color|colour/.test(t)) return faq("Can you help me choose colors")
  if (/furniture|move my/.test(t)) return faq("Do I need to move my furniture")
  if (/hoa|approved/.test(t)) return faq("My HOA has approved colors")
  if (/city|cities|area|where|serve|near/.test(t)) return `We are based in Perris and paint across Riverside County: ${d.cities.join(", ")}.`
  if (/spanish|español|espanol/.test(t)) return faq("Do you speak Spanish")
  return null
}

let nextId = 0
const msg = (from, text) => ({ id: ++nextId, from, text })

export default function Chatbot({ data }) {
  const uid = useId().replace(/:/g, "")
  const FLOWS = useRef(flows(data)).current
  const greeting = "Hi! I'm the AM PRO assistant. What are we painting?"
  const [open, setOpen] = useState(false)
  const [log, setLog] = useState([msg("bot", greeting)])
  const [flow, setFlow] = useState(null) // key of FLOWS
  const [stepIdx, setStepIdx] = useState(0)
  const [answers, setAnswers] = useState({})
  const [text, setText] = useState("")
  const [contact, setContact] = useState({})
  const [errors, setErrors] = useState({})
  const [sending, setSending] = useState(false)
  const [done, setDone] = useState(false)
  const scroller = useRef(null)
  const launcher = useRef(null)

  const step = flow ? FLOWS[flow].steps[stepIdx] : null

  useEffect(() => {
    scroller.current?.scrollTo({ top: scroller.current.scrollHeight, behavior: "smooth" })
  }, [log, step, done])

  useEffect(() => {
    if (!open) return
    const onKey = e => {
      if (e.key === "Escape") {
        setOpen(false)
        launcher.current?.focus()
      }
    }
    window.addEventListener("keydown", onKey)
    return () => window.removeEventListener("keydown", onKey)
  }, [open])

  function say(...messages) {
    setLog(l => [...l, ...messages])
  }

  function goToStep(f, idx) {
    const s = FLOWS[f].steps[idx]
    setStepIdx(idx)
    if (s.say) say(msg("bot", s.say))
  }

  function pickMenu(item) {
    say(msg("user", item.label))
    if (item.key === "person") {
      const es = data.confirmed.spanish ? " Hablamos español." : ""
      say(msg("bot", `Call us at ${data.phone.display} (main) or ${data.office.display} (office).${es}`))
      return
    }
    warmUpRecaptcha()
    setFlow(item.key)
    setAnswers({ path: item.key })
    goToStep(item.key, 0)
  }

  function reply(value) {
    say(msg("user", value))
    const nextAnswers = { ...answers, [step.key]: value }
    setAnswers(nextAnswers)
    goToStep(flow, stepIdx + 1)
  }

  function onFreeText(e) {
    e.preventDefault()
    const value = text.trim()
    if (!value) return
    setText("")
    if (step && step.input) {
      reply(value)
      return
    }
    say(msg("user", value))
    const a = answer(value, data)
    say(msg("bot", a || "I can help you get a free estimate. What are we painting?"))
  }

  async function submitContact(e) {
    e.preventDefault()
    const found = validate(step.fields, contact)
    setErrors(found)
    if (Object.keys(found).length) {
      document.getElementById(`${uid}-${Object.keys(found)[0]}`)?.focus()
      return
    }
    setSending(true)
    const all = { ...answers, ...contact }
    try {
      await sendLead("chat", `${FLOWS[flow].formType}: ${answers.scope || ""}`, all)
      say(msg("bot", FLOWS[flow].thanks(all)))
      setDone(true)
    } catch (err) {
      say(msg("bot", `Something went wrong and your request was not sent. Please call us at ${data.phone.display}.`))
    } finally {
      setSending(false)
    }
  }

  function restart() {
    setFlow(null)
    setStepIdx(0)
    setAnswers({})
    setContact({})
    setErrors({})
    setDone(false)
    say(msg("bot", greeting))
  }

  const showMenu = !flow || done
  const quick = !done && step && step.options

  return (
    <>
      <button
        ref={launcher}
        type="button"
        onClick={() => setOpen(!open)}
        aria-expanded={open}
        aria-controls="ampro-chat-panel"
        aria-label={open ? "Close chat" : "Chat with AM PRO"}
        className="chat fixed right-4 bottom-[86px] z-60 grid size-[52px] cursor-pointer place-items-center rounded-full bg-action text-on-action shadow-[0_10px_24px_-8px_rgba(0,0,0,.4)] md:right-[26px] md:bottom-[26px] md:size-[62px]"
      >
        {open ? <CloseIcon className="size-6" /> : <ChatIcon className="size-7" />}
      </button>

      <section
        id="ampro-chat-panel"
        aria-label="AM PRO assistant"
        className={`fixed right-3 bottom-[148px] z-60 flex max-h-[min(620px,calc(100dvh-180px))] w-[calc(100vw-24px)] max-w-[390px] origin-bottom-right flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-[0_30px_70px_-20px_rgba(0,0,0,.45)] transition-[opacity,scale,visibility] duration-300 md:right-[26px] md:bottom-[104px] ${open ? "visible scale-100 opacity-100" : "invisible scale-95 opacity-0"}`}
      >
        <header className="flex items-center justify-between bg-brand px-5 py-4 text-white">
          <div>
            <b className="font-display text-lg">AM PRO assistant</b>
            <small className="block text-xs text-tint">CSLB Lic. #{data.license}</small>
          </div>
          <button type="button" onClick={() => setOpen(false)} className="grid size-9 cursor-pointer place-items-center rounded-full hover:bg-white/10" aria-label="Close chat">
            <CloseIcon className="size-5" />
          </button>
        </header>

        <div ref={scroller} className="flex-1 space-y-2.5 overflow-y-auto px-4 py-4" aria-live="polite">
          {log.map(m => (
            <p
              key={m.id}
              className={`max-w-[85%] rounded-2xl px-4 py-2.5 text-[15px] leading-snug ${m.from === "bot" ? "rounded-bl-sm bg-surface" : "ml-auto rounded-br-sm bg-ink text-white"}`}
            >
              {m.text}
            </p>
          ))}

          {showMenu && (
            <div className="flex flex-wrap gap-2 pt-1">
              {done ? (
                <button type="button" onClick={restart} className="cursor-pointer rounded-full border-[1.5px] border-line px-3.5 py-2 text-sm font-semibold hover:border-ink">
                  Start over
                </button>
              ) : (
                MENU.map(item => (
                  <button key={item.key} type="button" data-path={item.key} onClick={() => pickMenu(item)} className="cursor-pointer rounded-full border-[1.5px] border-line px-3.5 py-2 text-sm font-semibold hover:border-ink">
                    {item.label}
                  </button>
                ))
              )}
            </div>
          )}

          {quick && (
            <div className="flex flex-wrap gap-2 pt-1">
              {step.options.map(o => (
                <button key={o} type="button" onClick={() => reply(o)} className="cursor-pointer rounded-full border-[1.5px] border-line px-3.5 py-2 text-sm font-semibold hover:border-ink">
                  {o}
                </button>
              ))}
            </div>
          )}

          {!done && step && step.fields && (
            <form onSubmit={submitContact} noValidate className="grid gap-2 rounded-2xl border border-line p-3">
              {step.fields.map(f => (
                <FormField
                  key={f.name}
                  field={f}
                  value={contact[f.name] || ""}
                  error={errors[f.name]}
                  onChange={(n, v) => setContact(c => ({ ...c, [n]: v }))}
                  uid={uid}
                  compact
                />
              ))}
              <button type="submit" className="btn btn-action h-12 w-full" disabled={sending} aria-busy={sending}>
                {sending ? "Sending…" : "Send"} <span className="arr">→</span>
              </button>
            </form>
          )}
        </div>

        {(!step || step.input) && !done && (
          <form onSubmit={onFreeText} className="flex gap-2 border-t border-line p-3">
            <label htmlFor={`${uid}-msg`} className="sr-only">
              {step?.input || "Message"}
            </label>
            <input
              id={`${uid}-msg`}
              value={text}
              onChange={e => setText(e.target.value)}
              placeholder={step?.input || "Ask about licenses, colors, areas…"}
              className="field h-11 flex-1 rounded-full"
            />
            <button type="submit" className="grid size-11 flex-none cursor-pointer place-items-center rounded-full bg-action text-on-action" aria-label="Send">
              <SendIcon className="size-5" />
            </button>
          </form>
        )}
      </section>
    </>
  )
}
