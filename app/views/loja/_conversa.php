<?php
$clienteAtual = Auth::cliente()['id'] ?? null;
$minhaOpiniao = '';
?>
<section id="conversa">
    <?php if ($fundo=cenaGame($game)): ?><img class="mural-fundo" src="<?= e($fundo) ?>" alt=""><?php endif; ?>
    <header class="mural-cab">
        <div><p class="kicker">Comunidade</p><h2>Opiniões de quem joga</h2></div>
        <span class="mural-total"><?= count($comentarios) ?> <?= count($comentarios) === 1 ? 'opinião' : 'opiniões' ?></span>
    </header>
    <div class="conversa-grade">
        <?php foreach ($comentarios as $comentario):
            if ($clienteAtual && $comentario['cliente_id'] == $clienteAtual) {
                $minhaOpiniao = $comentario['texto'];
            }
        ?>
        <article class="comentario-comunidade">
            <header>
                <?php if ($comentario['foto']): ?><img class="avatar-foto" src="<?= e($comentario['foto']) ?>" alt=""><?php else: ?><span class="avatar-letra" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($comentario['autor'], 0, 1))) ?></span><?php endif; ?>
                <div><strong><?php if ($comentario['cliente_id']): ?><a href="<?= url('jogador/'.$comentario['cliente_id']) ?>"><?= e($comentario['autor']) ?></a><?php else: ?><?= e($comentario['autor']) ?><?php endif; ?></strong>
                    <small><?= $comentario['amostra'] ? 'Perfil fictício · Demonstração' : 'Membro da comunidade' ?></small>
                </div>
            </header>
            <p><?= nl2br(e($comentario['texto'])) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$comentarios): ?><p>Seja a primeira pessoa a comentar sobre este jogo.</p><?php endif; ?>
    <?php if ($clienteAtual): ?>
    <details class="escrever"><summary><?= $minhaOpiniao !== '' ? 'Editar minha opinião' : 'Escrever minha opinião' ?></summary>
        <form action="<?= url('comentar/'.$game['id']) ?>" method="post">
            <?= Csrf::campo() ?>
            <label for="texto-opiniao">O que você achou de <?= e($game['titulo']) ?>?</label>
            <textarea id="texto-opiniao" name="texto" required maxlength="700" rows="3"><?= e($minhaOpiniao) ?></textarea>
            <div class="acoes"><button class="botao">Publicar opinião</button><small>Até 700 caracteres</small></div>
        </form>
    </details>
    <?php else: ?><a class="secundario" href="<?= url('login') ?>">Entrar para comentar</a><?php endif; ?>
</section>
