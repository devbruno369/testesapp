export default function Footer() {
  return (
    <footer id="contato" className="scroll-mt-24 border-t border-slate-100 bg-white">
      <div className="container-page py-12">
        <div className="flex flex-col items-center justify-between gap-8 sm:flex-row sm:items-start">
          <div className="max-w-sm text-center sm:text-left">
            <div className="flex items-center justify-center gap-2.5 sm:justify-start">
              <span className="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white shadow-lift">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
                  <rect x="3" y="12" width="4" height="8" rx="1.4" fill="#93c5fd" />
                  <rect x="10" y="6" width="4" height="14" rx="1.4" fill="#ffffff" />
                  <rect x="17" y="9" width="4" height="11" rx="1.4" fill="#60a5fa" />
                </svg>
              </span>
              <span className="text-[15px] font-extrabold tracking-tight text-ink-900">
                Simulador Consórcio x Financiamento
              </span>
            </div>
            <p className="mt-4 text-sm leading-relaxed text-ink-400">
              Uma comparação imparcial, baseada nos seus números, para ajudar você a decidir entre consórcio e
              financiamento com segurança.
            </p>
          </div>

          <div className="flex flex-col items-center gap-3 sm:items-end">
            <span className="text-xs font-semibold uppercase tracking-widest text-ink-400">Redes</span>
            <a
              href="https://instagram.com/rsouzaconsorcios"
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-ink-700 transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
            >
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" aria-hidden>
                <rect x="3" y="3" width="18" height="18" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
              </svg>
              @rsouzaconsorcios
            </a>
          </div>
        </div>

        <div className="mt-10 flex flex-col items-center justify-between gap-3 border-t border-slate-100 pt-6 text-center text-sm text-ink-400 sm:flex-row sm:text-left">
          <p>Simulador Consórcio x Financiamento © 2025</p>
          <p>Feito com dados informados por você — sem promessa de venda.</p>
        </div>
      </div>
    </footer>
  )
}
