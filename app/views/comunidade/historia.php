<article class="reportagem">
    <header class="reportagem-capa"><img src="<?= asset('imagens/cenas/'.$artigo['codigo'].'.webp') ?>" alt="Cena de <?= e($artigo['jogo']) ?>">
        <div class="wrap"><a href="<?= url('comunidade') ?>">← Comunidade</a>
        <p class="kicker"><?= e($artigo['jogo']) ?> / <?= e($artigo['tema']) ?></p>
        <h1><?= e($artigo['titulo']) ?></h1><p><?= e($artigo['linha']) ?></p></div></header>
    <div class="corpo-texto"><small>Redação RedGamez · 30 de novembro de 2026</small>
    <?php foreach ($artigo['texto'] as $paragrafo): ?><p><?= e($paragrafo) ?></p><?php endforeach; ?>
    <a class="fonte" rel="noopener" target="_blank" href="<?= e($artigo['url']) ?>">Fonte · <?= e($artigo['fonte']) ?></a>
    <aside id="enquete"><p class="kicker">Enquete da comunidade</p><h2><?= e($artigo['pergunta']) ?></h2>
        <form method="post" action="<?= url('historia/'.$id.'/votar') ?>"><?= Csrf::campo() ?>
        <?php foreach ($artigo['opcoes'] as $i=>$opcao): ?>
            <button class="voto" name="escolha" value="<?= $i ?>" <?= !Auth::cliente()?'disabled':'' ?>
                aria-pressed="<?= !empty($votos[$i]['meu'])?'true':'false' ?>"><span><?= e($opcao) ?><?= !empty($votos[$i]['meu'])?' · seu voto':'' ?></span><b><?= (int)($votos[$i]['votos'] ?? 0) ?></b></button>
        <?php endforeach; ?></form>
        <?php if (!Auth::cliente()): ?><a class="fonte" href="<?= url('login') ?>">Entrar para votar</a><?php endif; ?>
    </aside>
    <?php if ($jogo): ?><p><a class="botao" href="<?= url('jogo/'.$jogo['id']) ?>#conversa">Conversar sobre <?= e($artigo['jogo']) ?></a></p><?php endif; ?>
    <nav><p class="kicker">Continue lendo</p><?php foreach ($historias as $outro=>$h): if ($outro!==$id): ?><p><a href="<?= url('historia/'.$outro) ?>"><?= e($h['titulo']) ?> ↗</a></p><?php endif; endforeach; ?></nav></div>
</article>
