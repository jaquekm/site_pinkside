<?php $idLogado = (int) session()->get('usuario_id'); ?>
<?= $this->extend('layouts/base') ?>
<?php $this->setVar('titulo', 'Usuários') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-0">Usuários</h1>
        <p class="text-body-secondary mb-0">
            <?= count($usuarios) === 1 ? '1 pessoa cadastrada' : count($usuarios) . ' pessoas cadastradas' ?>
        </p>
    </div>
    <a href="<?= base_url('registrar') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus" aria-hidden="true"></i> Novo usuário
    </a>
</div>

<?= view('partials/mensagens') ?>

<div class="card">
    <?php if ($usuarios === []): ?>
        <div class="card-body text-center py-5 estado-vazio">
            <i class="bi bi-people" aria-hidden="true"></i>
            <p class="mt-3 mb-0">Nenhum usuário cadastrado ainda.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-4">Nome</th>
                        <th scope="col" class="d-none d-sm-table-cell">E-mail</th>
                        <th scope="col" class="d-none d-md-table-cell">Cadastrado em</th>
                        <th scope="col" class="text-end pe-4"><span class="d-none d-sm-inline">Ações</span><span class="visually-hidden d-sm-none">Ações</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $item): ?>
                        <tr>
                            <td class="ps-4">
                                <?= esc($item->nome) ?>
                                <?php if ((int) $item->id === $idLogado): ?>
                                    <span class="badge rounded-pill selo-voce ms-1">você</span>
                                <?php endif; ?>
                                <div class="small text-body-secondary text-break d-sm-none"><?= esc($item->email) ?></div>
                            </td>
                            <td class="d-none d-sm-table-cell"><?= esc($item->email) ?></td>
                            <td class="d-none d-md-table-cell text-body-secondary">
                                <?= $item->created_at ? esc($item->created_at->format('d/m/Y')) : '—' ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= base_url('editar_usuario/' . (int) $item->id) ?>" class="btn btn-sm btn-outline-secondary" aria-label="Editar <?= esc($item->nome, 'attr') ?>" title="Editar">
                                        <i class="bi bi-pencil" aria-hidden="true"></i><span class="d-none d-md-inline ms-1">Editar</span>
                                    </a>
                                    <?= form_open('usuario/deletar/' . (int) $item->id, [
                                        'data-confirmar' => (int) $item->id === $idLogado
                                            ? 'Excluir a sua própria conta? Você será desconectado.'
                                            : 'Excluir ' . $item->nome . '? Essa ação não pode ser desfeita.',
                                    ]) ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Excluir <?= esc($item->nome, 'attr') ?>" title="Excluir">
                                            <i class="bi bi-trash" aria-hidden="true"></i><span class="d-none d-md-inline ms-1">Excluir</span>
                                        </button>
                                    <?= form_close() ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
