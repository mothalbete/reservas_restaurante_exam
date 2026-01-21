<div class="container mt-5">

    <h2 class="mb-4">Mis Reservas</h2>

    <!-- FORMULARIO DE FILTROS -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">Filtrar reservas</h5>

            <?= $this->Form->create(null, ['type' => 'get']) ?>

            <div class="row g-3">

                <!-- Fecha exacta -->
                <div class="col-md-3">
                    <?= $this->Form->control('date', [
                        'label' => 'Fecha exacta',
                        'type' => 'date',
                        'class' => 'form-control',
                        'value' => $filters['date'] ?? ''
                    ]) ?>
                </div>

                <!-- Rango de fechas -->
                <div class="col-md-3">
                    <?= $this->Form->control('from', [
                        'label' => 'Desde',
                        'type' => 'date',
                        'class' => 'form-control',
                        'value' => $filters['from'] ?? ''
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <?= $this->Form->control('to', [
                        'label' => 'Hasta',
                        'type' => 'date',
                        'class' => 'form-control',
                        'value' => $filters['to'] ?? ''
                    ]) ?>
                </div>

                <!-- Mesa -->
                <div class="col-md-3">
                    <?= $this->Form->control('table_id', [
                        'label' => 'Mesa',
                        'options' => $tables,
                        'empty' => 'Todas',
                        'class' => 'form-select',
                        'value' => $filters['table_id'] ?? ''
                    ]) ?>
                </div>

                <!-- Tramo horario -->
                <div class="col-md-3">
                    <?= $this->Form->control('time_slot_id', [
                        'label' => 'Horario',
                        'options' => $timeSlots,
                        'empty' => 'Todos',
                        'class' => 'form-select',
                        'value' => $filters['time_slot_id'] ?? ''
                    ]) ?>
                </div>

                <!-- Plazas mínimas -->
                <div class="col-md-3">
                    <?= $this->Form->control('seats', [
                        'label' => 'Plazas mínimas',
                        'type' => 'number',
                        'min' => 1,
                        'class' => 'form-control',
                        'value' => $filters['seats'] ?? ''
                    ]) ?>
                </div>

            </div>

            <div class="mt-3 d-flex gap-2">
                <?= $this->Form->button('Filtrar', ['class' => 'btn btn-primary']) ?>
                <?= $this->Html->link('Limpiar filtros', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            </div>

            <?= $this->Form->end() ?>

        </div>
    </div>

    <!-- BOTÓN NUEVA RESERVA -->
    <div class="d-flex justify-content-end mb-3">
        <?= $this->Html->link('Nueva Reserva', ['action' => 'add'], ['class' => 'btn btn-success']) ?>
    </div>

    <!-- TABLA DE RESERVAS -->
    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Fecha</th>
                <th>Mesa</th>
                <th>Plazas</th>
                <th>Horario</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= h($reservation->date) ?></td>
                    <td><?= h($reservation->table->name) ?></td>
                    <td><?= h($reservation->table->seats) ?></td>
                    <td><?= h($reservation->time_slot->label) ?></td>

                    <td class="text-end">
                        <?= $this->Html->link('Ver', ['action' => 'view', $reservation->id], ['class' => 'btn btn-sm btn-primary']) ?>
                        <?= $this->Html->link('Editar', ['action' => 'edit', $reservation->id], ['class' => 'btn btn-sm btn-warning']) ?>
                        <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $reservation->id], [
                            'confirm' => '¿Seguro que deseas eliminar esta reserva?',
                            'class' => 'btn btn-sm btn-danger'
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- PAGINACIÓN -->
    <div class="d-flex justify-content-center mt-4">
        <?= $this->Paginator->numbers(['class' => 'pagination']) ?>
    </div>

</div>
