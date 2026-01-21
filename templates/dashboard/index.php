<div class="container mt-5">
    <h1 class="mb-4">Panel de Control</h1>

    <p class="lead">
        Hola <?= h($user->email) ?>, bienvenido a tu dashboard.
    </p>

    <hr>

    <p>Aquí podrás gestionar tus reservas y acceder a las funciones principales.</p>

    <div class="mt-4">
        <a href="/users/logout" class="btn btn-outline-danger">Cerrar sesión</a>
    </div>
</div>
