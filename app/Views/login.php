<?= $this->extend('layouts/base') ?>
<?php $this->setVar('titulo', 'Entrar') ?>

<?= $this->section('conteudo') ?>
<div class="card cartao-formulario">
    <div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-1">Entrar</h1>
        <p class="text-body-secondary mb-4">Acesse com seu e-mail e senha.</p>

        <?= view('partials/mensagens') ?>

        <?= form_open('login') ?>
            <?= view('partials/campo', ['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'valor' => old('email', null, false), 'autocomplete' => 'username'], ['saveData' => false]) ?>
            <?= view('partials/campo', ['nome' => 'senha', 'rotulo' => 'Senha', 'tipo' => 'password', 'autocomplete' => 'current-password'], ['saveData' => false]) ?>

            <button type="submit" class="btn btn-primary w-100 mt-2">Entrar</button>
        <?= form_close() ?>

        <p class="text-center mt-4 mb-0">
            Ainda não tem conta? <a href="<?= base_url('registrar') ?>">Crie uma agora</a>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>
