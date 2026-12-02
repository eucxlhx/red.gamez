const movimento = matchMedia('(hover:hover) and (prefers-reduced-motion:no-preference)');
for (const carta of document.querySelectorAll('.card-jogo')) {
  carta.addEventListener('pointermove', event => {
    if (!movimento.matches) return;
    const area = carta.getBoundingClientRect();
    const x = (event.clientX-area.left)/area.width;
    const y = (event.clientY-area.top)/area.height;
    carta.style.setProperty('--x', x*100+'%');
    carta.style.setProperty('--y', y*100+'%');
    carta.style.setProperty('--rx', (0.5-y)*9+'deg');
    carta.style.setProperty('--ry', (x-0.5)*11+'deg');
  });
  carta.addEventListener('pointerleave', () => {
    for (const chave of ['--x','--y','--rx','--ry']) carta.style.removeProperty(chave);
  });
}
