import { motion, useReducedMotion } from 'framer-motion'
import { HeroDashboard, TrustBadge } from './illustrations'
import { IconArrow, IconCheck } from './icons'

const easeOut = [0.22, 1, 0.36, 1]

function GradientBackdrop() {
  const reduce = useReducedMotion()
  return (
    <div aria-hidden className="pointer-events-none absolute inset-0 overflow-hidden">
      <div className="absolute inset-0 bg-gradient-to-b from-brand-50/70 via-white to-white" />
      <div
        className={`absolute -left-24 -top-24 h-[26rem] w-[26rem] rounded-full bg-brand-200/40 blur-3xl ${
          reduce ? '' : 'animate-gradient-shift'
        }`}
      />
      <div
        className={`absolute -right-20 top-24 h-[22rem] w-[22rem] rounded-full bg-sky-200/40 blur-3xl ${
          reduce ? '' : 'animate-float'
        }`}
      />
      <div
        className="absolute inset-0 opacity-[0.5]"
        style={{
          backgroundImage:
            'radial-gradient(circle at 1px 1px, rgba(37,99,235,0.10) 1px, transparent 0)',
          backgroundSize: '38px 38px',
          maskImage: 'radial-gradient(ellipse 80% 60% at 50% 0%, black, transparent 75%)',
          WebkitMaskImage: 'radial-gradient(ellipse 80% 60% at 50% 0%, black, transparent 75%)',
        }}
      />
    </div>
  )
}

const item = {
  hidden: { opacity: 0, y: 26 },
  show: { opacity: 1, y: 0, transition: { duration: 0.7, ease: easeOut } },
}

export default function Hero() {
  const reduce = useReducedMotion()

  return (
    <section id="topo" className="relative pt-28 pb-16 sm:pt-32 lg:pt-36 lg:pb-24">
      <GradientBackdrop />

      <div className="container-page relative">
        <div className="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-8">
          {/* Copy */}
          <motion.div
            initial="hidden"
            animate="show"
            variants={{ show: { transition: { staggerChildren: 0.12 } } }}
          >
            <motion.div variants={item}>
              <span className="eyebrow">
                <TrustBadge className="h-4 w-4" />
                Baseado em cálculos reais do mercado brasileiro
              </span>
            </motion.div>

            <motion.h1
              variants={item}
              className="mt-5 text-balance text-4xl font-extrabold leading-[1.08] tracking-tight text-ink-900 sm:text-5xl lg:text-[3.4rem]"
            >
              Consórcio ou Financiamento?{' '}
              <span className="bg-gradient-to-r from-brand-600 to-brand-800 bg-clip-text text-transparent">
                Descubra qual opção faz você economizar mais dinheiro.
              </span>
            </motion.h1>

            <motion.p variants={item} className="mt-5 max-w-xl text-pretty text-lg leading-relaxed text-ink-500">
              Informe os valores da sua compra e compare, lado a lado, o custo total do financiamento e do
              consórcio. Tome uma decisão baseada em números reais, não em promessas de vendedores ou gerentes.
            </motion.p>

            <motion.div variants={item} className="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
              <a href="#simulador" className="btn-primary group w-full sm:w-auto">
                Simular Gratuitamente
                <IconArrow className="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" />
              </a>
              <a href="#comparacao" className="btn-secondary w-full sm:w-auto">
                Ver Comparação
              </a>
            </motion.div>

            <motion.ul variants={item} className="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-ink-500">
              {['Simulação gratuita', 'Sem cadastro obrigatório', 'Resultado em poucos segundos'].map((t) => (
                <li key={t} className="flex items-center gap-2">
                  <span className="grid h-5 w-5 place-items-center rounded-full bg-brand-100 text-brand-700">
                    <IconCheck className="h-3.5 w-3.5" strokeWidth={2.4} />
                  </span>
                  {t}
                </li>
              ))}
            </motion.ul>
          </motion.div>

          {/* Visual */}
          <motion.div
            initial={reduce ? { opacity: 0 } : { opacity: 0, y: 40, scale: 0.96 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            transition={{ duration: 0.9, ease: easeOut, delay: 0.15 }}
            className="relative"
          >
            <div className={`relative ${reduce ? '' : 'animate-float'}`}>
              <HeroDashboard className="w-full drop-shadow-xl" />
            </div>

            {/* Floating economy chip */}
            <motion.div
              initial={{ opacity: 0, y: 12 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.9, duration: 0.6, ease: easeOut }}
              className="absolute -bottom-3 left-2 hidden rounded-2xl border border-slate-100 bg-white/95 px-4 py-3 shadow-lift backdrop-blur sm:flex sm:items-center sm:gap-3"
            >
              <span className="grid h-9 w-9 place-items-center rounded-xl bg-green-100 text-green-600">
                <IconCheck className="h-5 w-5" strokeWidth={2.4} />
              </span>
              <div className="leading-tight">
                <div className="text-xs font-medium text-ink-400">Economia estimada</div>
                <div className="text-base font-bold text-ink-900">até 32% no custo total</div>
              </div>
            </motion.div>
          </motion.div>
        </div>
      </div>
    </section>
  )
}
