import React from "react"
import Logo from "./Logo"
import { SocialIcon } from "./icons"

/**
 * Footer (BRIEF §4.0) with the v3 giant wordmark. ".ft .big" is a motion.js reveal hook,
 * so this markup must not change its classes after the first render.
 */
export default function Footer({ data }) {
  const columns = data.nav.filter(i => i.children)
  const year = new Date().getFullYear()
  const a = data.address

  return (
    <footer className="ft overflow-hidden bg-ink pt-[72px] pb-[76px] text-sm text-tint md:pt-[90px] md:pb-0">
      <div className="wrap">
        <div className="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-[1.4fr_repeat(4,1fr)]">
          <div className="col-span-2 lg:col-span-1">
            <Logo href={data.home} className="text-white" />
            {/* TODO: [PENDIENTE] white version of the new logo */}
            <p className="mt-6 max-w-[300px] text-base text-tint">
              Family-owned painting contractor in Perris, CA, serving homes, properties and businesses across Riverside County.
            </p>
            <p className="mt-3.5">
              <b className="text-white">CSLB Lic. #{data.license}</b> · Licensed &amp; Bonded
            </p>
          </div>

          {columns.map(col => (
            <div key={col.label}>
              <h4 className="mb-3.5 font-sans text-xs font-bold tracking-[.14em] text-white uppercase">{col.label}</h4>
              <ul className="space-y-2.5">
                {col.children
                  .filter(c => !c.url.includes("#"))
                  .map(c => (
                    <li key={c.url}>
                      <a href={c.url} className="transition-colors hover:text-white">
                        {c.label}
                      </a>
                    </li>
                  ))}
              </ul>
            </div>
          ))}

          <div className="col-span-2 sm:col-span-1">
            <h4 className="mb-3.5 font-sans text-xs font-bold tracking-[.14em] text-white uppercase">Contact</h4>
            <ul className="space-y-2.5">
              <li>
                <a href={data.mapsUrl} data-track="directions" target="_blank" rel="noopener" className="hover:text-white">
                  {a.street}, {a.city}, {a.region} {a.zip}
                </a>
              </li>
              <li>
                <a href={`tel:${data.phone.tel}`} data-track="call" data-location="footer" className="hover:text-white">
                  Main {data.phone.display}
                </a>
              </li>
              <li>
                <a href={`tel:${data.office.tel}`} data-track="call" data-location="footer" className="hover:text-white">
                  Office {data.office.display}
                </a>
              </li>
              <li>
                <a href={`mailto:${data.email}`} data-track="email" className="break-all hover:text-white">
                  {data.email}
                </a>
              </li>
              {/* TODO: [PENDIENTE: horario] shown once data.hours is filled in inc/site-data.php */}
              {data.hours && <li>Hours: {data.hours}</li>}
            </ul>
            <div className="mt-5 flex gap-2.5">
              {data.socials.map(s => (
                <a
                  key={s.key}
                  href={s.url}
                  target="_blank"
                  rel="noopener"
                  aria-label={s.label}
                  className="grid size-10 place-items-center rounded-full border border-white/15 text-white transition-colors hover:bg-white hover:text-ink"
                >
                  <SocialIcon name={s.key} />
                </a>
              ))}
            </div>
          </div>
        </div>

        <div className="big mt-16 font-display text-[clamp(90px,17vw,270px)] leading-[.8] font-extrabold tracking-[-.05em] whitespace-nowrap text-white opacity-95 md:mt-[70px]" aria-hidden="true">
          AM PRO<i />
        </div>

        <div className="mt-8 flex flex-col gap-3 border-t border-white/10 pt-5 pb-6 text-[13px] md:flex-row md:items-center md:justify-between">
          {/* TODO: [CONFIRMAR nombre legal] legalName falls back to "AM PRO Painting" until confirmed */}
          <p className="flex flex-wrap gap-x-4 gap-y-1.5">
            <span>
              © {year} {data.legalName}
            </span>
            <a href={data.links.privacy} className="hover:text-white">Privacy Policy</a>
            <a href={data.links.terms} className="hover:text-white">Terms</a>
            {/* Opens the cookie settings (assets/js/cookies.js listens for #cookie-settings links). */}
            <a href="#cookie-settings" className="hover:text-white">Cookie Settings</a>
            <a href={data.links.serviceAreas} className="hover:text-white">Service Areas</a>
          </p>
          <p>
            Crafted by{" "}
            <a href={data.links.credit} target="_blank" rel="noopener" className="font-bold text-white hover:underline">
              828 Marketing Solutions
            </a>
          </p>
        </div>
      </div>
    </footer>
  )
}
