/**
 * Marks the link of the section in view inside any [data-spy] nav (Repairs & Prep index).
 * Links point to in-page anchors (#drywall-repair…); the active one gets "on" + aria-current.
 */
export function initScrollSpy() {
  if (!("IntersectionObserver" in window)) return
  document.querySelectorAll("[data-spy]").forEach(nav => {
    const links = [...nav.querySelectorAll('a[href^="#"]')]
    const byId = new Map(links.map(a => [a.getAttribute("href").slice(1), a]))
    const set = id => links.forEach(a => {
      const on = a === byId.get(id)
      a.classList.toggle("on", on)
      on ? a.setAttribute("aria-current", "true") : a.removeAttribute("aria-current")
    })
    const io = new IntersectionObserver(
      entries => entries.forEach(e => e.isIntersecting && set(e.target.id)),
      { rootMargin: "-45% 0px -50% 0px" }
    )
    byId.forEach((_, id) => {
      const el = document.getElementById(id)
      if (el) io.observe(el)
    })
  })
}
