<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $this->fetch('title') ?> | Reservas Restaurante
    </title>

    <!-- Bootstrap CSS -->
    <?= $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css') ?>

    <!-- Estilos propios opcionales -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .flash-message {
            margin-top: 1rem;
        }
    </style>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <?= $this->Html->link('Restaurante', '/', ['class' => 'navbar-brand']) ?>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <?php if ($this->Identity->isLoggedIn()): ?>

                        <li class="nav-item">
                            <?= $this->Html->link('Mis Reservas', ['controller' => 'Reservations', 'action' => 'index'], ['class' => 'nav-link']) ?>
                        </li>

                        <li class="nav-item">
                            <?= $this->Html->link('Nueva Reserva', ['controller' => 'Reservations', 'action' => 'add'], ['class' => 'nav-link']) ?>
                        </li>

                        <li class="nav-item">
                            <?= $this->Html->link('Mesas', ['controller' => 'Tables', 'action' => 'index'], ['class' => 'nav-link']) ?>
                        </li>

                        <li class="nav-item">
                            <?= $this->Html->link('Horarios', ['controller' => 'TimeSlots', 'action' => 'index'], ['class' => 'nav-link']) ?>
                        </li>

                    <?php endif; ?>

                </ul>

                <ul class="navbar-nav">

                    <?php if ($this->Identity->isLoggedIn()): ?>

                        <li class="nav-item">
                            <span class="navbar-text me-3">
                                Hola, <?= h($this->Identity->get('name')) ?>
                            </span>
                        </li>

                        <li class="nav-item">
                            <?= $this->Html->link('Cerrar sesión', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'btn btn-outline-light btn-sm']) ?>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <?= $this->Html->link('Iniciar sesión', ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-outline-light btn-sm me-2']) ?>
                        </li>

                        <li class="nav-item">
                            <?= $this->Html->link('Registrarse', ['controller' => 'Users', 'action' => 'add'], ['class' => 'btn btn-success btn-sm']) ?>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="container mt-4">

        <!-- Flash messages -->
        <div class="flash-message">
            <?= $this->Flash->render() ?>
        </div>

        <!-- Vista específica -->
        <?= $this->fetch('content') ?>

    </div>

    <!-- Bootstrap JS -->
    <?= $this->Html->script('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js') ?>

    <?= $this->fetch('script') ?>
</body>
</html>
