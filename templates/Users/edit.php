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
        'label' => 'Nueva contraseña (opcional)',
        'class' => 'form-control',
        'required' => false,
        'value' => ''
    ]) ?>
</div>

<div class="d-grid">
    <?= $this->Form->button('Guardar cambios', ['class' => 'btn btn-primary']) ?>
</div>

<?= $this->Form->end() ?>
