import { FadeIn, Stagger, StaggerItem } from './motion'
import { HeroDashboard } from './illustrations'
import {
  IconScale,
  IconCalculator,
  IconTrendUp,
  IconSliders,
  IconUser,
  IconLayout,
  IconReport,
  IconChat,
  IconArrow,
} from './icons'

const CARDS = [
  {
    icon: IconCalculator,
    title: 'Cálculos baseados em parâmetros reais',
    text: 'Considere juros, CET, taxa administrativa, fundo de reserva, seguros e prazo de pagamento.',
  },
  {
    icon: IconTrendUp,
    title: 'Economia estimada em tempo real',
    text: 'Descubra imediatamente quanto você pode economizar ao comparar as duas modalidades.',
  },
  {
    icon: IconSliders,
    title: 'Simule cenários diferentes',
    text: 'Altere entrada, prazo, juros ou taxa administrativa e veja como o resultado muda automaticamente.',
  },
  {
    icon: IconUser,
    title: 'Análise personalizada do seu perfil',
    text: 'Receba uma recomendação baseada nas informações inseridas e entenda qual alternativa faz mais sentido para sua realidade.',
  },
  {
    icon: IconLayout,
    title: 'Interface simples e intuitiva',
    text: 'Preencha os campos em poucos minutos e visualize uma comparação clara, organizada e fácil de entender.',
  },
  {
    icon: IconReport,
    title: 'Relatório completo da simulação',
    text: 'Gere um resumo com todos os valores calculados para consultar depois ou compartilhar.',
  },
  {
    icon: IconChat,
    title: 'Fale com uma especialista quando quiser',
    text: 'Caso ainda tenha dúvidas, envie sua simulação e receba uma análise personalizada da equipe da R Souza Consórcios.',
  },
]

export default function Features() {
  return (
    <section id="como-funciona" className="py-20 sm:py-24 lg:py-28">
      <div className="container-page">
        <FadeIn className="mx-auto max-w-2xl text-center">
          <span className="eyebrow">Recursos</span>
          <h2 className="section-title mt-4">Tudo o que você precisa para decidir com clareza</h2>
          <p className="mt-4 text-lg text-ink-500">
            Uma ferramenta completa que transforma seus números em uma comparação simples de entender.
          </p>
        </FadeIn>

        {/* Main full-width card */}
        <FadeIn delay={0.05}>
          <div
            id="comparacao"
            className="mt-12 grid scroll-mt-24 overflow-hidden rounded-3xl border border-brand-100 bg-gradient-to-br from-brand-900 to-brand-700 text-white shadow-glow lg:grid-cols-2"
          >
            <div className="flex flex-col justify-center p-8 sm:p-10 lg:p-12">
              <span className="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-brand-100 ring-1 ring-inset ring-white/15">
                <IconScale className="h-4 w-4" />
                Recurso principal
              </span>
              <h3 className="mt-5 text-2xl font-bold leading-snug sm:text-3xl">
                Compare Consórcio e Financiamento lado a lado
              </h3>
              <p className="mt-4 max-w-md text-base leading-relaxed text-brand-100">
                Veja o custo total de cada opção utilizando os dados da sua própria simulação — sem achismos,
                apenas números reais organizados de forma clara.
              </p>
              <div className="mt-8">
                <a
                  href="#simulador"
                  className="group inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-[15px] font-semibold text-brand-800 shadow-lg transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-50"
                >
                  Comparar agora
                  <IconArrow className="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" />
                </a>
              </div>
            </div>
            <div className="relative flex items-center justify-center p-6 sm:p-8 lg:p-10">
              <div
                aria-hidden
                className="absolute inset-0 opacity-30"
                style={{
                  backgroundImage:
                    'radial-gradient(circle at 1px 1px, rgba(255,255,255,0.35) 1px, transparent 0)',
                  backgroundSize: '30px 30px',
                }}
              />
              <div className="relative w-full max-w-md rounded-2xl bg-white/5 p-3 ring-1 ring-inset ring-white/10 backdrop-blur-sm">
                <HeroDashboard className="w-full rounded-xl" />
              </div>
            </div>
          </div>
        </FadeIn>

        {/* Secondary grid */}
        <Stagger className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" gap={0.08}>
          {CARDS.map(({ icon: Icon, title, text }) => (
            <StaggerItem key={title}>
              <article className="card card-hover group h-full">
                <span className="grid h-12 w-12 place-items-center rounded-xl bg-brand-50 text-brand-700 ring-1 ring-inset ring-brand-100 transition-colors duration-300 group-hover:bg-brand-600 group-hover:text-white">
                  <Icon className="h-6 w-6" />
                </span>
                <h3 className="mt-5 text-lg font-bold text-ink-900">{title}</h3>
                <p className="mt-2 text-[15px] leading-relaxed text-ink-500">{text}</p>
              </article>
            </StaggerItem>
          ))}
        </Stagger>
      </div>
    </section>
  )
}
