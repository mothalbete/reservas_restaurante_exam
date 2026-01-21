<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4">Detalle de la Reserva</h3>

            <p><strong>Fecha:</strong> <?= h($reservation->date) ?></p>
            <p><strong>Mesa:</strong> <?= h($reservation->table->name) ?></p>
            <p><strong>Plazas:</strong> <?= h($reservation->table->seats) ?></p>
            <p><strong>Horario:</strong> <?= h($reservation->time_slot->label) ?></p>

            <div class="mt-4">
                <?= $this->Html->link('Volver', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
                <?= $this->Html->link('Editar', ['action' => 'edit', $reservation->id], ['class' => 'btn btn-warning']) ?>
                <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $reservation->id], [
                    'confirm' => '¿Seguro que deseas eliminar esta reserva?',
                    'class' => 'btn btn-danger'
                ]) ?>
            </div>

        </div>
    </div>

</div>
