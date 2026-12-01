<section class="wrap secao passaporte">
    <div class="perfil-capa"><p class="kicker">Comunidade RedGamez</p>
        <div class="identidade"><?php if ($perfil['foto']): ?><img src="<?= e($perfil['foto']) ?>" alt="Foto de perfil"><?php else: ?><b><?= e(mb_substr($perfil['apelido'],0,1)) ?></b><?php endif; ?>
        <div><h1><?= e($perfil['apelido']) ?></h1><p><?= e($perfil['plataforma'] ?: 'Jogador da comunidade') ?></p></div></div>
        <p><?= nl2br(e($perfil['bio'] ?? '')) ?></p>
    </div>
    <?php if ($dono): ?><form class="painel perfil-form" method="post" enctype="multipart/form-data" action="<?= url('perfil') ?>">
        <?= Csrf::campo() ?><h2>Editar meu perfil</h2>
        <label>Apelido público<input name="apelido" maxlength="48" required value="<?= e($perfil['apelido']) ?>"></label>
        <label>Onde você joga<select name="plataforma"><?php foreach (PerfilController::PLATAFORMAS as $opcao): ?>
        <option value="<?= e($opcao) ?>" <?= $opcao===$perfil['plataforma']?'selected':'' ?>><?= e($opcao ?: 'Prefiro não informar') ?></option><?php endforeach; ?></select></label>
        <label>Sobre você<textarea name="bio" maxlength="320" rows="3"><?= e($perfil['bio']) ?></textarea></label>
        <label>Foto pública · JPG, PNG ou WebP<input type="file" name="foto" accept="image/jpeg,image/png,image/webp"></label>
        <small id="previa-foto" aria-live="polite">Fotos grandes são ajustadas para o perfil antes do envio.</small>
        <?php if ($perfil['foto']): ?><label><input type="checkbox" name="remover" value="1"> Remover foto atual</label><?php endif; ?>
        <button class="botao">Salvar perfil</button>
    </form><?php endif; ?>
</section>
