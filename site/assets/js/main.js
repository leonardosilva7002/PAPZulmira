// Menu em ecrãs pequenos
const botao = document.querySelector('.menu-botao');
const menu = document.getElementById('menu');
if (botao && menu) {
  botao.addEventListener('click', () => {
    const aberto = menu.classList.toggle('aberto');
    botao.setAttribute('aria-expanded', aberto ? 'true' : 'false');
  });
}

// Mapa: só é carregado da Google quando o visitante o pede
const botaoMapa = document.querySelector('[data-mapa]');
if (botaoMapa) {
  botaoMapa.addEventListener('click', () => {
    const mapa = document.createElement('iframe');
    mapa.src = botaoMapa.dataset.mapa;
    mapa.title = 'Mapa da localização do ginásio';
    mapa.className = 'mapa';
    botaoMapa.replaceWith(mapa);
  });
}
