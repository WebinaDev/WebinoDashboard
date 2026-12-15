import type { SVGProps } from "react"

type IconProps = SVGProps<SVGSVGElement> & { size?: number }

function Svg({ size = 20, children, ...rest }: IconProps & { children: React.ReactNode }) {
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth={1.7}
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
      {...rest}
    >
      {children}
    </svg>
  )
}

export const IconSearch = (p: IconProps) => (
  <Svg {...p}><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></Svg>
)
export const IconUser = (p: IconProps) => (
  <Svg {...p}><circle cx="12" cy="8" r="4" /><path d="M4.5 20.5c1.4-3.6 4.2-5.5 7.5-5.5s6.1 1.9 7.5 5.5" /></Svg>
)
export const IconHeart = (p: IconProps & { filled?: boolean }) => {
  const { filled, ...rest } = p
  return (
    <Svg {...rest}>
      <path d="M12 20.3s-7.8-4.6-7.8-10.3A4.4 4.4 0 0 1 12 7.4a4.4 4.4 0 0 1 7.8 2.6c0 5.7-7.8 10.3-7.8 10.3Z" fill={filled ? "currentColor" : "none"} />
    </Svg>
  )
}
export const IconMenu = (p: IconProps) => (
  <Svg {...p}><path d="M4 7h16M4 12h16M4 17h10" /></Svg>
)
export const IconBag = (p: IconProps) => (
  <Svg {...p}><path d="M5 8h14l-1 12H6L5 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></Svg>
)
export const IconPercent = (p: IconProps) => (
  <Svg {...p}><path d="m6 18 12-12" /><circle cx="8" cy="8" r="2.2" /><circle cx="16" cy="16" r="2.2" /></Svg>
)
export const IconMic = (p: IconProps) => (
  <Svg {...p}><rect x="9" y="3" width="6" height="11" rx="3" /><path d="M5.5 11a6.5 6.5 0 0 0 13 0M12 17.5V21" /></Svg>
)
export const IconChevronDown = (p: IconProps) => (
  <Svg {...p}><path d="m6 9 6 6 6-6" /></Svg>
)
export const IconChevronLeft = (p: IconProps) => (
  <Svg {...p}><path d="m14 6-6 6 6 6" /></Svg>
)
export const IconClose = (p: IconProps) => (
  <Svg {...p}><path d="M6 6l12 12M18 6 6 18" /></Svg>
)
export const IconClock = (p: IconProps) => (
  <Svg {...p}><circle cx="12" cy="12" r="8.5" /><path d="M12 7.5V12l3 2" /></Svg>
)
export const IconHome = (p: IconProps) => (
  <Svg {...p}><path d="m3.5 11 8.5-7 8.5 7" /><path d="M5.5 9.5V20h13V9.5" /></Svg>
)
export const IconGrid = (p: IconProps) => (
  <Svg {...p}><rect x="4" y="4" width="7" height="7" rx="1.4" /><rect x="13" y="4" width="7" height="7" rx="1.4" /><rect x="4" y="13" width="7" height="7" rx="1.4" /><rect x="13" y="13" width="7" height="7" rx="1.4" /></Svg>
)
export const IconBook = (p: IconProps) => (
  <Svg {...p}><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v15.5H6.5A2.5 2.5 0 0 0 4 21V5.5Z" /><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H19" /></Svg>
)
export const IconQuestion = (p: IconProps) => (
  <Svg {...p}><circle cx="12" cy="12" r="8.5" /><path d="M9.7 9.5a2.4 2.4 0 1 1 3.5 2.1c-.7.4-1.2.9-1.2 1.9" /><path d="M12 16.5h.01" /></Svg>
)
export const IconMail = (p: IconProps) => (
  <Svg {...p}><rect x="3.5" y="5.5" width="17" height="13" rx="2" /><path d="m4.5 7 7.5 6 7.5-6" /></Svg>
)
export const IconInfo = (p: IconProps) => (
  <Svg {...p}><circle cx="12" cy="12" r="8.5" /><path d="M12 11v5M12 8h.01" /></Svg>
)
export const IconTruck = (p: IconProps) => (
  <Svg {...p}><path d="M3 7h10v9H3zM13 10h4l3 3v3h-7" /><circle cx="7" cy="18" r="1.6" /><circle cx="17" cy="18" r="1.6" /></Svg>
)
export const IconShield = (p: IconProps) => (
  <Svg {...p}><path d="m12 3 7 2.6v5.2c0 4.3-2.9 7.6-7 10.2-4.1-2.6-7-5.9-7-10.2V5.6L12 3Z" /><path d="m8.8 12 2.2 2.2 4.2-4.4" /></Svg>
)
export const IconCard = (p: IconProps) => (
  <Svg {...p}><rect x="3" y="5.5" width="18" height="13" rx="2" /><path d="M3 10h18M7 14.5h4" /></Svg>
)
export const IconStar = (p: IconProps & { filled?: boolean }) => {
  const { filled, ...rest } = p
  return (
    <Svg {...rest}>
      <path d="m12 3.5 2.6 5.3 5.9.8-4.3 4.1 1 5.8L12 16.8l-5.2 2.7 1-5.8-4.3-4.1 5.9-.8L12 3.5Z" fill={filled ? "currentColor" : "none"} />
    </Svg>
  )
}

export const IconSend = (p: IconProps) => <Svg {...p}>
  <path d="M21.5 3.5 2.5 10.8l7.2 2.4 2.4 7.3 9.4-17Z" />
  <path d="M21.5 3.5 9.7 13.2" />
</Svg>

export const IconChevronRight = (p: IconProps) => <Svg {...p}>
  <path d="m9 5 7 7-7 7" />
</Svg>

export const IconPhone = (p: IconProps) => <Svg {...p}>
  <path d="M6.5 3.5h3l1.5 4-2 1.4a12 12 0 0 0 5.1 5.1l1.4-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z" />
</Svg>

export const IconArrowUp = (p: IconProps) => <Svg {...p}>
  <path d="M12 20V4M5.5 10.5 12 4l6.5 6.5" />
</Svg>

export const IconSort = (p: IconProps) => <Svg {...p}>
  <path d="M4 7h9M4 12h13M4 17h6" />
  <path d="M17.5 5v14M14.5 16l3 3 3-3" />
</Svg>

export const IconFilter = (p: IconProps) => <Svg {...p}>
  <path d="M4 5.5h16l-6.2 7.4v5.6l-3.6 1.6v-7.2L4 5.5Z" />
</Svg>

export const IconList = (p: IconProps) => <Svg {...p}>
  <path d="M4 6h3M4 12h3M4 18h3" />
  <path d="M10 6h10M10 12h10M10 18h10" />
</Svg>

export const IconCheck = (p: IconProps) => <Svg {...p}>
  <path d="m5 12.5 4.5 4.5L19 7.5" />
</Svg>
