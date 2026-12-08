<?= $this->extend('layouts/base') ?>
<?php $this->setVar('titulo', 'Editar usuário') ?>

<?= $this->section('conteudo') ?>
<div class="card cartao-formulario">
    <div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-1">Editar usuário</h1>
        <p class="text-body-secondary mb-4">Altere os dados de <?= esc($usuario->nome) ?>.</p>

        <?= view('partials/mensagens') ?>

        <?= form_open('editar_usuario/' . (int) $usuario->id) ?>
            <?= view('partials/campo', ['nome' => 'nome', 'rotulo' => 'Nome', 'valor' => old('nome', $usuario->nome, false), 'autocomplete' => 'name'], ['saveData' => false]) ?>
            <?= view('partials/campo', ['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'valor' => old('email', $usuario->email, false), 'autocomplete' => 'email'], ['saveData' => false]) ?>
            <?= view('partials/campo', ['nome' => 'senha', 'rotulo' => 'Nova senha', 'tipo' => 'password', 'autocomplete' => 'new-password', 'obrigatorio' => false, 'ajuda' => 'Deixe em branco para manter a senha atual.'], ['saveData' => false]) ?>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Salvar alterações</button>
                <a href="<?= base_url('usuarios') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
