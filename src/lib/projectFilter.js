/**
 * Projects list filters (BRIEF §4.17): buttons [data-pf] inside [data-pfilters] show the cards
 * whose data-group matches. ?type=homes|properties|commercial|epoxy preselects a filter.
 */
export function initProjectFilter() {
  const bar = document.querySelector("[data-pfilters]")
  const grid = document.querySelector("[data-pgrid]")
  if (!bar || !grid) return
  const buttons = [...bar.querySelectorAll("[data-pf]")]
  const cards = [...grid.querySelectorAll("[data-group]")]

  function apply(key) {
    buttons.forEach(b => b.setAttribute("aria-pressed", String(b.dataset.pf === key)))
    cards.forEach(c => {
      const show = key === "all" || c.dataset.group === key
      c.hidden = !show
      if (show) {
        c.classList.remove("pf-in")
        void c.offsetWidth // restart the entrance animation
        c.classList.add("pf-in")
      }
    })
  }

  buttons.forEach(b =>
    b.addEventListener("click", () => {
      apply(b.dataset.pf)
      const url = new URL(window.location.href)
      b.dataset.pf === "all" ? url.searchParams.delete("type") : url.searchParams.set("type", b.dataset.pf)
      history.replaceState(null, "", url)
    })
  )

  const initial = new URLSearchParams(window.location.search).get("type")
  if (initial && buttons.some(b => b.dataset.pf === initial)) apply(initial)
}
