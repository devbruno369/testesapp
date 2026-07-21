# Simulador Consórcio x Financiamento — Landing Page

Landing page corporativa, responsiva e de alta performance para comparação entre
**consórcio** e **financiamento**, construída com foco em confiança, hierarquia
visual e experiência mobile-first.

## ✨ Destaques

- **Design corporativo** com paleta azul, muito espaço em branco e hierarquia clara.
- **Componentes reais** em React + Tailwind, no estilo de bibliotecas como
  Aceternity UI / 21st.dev (navbar fixa, cards, accordion, slider).
- **Animações elegantes**: entrada suave no hero, fade-in no scroll, hover
  refinado e movimentos de fundo (gradiente/parallax leve) no Hero e no CTA final.
- **Imagens vetoriais nítidas** (SVG inline) para cada seção — dashboard do
  simulador, mockup de app e avatares — sem requisições externas, garantindo
  carregamento instantâneo.
- **Mobile-first** validado em iPhone 12/13 (390×844), Galaxy S21 / Redmi Note 11
  (360×800) e Pixel 6 (412×915). Hero, CTAs e conteúdo sempre visíveis e clicáveis.
- **Acessibilidade**: navegação por teclado, `aria` no accordion/menu, skip link e
  respeito a `prefers-reduced-motion`.

## 🧱 Seções

Navbar fixa · Hero · Faixa de credibilidade · Recursos (card principal + grid) ·
Por que escolher (6 pilares) · Depoimentos (slider no mobile) · FAQ (accordion) ·
CTA final · Footer.

## 🛠️ Stack

- [React 18](https://react.dev/) + [Vite](https://vitejs.dev/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Framer Motion](https://www.framer.com/motion/)

## 🚀 Como usar

```bash
npm install      # instala as dependências
npm run dev      # ambiente de desenvolvimento (http://localhost:5173)
npm run build    # build de produção em /dist
npm run preview  # pré-visualiza o build de produção
```

## 📁 Estrutura

```
src/
  App.jsx                 # composição da página
  index.css               # base Tailwind + utilitários
  components/
    Navbar.jsx            # navegação fixa + menu mobile
    Hero.jsx              # hook + CTAs + fundo animado
    Credibility.jsx       # faixa de selos de confiança
    Features.jsx          # card principal + grid de recursos
    WhyChoose.jsx         # 6 pilares
    Testimonials.jsx      # depoimentos (grid/slider)
    FAQ.jsx               # accordion de perguntas
    FinalCTA.jsx          # chamada final + mockup
    Footer.jsx            # rodapé
    illustrations.jsx     # SVGs (dashboard, phone, avatares, selo)
    icons.jsx             # ícones de linha
    motion.jsx            # helpers de animação (fade-in / stagger)
```

---

Simulador Consórcio x Financiamento © 2025 · @rsouzaconsorcios
