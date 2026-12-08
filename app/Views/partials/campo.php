<?php
/**
 * Campo de formulário com rótulo e mensagem de erro de validação.
 *
 * @var string      $nome         name/id do campo
 * @var string      $rotulo
 * @var string      $tipo         text, email, password...
 * @var string|null $valor        valor inicial (nunca usado em senhas)
 * @var string|null $ajuda        texto de apoio abaixo do campo
 * @var string|null $autocomplete
 * @var bool        $obrigatorio
 */
$erros       = session()->getFlashdata('errors') ?? [];
$erro        = $erros[$nome] ?? null;
$tipo        = $tipo ?? 'text';
$obrigatorio = $obrigatorio ?? true;
$idAjuda     = $nome . '-ajuda';
$idErro      = $nome . '-erro';
$descritoPor = trim((isset($ajuda) ? $idAjuda : '') . ' ' . ($erro ? $idErro : ''));
?>
<div class="mb-3">
    <label for="<?= esc($nome, 'attr') ?>" class="form-label"><?= esc($rotulo) ?></label>
    <input
        type="<?= esc($tipo, 'attr') ?>"
        class="form-control<?= $erro ? ' is-invalid' : '' ?>"
        id="<?= esc($nome, 'attr') ?>"
        name="<?= esc($nome, 'attr') ?>"
        <?php if ($tipo !== 'password'): ?>value="<?= esc($valor ?? '') ?>"<?php endif; ?>
        <?php if (! empty($autocomplete)): ?>autocomplete="<?= esc($autocomplete, 'attr') ?>"<?php endif; ?>
        <?php if ($descritoPor !== ''): ?>aria-describedby="<?= esc($descritoPor, 'attr') ?>"<?php endif; ?>
        <?= $obrigatorio ? 'required' : '' ?>
    >
    <?php if ($erro): ?>
        <div id="<?= esc($idErro, 'attr') ?>" class="invalid-feedback"><?= esc($erro) ?></div>
    <?php endif; ?>
    <?php if (isset($ajuda)): ?>
        <div id="<?= esc($idAjuda, 'attr') ?>" class="form-text"><?= esc($ajuda) ?></div>
    <?php endif; ?>
</div>
