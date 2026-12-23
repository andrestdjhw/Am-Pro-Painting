import React from "react"

/**
 * Text wordmark placeholder "AM PRO / PAINTING" (BRIEF §8).
 * TODO: [PENDIENTE: logo nuevo de 828] replace with the SVG (horizontal + white version).
 */
export default function Logo({ href, className = "" }) {
  return (
    <a href={href} className={`flex flex-col leading-[.9] ${className}`} aria-label="AM PRO Painting, home">
      <b className="flex items-center gap-2 font-display text-[23px] font-extrabold tracking-[-.03em] md:text-[28px]">
        AM PRO<i className="inline-block size-2.5 bg-action" />
      </b>
      <small className="mt-1 text-[10.5px] font-bold tracking-[.42em] opacity-80">PAINTING</small>
    </a>
  )
}
