import React from "react"
import { createRoot } from "react-dom/client"
import { flushSync } from "react-dom"
import Navbar from "./components/Navbar"
import Footer from "./components/Footer"
import ContactForm from "./components/ContactForm"
import QuoteStarter from "./components/QuoteStarter"
import Chatbot from "./components/Chatbot"
import { captureAttribution } from "./lib/leads"
import { initMobileBar } from "./lib/mobileBar"
import { initScrollSpy } from "./lib/scrollSpy"
import { initProjectFilter } from "./lib/projectFilter"

const data = window.amproData

/**
 * Render synchronously: motion.js (deferred) runs right after this file and looks for
 * markup such as the footer wordmark (.ft .big), so it has to be in the DOM already.
 */
function mount(el, element) {
  if (!el) return
  const root = createRoot(el)
  flushSync(() => root.render(element))
}

if (data) {
  captureAttribution()

  mount(document.getElementById("ampro-navbar"), <Navbar data={data} />)
  mount(document.getElementById("ampro-footer"), <Footer data={data} />)
  mount(document.getElementById("ampro-chatbot"), <Chatbot data={data} />)

  document.querySelectorAll(".ampro-quote-starter").forEach(el => mount(el, <QuoteStarter data={data} />))

  document.querySelectorAll(".ampro-contact-form").forEach(el =>
    mount(
      el,
      <ContactForm
        data={data}
        path={el.dataset.path || "home"}
        switcher={el.dataset.switcher === "chips" ? "chips" : el.dataset.switcher !== "false"}
        chipsTarget={el.dataset.chips || ""}
        type={el.dataset.type || ""}
        system={el.dataset.system || ""}
      />
    )
  )

  initMobileBar()
  initScrollSpy()
  initProjectFilter()
}
