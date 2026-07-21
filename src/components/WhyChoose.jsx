import { FadeIn, Stagger, StaggerItem } from './motion'
import { IconScale, IconCalculator, IconUser, IconBolt, IconLayout, IconShield } from './icons'

const PILLARS = [
  {
    icon: IconScale,
    title: 'Comparação imparcial',
    text: 'Compare consórcio e financiamento com base nos seus próprios números, sem influência de bancos ou vendedores.',
  },
  {
    icon: IconCalculator,
    title: 'Cálculos completos',
    text: 'Considere juros, CET, taxa administrativa, fundo de reserva, seguros, reajustes e prazo para obter uma visão mais completa do custo.',
  },
  {
    icon: IconUser,
    title: 'Simulação personalizada',
    text: 'Cada resultado é gerado com base nas informações que você informar, tornando a análise muito mais útil para a sua realidade.',
  },
  {
    icon: IconBolt,
    title: 'Resultado em poucos segundos',
    text: 'Preencha os dados e descubra rapidamente qual alternativa pode representar o menor custo para o seu caso.',
  },
  {
    icon: IconLayout,
    title: 'Interface simples e intuitiva',
    text: 'Sem planilhas complicadas. Um simulador pensado para qualquer pessoa utilizar.',
  },
  {
    icon: IconShield,
    title: 'Apoio de uma especialista',
    text: 'Se desejar, envie sua simulação para a R Souza Consórcios e receba uma análise personalizada antes de tomar sua decisão.',
  },
]

export default function WhyChoose() {
  return (
    <section id="beneficios" className="bg-slate-50/70 py-20 sm:py-24 lg:py-28">
      <div className="container-page">
        <FadeIn className="mx-auto max-w-2xl text-center">
          <span className="eyebrow">Por que escolher</span>
          <h2 className="section-title mt-4">Feito para você decidir com segurança</h2>
          <p className="mt-4 text-lg text-ink-500">
            Seis motivos que tornam a sua comparação mais justa, completa e fácil de entender.
          </p>
        </FadeIn>

        <Stagger className="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" gap={0.07}>
          {PILLARS.map(({ icon: Icon, title, text }) => (
            <StaggerItem key={title}>
              <article className="group flex h-full items-start gap-4 rounded-2xl border border-slate-100 bg-white p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-brand-100 hover:shadow-lift">
                <span className="mt-0.5 grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-600 text-white shadow-lift transition-transform duration-300 group-hover:scale-105">
                  <Icon className="h-5.5 w-5.5" />
                </span>
                <div>
                  <h3 className="text-[17px] font-bold text-ink-900">{title}</h3>
                  <p className="mt-1.5 text-[15px] leading-relaxed text-ink-500">{text}</p>
                </div>
              </article>
            </StaggerItem>
          ))}
        </Stagger>
      </div>
    </section>
  )
}
