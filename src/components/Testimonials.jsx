import { FadeIn } from './motion'
import { Avatar } from './illustrations'
import { IconStar } from './icons'

const TESTIMONIALS = [
  {
    theme: 'blue',
    quote:
      'A Rosana explicou cada detalhe com muita clareza. Depois da simulação consegui entender exatamente qual opção fazia sentido para mim.',
    name: 'Carlos Henrique',
    place: 'Salvador • BA',
  },
  {
    theme: 'sky',
    quote:
      'Eu achava que financiamento sempre era a melhor escolha. Depois da análise percebi que, para o meu caso, o consórcio fazia muito mais sentido.',
    name: 'Fernanda Oliveira',
    place: 'Feira de Santana • BA',
  },
  {
    theme: 'indigo',
    quote:
      'Gostei porque ninguém tentou me empurrar um produto. Primeiro analisamos os números e só depois conversamos sobre as possibilidades.',
    name: 'Ricardo Mendes',
    place: 'São Paulo • SP',
  },
]

function Card({ t, index }) {
  return (
    <figure className="flex h-full min-w-[85%] snap-center flex-col rounded-2xl border border-slate-100 bg-white p-7 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift sm:min-w-0">
      <div className="flex items-center gap-1 text-amber-400" aria-label="Avaliação 5 de 5 estrelas">
        {Array.from({ length: 5 }).map((_, i) => (
          <IconStar key={i} className="h-4.5 w-4.5" />
        ))}
      </div>
      <blockquote className="mt-4 flex-1 text-[15px] leading-relaxed text-ink-700">
        “{t.quote}”
      </blockquote>
      <figcaption className="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
        <Avatar theme={t.theme} id={`t${index}`} className="h-11 w-11 rounded-full shadow-soft" />
        <div className="leading-tight">
          <div className="text-[15px] font-bold text-ink-900">{t.name}</div>
          <div className="text-sm text-ink-400">{t.place}</div>
        </div>
      </figcaption>
    </figure>
  )
}

export default function Testimonials() {
  return (
    <section aria-label="Depoimentos" className="py-20 sm:py-24 lg:py-28">
      <div className="container-page">
        <FadeIn className="mx-auto max-w-2xl text-center">
          <span className="eyebrow">Depoimentos</span>
          <h2 className="section-title mt-4">Quem comparou, decidiu com tranquilidade</h2>
          <p className="mt-4 text-lg text-ink-500">
            Histórias de pessoas que trocaram a dúvida por uma decisão baseada em números.
          </p>
        </FadeIn>

        {/* Mobile: snap slider · Desktop: grid */}
        <FadeIn delay={0.05}>
          <div className="no-scrollbar mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 sm:grid sm:grid-cols-3 sm:overflow-visible sm:pb-0">
            {TESTIMONIALS.map((t, i) => (
              <Card key={t.name} t={t} index={i} />
            ))}
          </div>
          <p className="mt-4 text-center text-xs text-ink-400 sm:hidden">Arraste para o lado para ver mais →</p>
        </FadeIn>
      </div>
    </section>
  )
}
