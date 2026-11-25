// Menu lateral em ecrãs pequenos
const botao = document.querySelector('.menu-botao');
const lateral = document.getElementById('lateral');
if (botao && lateral) {
  botao.addEventListener('click', () => {
    const aberto = lateral.classList.toggle('aberta');
    botao.setAttribute('aria-expanded', aberto ? 'true' : 'false');
  });
}

// Pedir confirmação antes de ações destrutivas: <form data-confirmar="Texto">
document.querySelectorAll('form[data-confirmar]').forEach((f) => {
  f.addEventListener('submit', (ev) => {
    if (!f.hasAttribute('data-confirmar')) return;
    if (!confirm(f.dataset.confirmar)) ev.preventDefault();
  });
});
