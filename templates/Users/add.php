<?= $this->Form->create($user, ['valueSources' => ['context', 'data']]) ?>

<div class="mb-3">
    <?= $this->Form->control('name', [
        'label' => 'Nombre',
        'class' => 'form-control',
        'required' => true
    ]) ?>
</div>

<div class="mb-3">
    <?= $this->Form->control('email', [
        'label' => 'Correo electrónico',
        'class' => 'form-control',
        'required' => true
    ]) ?>
</div>

<div class="mb-3">
    <?= $this->Form->control('password', [
        'label' => 'Contraseña',
        'class' => 'form-control',
        'required' => true
    ]) ?>
</div>

<div class="d-grid">
    <?= $this->Form->button('Registrarse', ['class' => 'btn btn-success']) ?>
</div>

<?= $this->Form->end() ?>
