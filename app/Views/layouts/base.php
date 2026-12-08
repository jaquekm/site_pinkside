<?php $logado = (bool) session()->get('usuario_id'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo ?? 'PinkSide') ?> · PinkSide</title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-sm bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= base_url($logado ? 'usuarios' : 'login') ?>">
            <span class="marca">Pink</span>Side
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <?php if ($logado): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link<?= url_is('usuarios') ? ' active' : '' ?>" <?= url_is('usuarios') ? 'aria-current="page"' : '' ?> href="<?= base_url('usuarios') ?>">Usuários</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= url_is('registrar') ? ' active' : '' ?>" <?= url_is('registrar') ? 'aria-current="page"' : '' ?> href="<?= base_url('registrar') ?>">Novo usuário</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="navbar-text">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        <?= esc(session()->get('usuario_nome')) ?>
                    </span>
                    <?= form_open('logout') ?>
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Sair</button>
                    <?= form_close() ?>
                </div>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link<?= url_is('login') ? ' active' : '' ?>" href="<?= base_url('login') ?>">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= url_is('registrar') || url_is('/') ? ' active' : '' ?>" href="<?= base_url('registrar') ?>">Criar conta</a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-5">
    <div class="container">
        <?= $this->renderSection('conteudo') ?>
    </div>
</main>

<footer class="py-4 text-center text-body-secondary small">
    PinkSide · Projeto de Desenvolvimento Web e Mobile
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<script>
    // Pede confirmação antes de enviar formulários marcados com data-confirmar (ex.: excluir).
    document.addEventListener('submit', function (evento) {
        var mensagem = evento.target.dataset.confirmar;
        if (mensagem && ! window.confirm(mensagem)) {
            evento.preventDefault();
        }
    });
</script>
</body>
</html>
