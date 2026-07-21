import { FadeIn } from './motion'
import { IconCheck } from './icons'

const ITEMS = [
  'Baseada em cálculos reais',
  'Comparação imparcial',
  'Sem promessa de venda',
  'Resultado em segundos',
  'Dados informados por você',
  'Simulação gratuita',
]

export default function Credibility() {
  return (
    <section aria-label="Motivos para confiar" className="border-y border-slate-100 bg-slate-50/60">
      <div className="container-page py-8 sm:py-10">
        <FadeIn>
          <p className="mb-6 text-center text-xs font-semibold uppercase tracking-widest text-ink-400">
            Uma comparação em que você pode confiar
          </p>
          <ul className="flex flex-wrap items-center justify-center gap-x-6 gap-y-3 sm:gap-x-8">
            {ITEMS.map((t) => (
              <li key={t} className="flex items-center gap-2 text-sm font-medium text-ink-700">
                <span className="grid h-5 w-5 place-items-center rounded-full bg-brand-100 text-brand-700">
                  <IconCheck className="h-3.5 w-3.5" strokeWidth={2.6} />
                </span>
                {t}
              </li>
            ))}
          </ul>
        </FadeIn>
      </div>
    </section>
  )
}
