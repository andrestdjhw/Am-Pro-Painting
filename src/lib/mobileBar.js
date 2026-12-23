/** Hides the mobile Call / Free Estimate bar while a form is on screen (BRIEF §4.0). */
export function initMobileBar() {
  const bar = document.querySelector(".mbar")
  if (!bar || !("IntersectionObserver" in window)) return
  const visible = new Set()
  const io = new IntersectionObserver(
    entries => {
      entries.forEach(e => (e.isIntersecting ? visible.add(e.target) : visible.delete(e.target)))
      bar.classList.toggle("away", visible.size > 0)
    },
    { threshold: 0.2 }
  )
  document.querySelectorAll("[data-hides-mbar]").forEach(el => io.observe(el))
}
