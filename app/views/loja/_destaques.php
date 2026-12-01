<?php
$destaques = [
    ['cidade-neon.webp','Descoberta de jogos','Encontre seu','próximo jogo','Quatro escolhas para descobrir o que jogar hoje.','Fazer o quiz','quiz'],
    ['cenas/blue.webp','Blue Prince / Mistério','Uma casa,','muitas saídas','Conheça a mansão que muda a cada amanhecer.','Entrar na mansão','historia/1'],
    ['cenas/outer.webp','Outer Wilds / Exploração','O universo','tem pressa','Em um sistema solar que se transforma, até a hora de pousar é uma pista.','Ler a história','historia/2'],
    ['cenas/hades.webp','Hades / Ação','De volta','ao submundo','Toda tentativa de fuga tem uma história para contar.','Visitar a Casa de Hades','historia/3']
];
?>
<section class="cinema" aria-label="Destaques da RedGamez" tabindex="0">
    <?php foreach ($destaques as $i=>[$foto,$tema,$titulo,$enfase,$descricao,$botao,$rota]): ?>
    <article class="quadro <?= $i===0?'aceso':'' ?>" <?= $i?'inert aria-hidden="true"':'' ?>>
        <img class="panorama" src="<?= asset('imagens/'.$foto) ?>" alt="" <?= $i===0?'fetchpriority="high"':'' ?>>
        <div class="wrap quadro-texto"><p class="kicker"><?= e($tema) ?></p>
            <?php $tag=$i===0?'h1':'h2'; ?><<?= $tag ?>><?= e($titulo) ?><br><em><?= e($enfase) ?></em></<?= $tag ?>>
            <p><?= e($descricao) ?></p><div class="acoes"><a class="botao" href="<?= url($rota) ?>"><?= e($botao) ?> ↗</a><a href="#catalogo">Explorar catálogo</a></div>
        </div>
    </article><?php endforeach; ?>
    <div class="wrap seletor"><div aria-label="Escolher destaque"><?php foreach ($destaques as $i=>$d): ?><button type="button" data-quadro="<?= $i ?>" aria-label="<?= e($d[1]) ?>" aria-pressed="<?= $i?'false':'true' ?>"><img src="<?= asset('imagens/'.$d[0]) ?>" alt=""></button><?php endforeach; ?></div>
    <label><input type="checkbox" id="automatico" checked> Automático</label></div>
</section>
