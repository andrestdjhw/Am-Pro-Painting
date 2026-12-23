import React from "react"

function Svg({ className = "size-5", children, strokeWidth = 2 }) {
  return (
    <svg className={className} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={strokeWidth} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
      {children}
    </svg>
  )
}

export const ArrowIcon = p => <Svg {...p}><path d="M5 12h14M13 6l6 6-6 6" /></Svg>
export const ArrowLeftIcon = p => <Svg {...p}><path d="M19 12H5M11 6l-6 6 6 6" /></Svg>
export const ChevronIcon = p => <Svg {...p}><path d="M6 9l6 6 6-6" /></Svg>
export const CheckIcon = p => <Svg {...p}><path d="M5 12.5l4.5 4.5L19 7" /></Svg>
export const CloseIcon = p => <Svg {...p}><path d="M6 6l12 12M18 6L6 18" /></Svg>
export const MenuIcon = p => <Svg {...p}><path d="M4 7h16M4 12h16M4 17h16" /></Svg>
export const SendIcon = p => <Svg {...p}><path d="M4 12l16-8-6 16-2.5-6.5L4 12z" /></Svg>
export const PhoneIcon = p => (
  <Svg {...p}><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" /></Svg>
)
export const ChatIcon = p => (
  <Svg {...p}><path d="M21 12a8 8 0 01-11.6 7.1L4 20l1.1-4.6A8 8 0 1121 12z" /><path d="M8.5 12h.01M12 12h.01M15.5 12h.01" strokeWidth={3} /></Svg>
)

export function SocialIcon({ name, className = "size-4" }) {
  if (name === "facebook") {
    return (
      <svg className={className} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.4H8v3h2.6V21h2.9z" />
      </svg>
    )
  }
  if (name === "instagram") {
    return (
      <Svg className={className}><rect x="3.5" y="3.5" width="17" height="17" rx="5" /><circle cx="12" cy="12" r="4" /><path d="M17.3 6.7h.01" strokeWidth={3} /></Svg>
    )
  }
  // Yelp: simple burst mark (no brand artwork).
  return (
    <svg className={className} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M11 3.2c0-.6-.6-1-1.2-.8L6.5 3.6c-.6.2-.8.9-.4 1.4l3.8 5.6c.4.6 1.1.3 1.1-.4V3.2zM9 13.1l-4.6-1.5c-.6-.2-1.2.3-1.1.9l.4 3.3c.1.6.8.9 1.3.6l4.2-2.4c.6-.3.5-.8-.2-.9zm2.3 2.6l-3 3.8c-.4.5-.2 1.2.4 1.4l3.1 1.1c.6.2 1.2-.2 1.2-.8V16c0-.7-.9-1-1.7-.3zm2.6-1.4l4.6 1.4c.6.2 1.2-.3 1.1-.9l-.5-3.3c-.1-.6-.8-.9-1.3-.6l-4.1 2.5c-.5.4-.4.8.2.9zm4.3-6l-3.1-1.3c-.6-.2-1.2.2-1.2.8l.1 4.8c0 .7.9.9 1.3.4l3.1-3.4c.4-.5.3-1.1-.2-1.3z" />
    </svg>
  )
}
