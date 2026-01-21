<div class="container d-flex flex-column justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="text-center">

        <h1 class="mb-4">Bienvenido a la App de Reservas</h1>
        <p class="lead mb-5">
            Gestiona tus reservas de forma rápida y sencilla.  
            Accede a tu cuenta o crea una nueva para comenzar.
        </p>

        <div class="d-flex justify-content-center gap-3">

            <?= $this->Html->link(
                'Iniciar sesión',
                ['controller' => 'Users', 'action' => 'login'],
                ['class' => 'btn btn-primary btn-lg px-4']
            ) ?>

            <?= $this->Html->link(
                'Registrarse',
                ['controller' => 'Users', 'action' => 'add'],
                ['class' => 'btn btn-success btn-lg px-4']
            ) ?>

        </div>

    </div>
</div>
