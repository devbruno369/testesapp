import { useState } from 'react'
import { AnimatePresence, motion } from 'framer-motion'
import { FadeIn } from './motion'
import { IconPlus } from './icons'

const FAQS = [
  {
    q: 'O simulador é gratuito?',
    a: 'Sim. Você pode realizar quantas simulações desejar sem custo e comparar diferentes cenários antes de tomar sua decisão.',
  },
  {
    q: 'Os cálculos são confiáveis?',
    a: 'O simulador utiliza fórmulas financeiras e parâmetros normalmente usados no mercado brasileiro. Os resultados são estimativas baseadas nos dados informados por você.',
  },
  {
    q: 'O resultado é exatamente igual ao do banco?',
    a: 'Não necessariamente. Bancos e administradoras podem utilizar taxas, seguros, tarifas e condições específicas. O simulador serve para fornecer uma estimativa comparativa.',
  },
  {
    q: 'Como saber se o consórcio é melhor para mim?',
    a: 'Depende da sua necessidade. Se você pode esperar pela contemplação, o consórcio costuma apresentar menor custo. Se precisa do bem imediatamente, o financiamento pode ser mais adequado.',
  },
  {
    q: 'Posso comparar vários cenários?',
    a: 'Sim. Você pode alterar valor do bem, entrada, prazo, juros e demais informações para analisar diferentes possibilidades.',
  },
  {
    q: 'Preciso informar meus dados pessoais?',
    a: 'Não. Você pode utilizar o simulador sem preencher dados pessoais. Caso deseje uma análise personalizada, poderá entrar em contato com nossa equipe.',
  },
  {
    q: 'O simulador substitui uma análise profissional?',
    a: 'Não. Ele é uma ferramenta de apoio para ajudar na tomada de decisão. Antes da contratação, recomendamos analisar as condições específicas da instituição financeira ou administradora escolhida.',
  },
  {
    q: 'Posso falar com uma especialista depois da simulação?',
    a: 'Sim. Após concluir a comparação, você pode enviar sua simulação para a R Souza Consórcios e receber uma orientação personalizada, sem compromisso.',
  },
]

function Item({ faq, open, onToggle, index }) {
  const panelId = `faq-panel-${index}`
  const btnId = `faq-btn-${index}`
  return (
    <div
      className={`overflow-hidden rounded-2xl border bg-white transition-colors duration-300 ${
        open ? 'border-brand-200 shadow-soft' : 'border-slate-100'
      }`}
    >
      <h3>
        <button
          id={btnId}
          type="button"
          onClick={onToggle}
          aria-expanded={open}
          aria-controls={panelId}
          className="flex w-full items-center justify-between gap-4 px-5 py-5 text-left sm:px-6"
        >
          <span className="text-[16px] font-semibold text-ink-900 sm:text-[17px]">{faq.q}</span>
          <span
            className={`grid h-8 w-8 shrink-0 place-items-center rounded-full transition-all duration-300 ${
              open ? 'rotate-45 bg-brand-600 text-white' : 'bg-brand-50 text-brand-700'
            }`}
          >
            <IconPlus className="h-4 w-4" strokeWidth={2.2} />
          </span>
        </button>
      </h3>
      <AnimatePresence initial={false}>
        {open && (
          <motion.div
            id={panelId}
            role="region"
            aria-labelledby={btnId}
            initial={{ height: 0, opacity: 0 }}
            animate={{ height: 'auto', opacity: 1 }}
            exit={{ height: 0, opacity: 0 }}
            transition={{ duration: 0.32, ease: [0.22, 1, 0.36, 1] }}
          >
            <p className="px-5 pb-5 text-[15px] leading-relaxed text-ink-500 sm:px-6">{faq.a}</p>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  )
}

export default function FAQ() {
  const [openIndex, setOpenIndex] = useState(0)

  return (
    <section id="faq" className="bg-slate-50/70 py-20 sm:py-24 lg:py-28">
      <div className="container-page">
        <FadeIn className="mx-auto max-w-2xl text-center">
          <span className="eyebrow">Dúvidas frequentes</span>
          <h2 className="section-title mt-4">Perguntas que ajudam na sua decisão</h2>
          <p className="mt-4 text-lg text-ink-500">
            Tudo o que você precisa saber antes de comparar consórcio e financiamento.
          </p>
        </FadeIn>

        <FadeIn delay={0.05} className="mx-auto mt-12 flex max-w-3xl flex-col gap-3">
          {FAQS.map((faq, i) => (
            <Item
              key={faq.q}
              faq={faq}
              index={i}
              open={openIndex === i}
              onToggle={() => setOpenIndex(openIndex === i ? -1 : i)}
            />
          ))}
        </FadeIn>
      </div>
    </section>
  )
}
