/* Self-contained, crisp SVG illustrations — no external image requests. */

export function HeroDashboard({ className = '' }) {
  return (
    <svg
      className={className}
      viewBox="0 0 640 480"
      role="img"
      aria-label="Prévia do simulador comparando o custo total do consórcio e do financiamento"
      xmlns="http://www.w3.org/2000/svg"
    >
      <defs>
        <linearGradient id="hd-fin" x1="0" y1="1" x2="0" y2="0">
          <stop offset="0" stopColor="#93c5fd" />
          <stop offset="1" stopColor="#60a5fa" />
        </linearGradient>
        <linearGradient id="hd-con" x1="0" y1="1" x2="0" y2="0">
          <stop offset="0" stopColor="#1d4ed8" />
          <stop offset="1" stopColor="#2563eb" />
        </linearGradient>
        <linearGradient id="hd-screen" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stopColor="#ffffff" />
          <stop offset="1" stopColor="#f5f8ff" />
        </linearGradient>
        <filter id="hd-shadow" x="-20%" y="-20%" width="140%" height="150%">
          <feDropShadow dx="0" dy="22" stdDeviation="26" floodColor="#1e3a8a" floodOpacity="0.16" />
        </filter>
      </defs>

      {/* Window */}
      <g filter="url(#hd-shadow)">
        <rect x="24" y="20" width="592" height="440" rx="22" fill="url(#hd-screen)" stroke="#e6edf9" />
        {/* Top bar */}
        <rect x="24" y="20" width="592" height="52" rx="22" fill="#ffffff" />
        <rect x="24" y="52" width="592" height="20" fill="#ffffff" />
        <circle cx="52" cy="46" r="5" fill="#f0455a" opacity="0.55" />
        <circle cx="72" cy="46" r="5" fill="#f5b544" opacity="0.6" />
        <circle cx="92" cy="46" r="5" fill="#34c56b" opacity="0.6" />
        <rect x="220" y="38" width="200" height="16" rx="8" fill="#eef2fb" />
        <rect x="250" y="42" width="60" height="8" rx="4" fill="#c7d5f0" />
        <line x1="24" y1="72" x2="616" y2="72" stroke="#eef2fb" />
      </g>

      {/* Header row */}
      <rect x="48" y="92" width="150" height="12" rx="6" fill="#1e3a8a" opacity="0.9" />
      <rect x="48" y="112" width="240" height="8" rx="4" fill="#c7d5f0" />
      <rect x="500" y="92" width="92" height="30" rx="8" fill="#1d4ed8" />
      <rect x="520" y="103" width="52" height="8" rx="4" fill="#ffffff" opacity="0.95" />

      {/* Result cards */}
      <g>
        <rect x="48" y="146" width="258" height="96" rx="14" fill="#f7faff" stroke="#e2ebfb" />
        <circle cx="76" cy="176" r="12" fill="#dbeafe" />
        <rect x="70" y="171" width="12" height="10" rx="2" fill="#2563eb" />
        <rect x="102" y="166" width="120" height="9" rx="4" fill="#93a7cf" />
        <rect x="102" y="184" width="150" height="20" rx="6" fill="#1d4ed8" />
        <rect x="66" y="216" width="180" height="8" rx="4" fill="#cdd9f0" />
      </g>
      <g>
        <rect x="334" y="146" width="258" height="96" rx="14" fill="#eff5ff" stroke="#cfe0fb" />
        <circle cx="362" cy="176" r="12" fill="#bfdbfe" />
        <path d="M356 176l4 4 8-9" stroke="#1d4ed8" strokeWidth="2.4" fill="none" strokeLinecap="round" strokeLinejoin="round" />
        <rect x="388" y="166" width="120" height="9" rx="4" fill="#7f9bd0" />
        <rect x="388" y="184" width="150" height="20" rx="6" fill="#0f2657" />
        <rect x="352" y="216" width="150" height="8" rx="4" fill="#a9c1ea" />
        <rect x="512" y="156" width="66" height="20" rx="10" fill="#dcfce7" />
        <path d="M524 166l3 3 6-7" stroke="#16a34a" strokeWidth="2.2" fill="none" strokeLinecap="round" strokeLinejoin="round" />
        <rect x="538" y="162" width="30" height="8" rx="4" fill="#16a34a" opacity="0.85" />
      </g>

      {/* Comparison bar chart */}
      <rect x="48" y="266" width="544" height="176" rx="16" fill="#ffffff" stroke="#eef2fb" />
      <rect x="72" y="286" width="120" height="9" rx="4" fill="#93a7cf" />
      {/* grid lines */}
      {[0, 1, 2, 3].map((i) => (
        <line key={i} x1="72" y1={324 + i * 26} x2="568" y2={324 + i * 26} stroke="#f1f5fd" />
      ))}
      {/* Bars: Financiamento (light) vs Consórcio (dark) grouped */}
      {[
        { x: 120, fin: 88, con: 58 },
        { x: 250, fin: 104, con: 66 },
        { x: 380, fin: 96, con: 50 },
        { x: 490, fin: 112, con: 72 },
      ].map((b, i) => (
        <g key={i}>
          <rect x={b.x} y={402 - b.fin} width="26" height={b.fin} rx="5" fill="url(#hd-fin)" />
          <rect x={b.x + 32} y={402 - b.con} width="26" height={b.con} rx="5" fill="url(#hd-con)" />
        </g>
      ))}
      <line x1="72" y1="402" x2="568" y2="402" stroke="#dbe4f5" />
      {/* legend */}
      <rect x="392" y="285" width="12" height="12" rx="3" fill="url(#hd-fin)" />
      <rect x="410" y="288" width="70" height="7" rx="3" fill="#b9c8e6" />
      <rect x="492" y="285" width="12" height="12" rx="3" fill="url(#hd-con)" />
      <rect x="510" y="288" width="56" height="7" rx="3" fill="#8aa3d4" />
    </svg>
  )
}

export function PhoneMockup({ className = '' }) {
  return (
    <svg
      className={className}
      viewBox="0 0 300 600"
      role="img"
      aria-label="Aplicativo do simulador em um smartphone"
      xmlns="http://www.w3.org/2000/svg"
    >
      <defs>
        <linearGradient id="pm-fin" x1="0" y1="1" x2="0" y2="0">
          <stop offset="0" stopColor="#93c5fd" />
          <stop offset="1" stopColor="#60a5fa" />
        </linearGradient>
        <linearGradient id="pm-con" x1="0" y1="1" x2="0" y2="0">
          <stop offset="0" stopColor="#1d4ed8" />
          <stop offset="1" stopColor="#2563eb" />
        </linearGradient>
        <filter id="pm-shadow" x="-30%" y="-15%" width="160%" height="130%">
          <feDropShadow dx="0" dy="24" stdDeviation="30" floodColor="#1e3a8a" floodOpacity="0.22" />
        </filter>
      </defs>

      <g filter="url(#pm-shadow)">
        <rect x="34" y="20" width="232" height="560" rx="40" fill="#0b1220" />
        <rect x="44" y="30" width="212" height="540" rx="32" fill="#ffffff" />
      </g>
      {/* notch */}
      <rect x="118" y="40" width="64" height="14" rx="7" fill="#0b1220" />

      {/* app header */}
      <rect x="44" y="66" width="212" height="70" rx="0" fill="#0f2657" />
      <rect x="68" y="88" width="90" height="9" rx="4" fill="#ffffff" opacity="0.95" />
      <rect x="68" y="104" width="130" height="7" rx="3" fill="#7f9bd0" />
      <circle cx="230" cy="101" r="12" fill="#1d4ed8" />
      <path d="M224 101l4 4 8-9" stroke="#fff" strokeWidth="2.2" fill="none" strokeLinecap="round" strokeLinejoin="round" />

      {/* winner banner */}
      <rect x="64" y="152" width="172" height="58" rx="12" fill="#eff5ff" stroke="#cfe0fb" />
      <rect x="80" y="166" width="70" height="8" rx="4" fill="#7f9bd0" />
      <rect x="80" y="182" width="104" height="16" rx="5" fill="#0f2657" />
      <rect x="196" y="164" width="30" height="18" rx="9" fill="#dcfce7" />
      <path d="M205 173l3 3 6-7" stroke="#16a34a" strokeWidth="2" fill="none" strokeLinecap="round" strokeLinejoin="round" />

      {/* two option rows */}
      <g>
        <rect x="64" y="224" width="172" height="46" rx="10" fill="#f7faff" stroke="#e2ebfb" />
        <circle cx="86" cy="247" r="9" fill="#dbeafe" />
        <rect x="104" y="238" width="60" height="8" rx="4" fill="#93a7cf" />
        <rect x="104" y="252" width="90" height="10" rx="5" fill="#1d4ed8" />
      </g>
      <g>
        <rect x="64" y="278" width="172" height="46" rx="10" fill="#f7faff" stroke="#e2ebfb" />
        <circle cx="86" cy="301" r="9" fill="#e5edf9" />
        <rect x="104" y="292" width="60" height="8" rx="4" fill="#93a7cf" />
        <rect x="104" y="306" width="90" height="10" rx="5" fill="#0f2657" />
      </g>

      {/* mini chart */}
      <rect x="64" y="338" width="172" height="150" rx="12" fill="#ffffff" stroke="#eef2fb" />
      {[0, 1, 2].map((i) => (
        <line key={i} x1="82" y1={378 + i * 30} x2="218" y2={378 + i * 30} stroke="#f1f5fd" />
      ))}
      {[
        { x: 96, fin: 70, con: 44 },
        { x: 148, fin: 84, con: 52 },
        { x: 190, fin: 60, con: 36 },
      ].map((b, i) => (
        <g key={i}>
          <rect x={b.x} y={462 - b.fin} width="14" height={b.fin} rx="4" fill="url(#pm-fin)" />
          <rect x={b.x + 16} y={462 - b.con} width="14" height={b.con} rx="4" fill="url(#pm-con)" />
        </g>
      ))}
      <line x1="82" y1="462" x2="218" y2="462" stroke="#dbe4f5" />

      {/* CTA button */}
      <rect x="64" y="504" width="172" height="44" rx="12" fill="#1d4ed8" />
      <rect x="112" y="521" width="76" height="10" rx="5" fill="#ffffff" opacity="0.95" />
    </svg>
  )
}

const AVATAR_THEMES = {
  blue: { from: '#2563eb', to: '#1e3a8a', skin: '#f2c9a8' },
  sky: { from: '#0ea5e9', to: '#1d4ed8', skin: '#f4d0b0' },
  indigo: { from: '#4f46e5', to: '#1e40af', skin: '#e8b894' },
}

/** Friendly, minimal illustrated avatar (no external images). */
export function Avatar({ theme = 'blue', className = '', id = 'a' }) {
  const t = AVATAR_THEMES[theme] || AVATAR_THEMES.blue
  return (
    <svg
      className={className}
      viewBox="0 0 96 96"
      role="img"
      aria-label="Foto de perfil de cliente"
      xmlns="http://www.w3.org/2000/svg"
    >
      <defs>
        <linearGradient id={`av-bg-${id}`} x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stopColor={t.from} />
          <stop offset="1" stopColor={t.to} />
        </linearGradient>
        <clipPath id={`av-clip-${id}`}>
          <circle cx="48" cy="48" r="48" />
        </clipPath>
      </defs>
      <g clipPath={`url(#av-clip-${id})`}>
        <rect width="96" height="96" fill={`url(#av-bg-${id})`} />
        {/* shoulders */}
        <path d="M14 96c2-20 16-30 34-30s32 10 34 30" fill="#ffffff" opacity="0.94" />
        <path d="M22 96c1.5-14 12-22 26-22s24.5 8 26 22" fill="#e7eefb" />
        {/* neck + head */}
        <rect x="42" y="45" width="12" height="16" rx="6" fill={t.skin} />
        <circle cx="48" cy="38" r="17" fill={t.skin} />
        {/* hair */}
        <path d="M31 38c0-11 8-19 17-19s17 8 17 19c0-6-4-9-8-9-2-4-6-5-9-5-8 0-17 5-17 14Z" fill="#3a2c22" opacity="0.85" />
        {/* subtle smile */}
        <path d="M43 42c1.6 2 8.4 2 10 0" stroke="#b5765a" strokeWidth="1.6" fill="none" strokeLinecap="round" />
      </g>
      <circle cx="48" cy="48" r="47" fill="none" stroke="#ffffff" strokeOpacity="0.35" />
    </svg>
  )
}

export function TrustBadge({ className = '' }) {
  return (
    <svg
      className={className}
      viewBox="0 0 48 48"
      role="img"
      aria-label="Selo de confiança"
      xmlns="http://www.w3.org/2000/svg"
    >
      <defs>
        <linearGradient id="tb-g" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stopColor="#3b82f6" />
          <stop offset="1" stopColor="#1e3a8a" />
        </linearGradient>
      </defs>
      <path
        d="M24 3l16 6v12c0 11-7 18-16 24C15 39 8 32 8 21V9l16-6Z"
        fill="url(#tb-g)"
      />
      <path
        d="M17 24l5 5 10-11"
        stroke="#fff"
        strokeWidth="3.4"
        fill="none"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  )
}
