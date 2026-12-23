import React, { useEffect, useRef, useState } from "react"
import Logo from "./Logo"
import { ArrowIcon, ChevronIcon, CloseIcon, MenuIcon, PhoneIcon } from "./icons"

/**
 * Fixed navbar (BRIEF §4.0, §8b #10 and #21).
 * - Home (v3): transparent over the hero, turns white with blur after 40 px.
 * - Other pages: solid and sticky, shrinks after 80 px.
 * Scroll state lives here, not in motion.js, so React and motion.js never fight over classes.
 */
export default function Navbar({ data }) {
  const overHero = data.isFront
  const [solid, setSolid] = useState(!overHero)
  const [shrink, setShrink] = useState(false)
  const [open, setOpen] = useState(false)
  const [drop, setDrop] = useState(null)
  const [menuTop, setMenuTop] = useState(72)
  const navRef = useRef(null)

  useEffect(() => {
    const onScroll = () => {
      setShrink(window.scrollY > 80)
      if (overHero) setSolid(window.scrollY > 40)
    }
    onScroll()
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => window.removeEventListener("scroll", onScroll)
  }, [overHero])

  // Mobile menu: lock page scroll, close with Escape.
  useEffect(() => {
    document.documentElement.style.overflow = open ? "hidden" : ""
    const onKey = e => {
      if (e.key === "Escape") {
        setOpen(false)
        setDrop(null)
      }
    }
    window.addEventListener("keydown", onKey)
    return () => window.removeEventListener("keydown", onKey)
  }, [open])

  // Close a desktop dropdown when clicking elsewhere.
  useEffect(() => {
    if (drop === null) return
    const onDown = e => {
      if (navRef.current && !navRef.current.contains(e.target)) setDrop(null)
    }
    document.addEventListener("pointerdown", onDown)
    return () => document.removeEventListener("pointerdown", onDown)
  }, [drop])

  const light = !solid && !open
  const position = overHero ? `fixed inset-x-0 ${solid ? "top-0" : "top-[var(--topbar-h)]"}` : "sticky top-0"
  const surface = light ? "bg-transparent text-white" : "bg-white/95 text-ink backdrop-blur-md shadow-[0_1px_0_var(--color-line)]"
  const pad = solid && (shrink || overHero) ? "py-2.5 md:py-3" : "py-3.5 md:py-[22px]"
  const services = data.nav.filter(i => i.children)

  return (
    <>
    <header ref={navRef} className={`${position} ${surface} ${pad} z-50 transition-[top,background-color,padding,color,box-shadow] duration-300`}>
      <div className="wrap flex items-center gap-8">
        <Logo href={data.home} />

        <nav className="ml-2 hidden items-center gap-7 text-[15px] font-semibold lg:flex" aria-label="Main">
          {data.nav.map((item, i) =>
            item.children ? (
              <div key={item.label} className="relative" onMouseEnter={() => setDrop(i)} onMouseLeave={() => setDrop(null)}>
                <button
                  type="button"
                  className="flex cursor-pointer items-center gap-1 py-2"
                  aria-expanded={drop === i}
                  onClick={() => setDrop(drop === i ? null : i)}
                >
                  {item.label}
                  <ChevronIcon className={`size-4 transition-transform ${drop === i ? "rotate-180" : ""}`} />
                </button>
                <div
                  className={`absolute top-full left-1/2 w-72 -translate-x-1/2 pt-3 transition-[opacity,translate] duration-200 ${drop === i ? "visible translate-y-0 opacity-100" : "invisible translate-y-1 opacity-0"}`}
                >
                  <ul className="rounded-2xl border border-line bg-white p-2 text-ink shadow-[0_24px_60px_-24px_rgba(0,0,0,.35)]">
                    <li>
                      <a href={item.url} className="flex items-center justify-between rounded-xl px-4 py-3 font-bold hover:bg-surface">
                        {item.label} <ArrowIcon className="size-4" />
                      </a>
                    </li>
                    {item.children.map(c => (
                      <li key={c.url}>
                        <a href={c.url} className="block rounded-xl px-4 py-2.5 font-medium text-muted hover:bg-surface hover:text-ink">
                          {c.label}
                        </a>
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            ) : (
              <a key={item.label} href={item.url} className="py-2 hover:opacity-70">
                {item.label}
              </a>
            )
          )}
        </nav>

        <div className="ml-auto flex items-center gap-3 md:gap-[18px]">
          <a href={`tel:${data.phone.tel}`} data-track="call" data-location="nav" className="hidden items-center gap-2 font-bold md:flex">
            <PhoneIcon className="size-4" />
            {data.phone.display}
          </a>
          <a href={data.links.estimate} className="btn btn-action hidden h-[46px] md:inline-flex">
            Free Estimate
          </a>
          <a
            href={`tel:${data.phone.tel}`}
            data-track="call"
            data-location="nav"
            className="grid size-11 place-items-center rounded-full border-[1.5px] border-current md:hidden"
            aria-label={`Call ${data.phone.display}`}
          >
            <PhoneIcon className="size-5" />
          </a>
          <button
            type="button"
            className="grid size-11 cursor-pointer place-items-center lg:hidden"
            aria-expanded={open}
            aria-controls="ampro-mobile-menu"
            aria-label={open ? "Close menu" : "Open menu"}
            onClick={() => {
              if (!open && navRef.current) setMenuTop(navRef.current.getBoundingClientRect().bottom)
              setOpen(!open)
            }}
          >
            {open ? <CloseIcon className="size-7" /> : <MenuIcon className="size-7" />}
          </button>
        </div>
      </div>
    </header>

      {/* Mobile menu sits outside <header>: the header's backdrop-blur would make it the
          containing block of this fixed panel. */}
      {/* Mobile menu: the three paths as big cards first, then the rest (BRIEF §4.0). */}
      <div
        id="ampro-mobile-menu"
        className={`fixed inset-x-0 bottom-0 z-50 overflow-y-auto bg-white text-ink transition-[opacity,visibility] duration-300 lg:hidden ${open ? "visible opacity-100" : "invisible opacity-0"}`}
        style={{ top: menuTop }}
      >
        <div className="wrap pt-4 pb-28">
          <div className="grid gap-3 sm:grid-cols-3">
            {services.map((item, i) => (
              <a key={item.url} href={item.url} className="group flex flex-col overflow-hidden rounded-2xl border border-line">
                <span className={`h-3 ${["bg-brand", "bg-brand-2", "bg-action"][i] || "bg-ink"}`} />
                <span className="flex items-center justify-between px-5 py-4 font-display text-2xl font-extrabold">
                  {item.label}
                  <ArrowIcon className="size-5 transition-transform group-hover:translate-x-1" />
                </span>
              </a>
            ))}
          </div>

          <div className="mt-6 divide-y divide-line border-y border-line">
            {services.map(item => (
              <details key={item.url} className="group py-1">
                <summary className="flex cursor-pointer list-none items-center justify-between py-3 font-bold [&::-webkit-details-marker]:hidden">
                  {item.label}
                  <ChevronIcon className="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul className="pb-3">
                  {item.children.map(c => (
                    <li key={c.url}>
                      <a href={c.url} className="block py-2 pl-3 text-muted hover:text-ink">
                        {c.label}
                      </a>
                    </li>
                  ))}
                </ul>
              </details>
            ))}
            {data.nav
              .filter(i => !i.children)
              .map(item => (
                <a key={item.url} href={item.url} className="block py-4 font-bold">
                  {item.label}
                </a>
              ))}
          </div>

          <div className="mt-6 grid gap-3">
            <a href={data.links.estimate} className="btn btn-action w-full">
              Get a Free Estimate <span className="arr">→</span>
            </a>
            <a href={`tel:${data.phone.tel}`} data-track="call" data-location="nav" className="btn btn-ghost w-full">
              Call {data.phone.display}
            </a>
          </div>
        </div>
      </div>
    </>
  )
}
