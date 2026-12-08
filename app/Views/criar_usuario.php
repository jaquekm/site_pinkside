<?php $logado = (bool) session()->get('usuario_id'); ?>
<?= $this->extend('layouts/base') ?>
<?php $this->setVar('titulo', $logado ? 'Novo usuário' : 'Criar conta') ?>

<?= $this->section('conteudo') ?>
<div class="card cartao-formulario">
    <div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-1"><?= $logado ? 'Novo usuário' : 'Criar conta' ?></h1>
        <p class="text-body-secondary mb-4">
            <?= $logado ? 'Cadastre uma nova pessoa no sistema.' : 'Preencha os dados abaixo para começar.' ?>
        </p>

        <?= view('partials/mensagens') ?>

        <?= form_open('registrar') ?>
            <?= view('partials/campo', ['nome' => 'nome', 'rotulo' => 'Nome', 'valor' => old('nome', null, false), 'autocomplete' => 'name'], ['saveData' => false]) ?>
            <?= view('partials/campo', ['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'valor' => old('email', null, false), 'autocomplete' => 'email'], ['saveData' => false]) ?>
            <?= view('partials/campo', ['nome' => 'senha', 'rotulo' => 'Senha', 'tipo' => 'password', 'autocomplete' => 'new-password', 'ajuda' => 'Pelo menos 6 caracteres.'], ['saveData' => false]) ?>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><?= $logado ? 'Cadastrar usuário' : 'Criar conta' ?></button>
                <?php if ($logado): ?>
                    <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-secondary">Cancelar</a>
                <?php endif; ?>
            </div>
        <?= form_close() ?>

        <?php if (! $logado): ?>
            <p class="text-center mt-4 mb-0">
                Já tem conta? <a href="<?= base_url('login') ?>">Entrar</a>.
            </p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
