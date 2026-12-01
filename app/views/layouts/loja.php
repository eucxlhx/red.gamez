<?php
$cliente = Auth::cliente();
$rota = $_GET['url'] ?? '';
$aba = (str_starts_with($rota,'quiz') || str_starts_with($rota,'historia/') || str_starts_with($rota,'jogador/') || $rota==='perfil') ? 'comunidade' : (str_starts_with($rota,'jogo/') ? '' : $rota);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | RedGamez</title>
    <link rel="icon" href="<?= asset('marca/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= asset('css/loja.css') ?>">
    <script defer src="<?= asset('js/loja.js') ?>"></script>
    <link rel="stylesheet" href="<?= asset('css/revista.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/arcade.css') ?>">
    <script defer src="<?= asset('js/arcade.js') ?>"></script>
</head>
<body>
    <a class="pular" href="#principal">Pular para o conteúdo</a>
    <header class="cab">
        <div class="cab-dentro">
            <a href="<?= url() ?>" class="marca" aria-label="RedGamez, início"><img
                    src="<?= asset('marca/dragao.svg') ?>" alt="">Red<span>Gamez</span></a>
            <nav aria-label="Principal">
                <?php foreach ([''=>'Loja','ofertas'=>'Ofertas','desejos'=>'Lista de desejos','comunidade'=>'Comunidade'] as $destino=>$nome): ?>
                <a href="<?= url($destino) ?>"
                    <?= $aba === $destino ? 'aria-current="page"' : '' ?>><?= $nome ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="conta">
                
                <a href="<?= url('carrinho') ?>" class="sacola"
                    aria-label="Carrinho, <?= qtdCarrinho() ?> itens"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M4 8h16l-1 12H5L4 8Z M8 9V6a4 4 0 018 0v3" />
                    </svg><b><?= qtdCarrinho() ?></b></a>
                <?php if ($cliente): ?><details>
                    <summary><?= e(explode(' ',$cliente['nome'])[0]) ?></summary>
                    <div class="conta-menu"><a href="<?= url('perfil') ?>">Meu perfil</a><a href="<?= url('admin/login') ?>">Painel da equipe</a><a href="<?= url('meus-pedidos') ?>">Meus pedidos</a><a
                            href="<?= url('sair') ?>">Sair</a></div>
                </details>
                <?php else: ?>
                <a class="login-btn" href="<?= url('login') ?>">Entrar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main id="principal">
        <div class="wrap"><?php mostrarFlash(); ?></div><?= $conteudo ?>
    </main>
    <a class="bau-flutuante" href="<?= url('ofertas') ?>#lucky-box" aria-label="Abrir Lucky Box">
        <svg viewBox="0 0 100 78" aria-hidden="true"><defs>
        <linearGradient id="tampa" x2="0.8" y2="1"><stop stop-color="#ffdfa1"/><stop offset=".4" stop-color="#ff78a5"/><stop offset="1" stop-color="#9558ff"/></linearGradient>
        </defs><g stroke-linejoin="round" stroke-width="2.5">
        <g fill="#affcff" stroke="#594996"><path d="m33 40-27-18 4 14 7 1-2 4 13 6-4 1 8 5z"/><path d="m68 37 24-23-1 16-8 5 3 2-13 10 3 1-8 5z"/></g>
        <path d="m27 36 8-14 25-7 13 7 5 13-29 11z" fill="url(#tampa)" stroke="#ffe4ae"/>
        <path d="m28 38 21 9 28-11-2 21-27 12-19-11z" fill="#753598" stroke="#ffb3a5"/>
        <path d="m49 47 27-11-2 20-26 11z" fill="#40236d"/>
        <path d="m44 42 9 1-1 11-8 1z" fill="#ffcf70" stroke="#59294e"/>
        <path d="m20 12 2-6 2 6 6 2-6 2-2 6-2-6-6-2z" fill="#ffeaa8"/></g></svg>
        <span>Lucky Box</span>
    </a>
    <footer>© 2026 RedGamez | Loja de Jogos
    </footer>
</body>
</html>
