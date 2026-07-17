// Ano atual no rodapé
document.getElementById('ano').textContent = new Date().getFullYear();

// Menu mobile
const menuToggle = document.getElementById('menuToggle');
const menu = document.getElementById('menu');
menuToggle.addEventListener('click', () => menu.classList.toggle('open'));
menu.addEventListener('click', (e) => {
  if (e.target.tagName === 'A') menu.classList.remove('open');
});

// Calculadora de IMC
const imcForm = document.getElementById('imcForm');
imcForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const peso = parseFloat(document.getElementById('peso').value);
  const alturaCm = parseFloat(document.getElementById('altura').value);
  if (!peso || !alturaCm) return;

  const altura = alturaCm / 100;
  const imc = peso / (altura * altura);
  const valor = imc.toFixed(1);

  let cat, cor;
  if (imc < 18.5) { cat = 'Abaixo do peso'; cor = '#2563eb'; }
  else if (imc < 25) { cat = 'Peso adequado'; cor = '#16a34a'; }
  else if (imc < 30) { cat = 'Sobrepeso'; cor = '#d97706'; }
  else if (imc < 35) { cat = 'Obesidade grau I'; cor = '#ea580c'; }
  else if (imc < 40) { cat = 'Obesidade grau II'; cor = '#dc2626'; }
  else { cat = 'Obesidade grau III'; cor = '#b91c1c'; }

  const result = document.getElementById('imcResult');
  document.getElementById('imcNumber').textContent = valor;
  const catEl = document.getElementById('imcCat');
  catEl.textContent = cat;
  catEl.style.color = cor;
  result.hidden = false;
});

// Formulário de contato (simulado)
const contatoForm = document.getElementById('contatoForm');
contatoForm.addEventListener('submit', (e) => {
  e.preventDefault();
  document.getElementById('formMsg').hidden = false;
  contatoForm.reset();
});
