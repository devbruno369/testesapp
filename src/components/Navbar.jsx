import { useEffect, useState } from 'react'
import { AnimatePresence, motion } from 'framer-motion'
import { IconMenu, IconClose } from './icons'

const LINKS = [
  { label: 'Simulador', href: '#simulador' },
  { label: 'Como Funciona', href: '#como-funciona' },
  { label: 'Comparação', href: '#comparacao' },
  { label: 'Benefícios', href: '#beneficios' },
  { label: 'FAQ', href: '#faq' },
  { label: 'Contato', href: '#contato' },
]

function Logo() {
  return (
    <a href="#topo" className="flex items-center gap-2.5 font-extrabold tracking-tight" aria-label="Início">
      <span className="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white shadow-lift">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
          <rect x="3" y="12" width="4" height="8" rx="1.4" fill="#93c5fd" />
          <rect x="10" y="6" width="4" height="14" rx="1.4" fill="#ffffff" />
          <rect x="17" y="9" width="4" height="11" rx="1.4" fill="#60a5fa" />
        </svg>
      </span>
      <span className="text-[15px] leading-tight text-ink-900 sm:text-base">
        Simulador <span className="text-brand-700">Consórcio</span>
        <span className="text-ink-400"> x </span>
        Financiamento
      </span>
    </a>
  )
}

export default function Navbar() {
  const [scrolled, setScrolled] = useState(false)
  const [open, setOpen] = useState(false)

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 12)
    onScroll()
    window.addEventListener('scroll', onScroll, { passive: true })
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  useEffect(() => {
    document.body.style.overflow = open ? 'hidden' : ''
    return () => {
      document.body.style.overflow = ''
    }
  }, [open])

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        scrolled ? 'border-b border-slate-100 bg-white/85 backdrop-blur-md shadow-soft' : 'bg-white/0'
      }`}
    >
      <nav className="container-page flex h-[68px] items-center justify-between gap-4">
        <Logo />

        <ul className="hidden items-center gap-1 lg:flex">
          {LINKS.map((l) => (
            <li key={l.href}>
              <a
                href={l.href}
                className="rounded-lg px-3 py-2 text-sm font-medium text-ink-500 transition-colors hover:text-brand-700"
              >
                {l.label}
              </a>
            </li>
          ))}
        </ul>

        <div className="hidden lg:block">
          <a href="#simulador" className="btn-primary !py-2.5 !px-5 text-sm">
            Fazer Simulação Gratuita
          </a>
        </div>

        <button
          type="button"
          onClick={() => setOpen((v) => !v)}
          className="grid h-11 w-11 place-items-center rounded-xl border border-slate-200 text-ink-700 transition-colors hover:bg-brand-50 lg:hidden"
          aria-label={open ? 'Fechar menu' : 'Abrir menu'}
          aria-expanded={open}
        >
          {open ? <IconClose /> : <IconMenu />}
        </button>
      </nav>

      <AnimatePresence>
        {open && (
          <motion.div
            initial={{ opacity: 0, height: 0 }}
            animate={{ opacity: 1, height: 'auto' }}
            exit={{ opacity: 0, height: 0 }}
            transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
            className="overflow-hidden border-t border-slate-100 bg-white lg:hidden"
          >
            <ul className="container-page flex flex-col gap-1 py-4">
              {LINKS.map((l) => (
                <li key={l.href}>
                  <a
                    href={l.href}
                    onClick={() => setOpen(false)}
                    className="block rounded-xl px-3 py-3 text-[15px] font-medium text-ink-700 transition-colors hover:bg-brand-50 hover:text-brand-700"
                  >
                    {l.label}
                  </a>
                </li>
              ))}
              <li className="pt-2">
                <a href="#simulador" onClick={() => setOpen(false)} className="btn-primary w-full">
                  Fazer Simulação Gratuita
                </a>
              </li>
            </ul>
          </motion.div>
        )}
      </AnimatePresence>
    </header>
  )
}
