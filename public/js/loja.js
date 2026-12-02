const faixa = document.querySelector('[data-faixa]');
if (faixa) {
  const slides = [...faixa.querySelectorAll('.slide')];
  let indice = 0;
  function mover(delta) {
    slides[indice].hidden = true;
    indice = (indice + delta + slides.length) % slides.length;
    slides[indice].hidden = false;
  }
  faixa.querySelector('[data-anterior]').onclick = () => mover(-1);
  faixa.querySelector('[data-proxima]').onclick = () => mover(1);
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    setInterval(() => {
      if (!document.hidden && !faixa.matches(':hover, :focus-within')) mover(1);
    }, 8500);
  }
}

const disco = document.querySelector('.disco');
if (disco) {
  const resultado = Number(disco.parentElement.dataset.resultado);
  const indice = [5, 10, 15, 20].indexOf(resultado);
  if (indice >= 0) disco.style.transform = 'rotate(' + -(indice * 90 + 45) + 'deg)';
  const giro = document.querySelector('[data-giro]');
  if (giro)
    giro.onsubmit = (event) => {
      event.preventDefault();
      giro.querySelector('button').disabled = true;
      disco.classList.add('girando');
      setTimeout(() => giro.submit(), matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 700);
    };
}

const cinema = document.querySelector('.cinema');
if (cinema) {
  const quadros = [...cinema.querySelectorAll('.quadro')];
  const botoes = [...cinema.querySelectorAll('[data-quadro]')];
  const automatico = document.querySelector('#automatico');
  automatico.checked = !matchMedia('(prefers-reduced-motion: reduce)').matches;
  let atual = 0;
  let inicio;
  let relogio;
  function agendar() {
    clearTimeout(relogio);
    if (automatico.checked && !document.hidden && !cinema.matches(':focus-within')) {
      relogio = setTimeout(() => mostrar(atual+1), 5000);
    }
  }
  function mostrar(indice) {
    atual = (indice+quadros.length)%quadros.length;
    quadros.forEach((quadro,i) => {
      quadro.inert = i !== atual;
      quadro.setAttribute('aria-hidden',String(quadro.inert));
      quadro.classList.toggle('aceso',i === atual);
      botoes[i].setAttribute('aria-pressed',String(i === atual));
    });
    agendar();
  }
  botoes.forEach((b,i) => b.onclick = () => mostrar(i));
  cinema.addEventListener('keydown', e => {
    if (['ArrowLeft','ArrowRight'].includes(e.key)) {
      e.preventDefault();
      mostrar(atual+(e.key==='ArrowLeft'?-1:1));
      botoes[atual].focus();
    }
  });
  cinema.addEventListener('touchstart', e => { inicio=e.changedTouches[0]; }, {passive:true});
  cinema.addEventListener('touchend', e => {
    if (!inicio) return;
    const dx=e.changedTouches[0].clientX-inicio.clientX;
    if (Math.abs(dx)>45 && Math.abs(dx)>Math.abs(e.changedTouches[0].clientY-inicio.clientY)) mostrar(atual+(dx<0?1:-1));
    inicio=null;
  }, {passive:true});
  automatico.onchange=agendar;
  cinema.onfocusin=() => clearTimeout(relogio);
  cinema.onfocusout=() => setTimeout(agendar,0);
  document.addEventListener('visibilitychange',agendar);
  agendar();
}

const campoFoto = document.querySelector('.perfil-form input[type=file]');
if (campoFoto) {
  const status = document.querySelector('#previa-foto');
  const enviar = campoFoto.form.querySelector('button[type=submit],button.botao');
  campoFoto.addEventListener('change', async () => {
    const foto = campoFoto.files[0];
    campoFoto.setCustomValidity('');
    if (!foto) return;
    if (foto.size <= 384 * 1024) {
      status.textContent = foto.name;
      return;
    }
    enviar.disabled = true;
    campoFoto.disabled = true;
    status.textContent = 'Preparando a foto…';
    try {
      const imagem = await createImageBitmap(foto);
      const lado = Math.min(imagem.width, imagem.height);
      const canvas = document.createElement('canvas');
      canvas.width = canvas.height = Math.min(lado,480);
      canvas.getContext('2d').drawImage(imagem,(imagem.width-lado)/2,(imagem.height-lado)/2,lado,lado,0,0,canvas.width,canvas.height);
      imagem.close();
      const blob = await new Promise(resolve => canvas.toBlob(resolve,'image/jpeg',0.83));
      if (!blob || blob.size>384*1024) throw new Error();
      const arquivo = new DataTransfer();
      arquivo.items.add(new File([blob],'avatar.jpg',{type:'image/jpeg'}));
      campoFoto.files = arquivo.files;
      status.textContent = 'Foto pronta para salvar';
    } catch {
      campoFoto.setCustomValidity('Escolha uma imagem JPG, PNG ou WebP de até 384 KB.');
      status.textContent = campoFoto.validationMessage || 'Escolha uma foto menor.';
    } finally {
      campoFoto.disabled = false;
      enviar.disabled = false;
    }
  });
}
