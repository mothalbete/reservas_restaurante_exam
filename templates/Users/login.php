<div class="row justify-content-center mt-5">
    <div class="col-md-4">

        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="text-center mb-4">Iniciar sesión</h3>

                <?= $this->Form->create(null, [
                    'context' => false,
                    'valueSources' => ['data']
                ]) ?>

                <div class="mb-3">
                    <?= $this->Form->control('email', [
                        'label' => 'Correo electrónico',
                        'class' => 'form-control',
                        'required' => true,
                        'name' => 'email'
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('password', [
                        'label' => 'Contraseña',
                        'class' => 'form-control',
                        'required' => true,
                        'name' => 'password'
                    ]) ?>
                </div>

                <div class="d-grid">
                    <?= $this->Form->button('Entrar', ['class' => 'btn btn-primary']) ?>
                </div>

                <?= $this->Form->end() ?>

                <p class="text-center mt-3">
                    ¿No tienes cuenta?
                    <?= $this->Html->link('Regístrate aquí', ['action' => 'add']) ?>
                </p>
            </div>
        </div>

    </div>
</div>
