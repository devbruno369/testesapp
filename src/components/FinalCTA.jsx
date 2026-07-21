import { motion, useReducedMotion } from 'framer-motion'
import { FadeIn } from './motion'
import { PhoneMockup } from './illustrations'
import { IconArrow, IconCheck } from './icons'

export default function FinalCTA() {
  const reduce = useReducedMotion()

  return (
    <section id="simulador" className="scroll-mt-24 py-20 sm:py-24 lg:py-28">
      <div className="container-page">
        <div className="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 px-6 py-14 shadow-glow sm:px-10 sm:py-16 lg:px-16">
          {/* animated backdrop */}
          <div aria-hidden className="pointer-events-none absolute inset-0 overflow-hidden">
            <div
              className={`absolute -left-16 -top-20 h-72 w-72 rounded-full bg-brand-400/30 blur-3xl ${
                reduce ? '' : 'animate-gradient-shift'
              }`}
            />
            <div
              className={`absolute -bottom-24 right-0 h-80 w-80 rounded-full bg-sky-400/25 blur-3xl ${
                reduce ? '' : 'animate-float'
              }`}
            />
            <div
              className="absolute inset-0 opacity-25"
              style={{
                backgroundImage:
                  'radial-gradient(circle at 1px 1px, rgba(255,255,255,0.35) 1px, transparent 0)',
                backgroundSize: '34px 34px',
              }}
            />
          </div>

          <div className="relative grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
            {/* Left column */}
            <FadeIn>
              <h2 className="text-balance text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">
                Pare de decidir no escuro. Compare agora consórcio e financiamento com base em números reais.
              </h2>
              <p className="mt-5 max-w-lg text-lg leading-relaxed text-brand-100">
                Leva poucos minutos, é totalmente gratuito e não exige cadastro. Descubra qual opção pesa
                menos no seu bolso.
              </p>

              <div className="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <a
                  href="#simulador"
                  className="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-7 py-4 text-[15px] font-semibold text-brand-800 shadow-lg transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-50 sm:w-auto"
                >
                  Simular Gratuitamente
                  <IconArrow className="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" />
                </a>
                <a
                  href="#comparacao"
                  className="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/5 px-7 py-4 text-[15px] font-semibold text-white backdrop-blur transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/10 sm:w-auto"
                >
                  Ver Comparação
                </a>
              </div>

              <ul className="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-brand-100">
                {['Sem custo', 'Sem cadastro obrigatório', 'Resultado em segundos'].map((t) => (
                  <li key={t} className="flex items-center gap-2">
                    <span className="grid h-5 w-5 place-items-center rounded-full bg-white/15 text-white">
                      <IconCheck className="h-3.5 w-3.5" strokeWidth={2.6} />
                    </span>
                    {t}
                  </li>
                ))}
              </ul>
            </FadeIn>

            {/* Right column — phone mockup */}
            <FadeIn delay={0.1} className="flex justify-center lg:justify-end">
              <div className={`w-48 sm:w-56 ${reduce ? '' : 'animate-float'}`}>
                <PhoneMockup className="w-full" />
              </div>
            </FadeIn>
          </div>
        </div>
      </div>
    </section>
  )
}
