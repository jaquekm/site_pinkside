<?php /* Mensagens de retorno, sempre escapadas. Os erros de cada campo aparecem junto do campo. */ ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success d-flex gap-2" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><?= esc(session()->getFlashdata('success')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger d-flex gap-2" role="alert">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <div><?= esc(session()->getFlashdata('error')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger d-flex gap-2" role="alert">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <div>Confira os campos destacados abaixo.</div>
    </div>
<?php endif; ?>
