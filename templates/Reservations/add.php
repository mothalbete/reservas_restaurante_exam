<div class="row justify-content-center mt-5">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-body">

                <h3 class="text-center mb-4">Nueva Reserva</h3>

                <?= $this->Form->create($reservation) ?>

                <!-- FECHA -->
                <div class="mb-3">
                    <?= $this->Form->control('date', [
                        'label' => 'Fecha',
                        'type' => 'date',
                        'class' => 'form-control',
                        'value' => $selectedDate,
                        'onchange' => 'this.form.submit()'
                    ]) ?>
                </div>

                <!-- MESAS DISPONIBLES -->
                <div class="mb-3">
                    <?= $this->Form->control('table_id', [
                        'label' => 'Mesa disponible',
                        'options' => $tables,
                        'class' => 'form-select',
                        'empty' => 'Selecciona una mesa',
                        'value' => $selectedTable,
                        'onchange' => 'this.form.submit()'
                    ]) ?>
                </div>

                <!-- HORARIOS DISPONIBLES -->
                <div class="mb-3">
                    <?= $this->Form->control('time_slot_id', [
                        'label' => 'Horario disponible',
                        'options' => $timeSlots,
                        'class' => 'form-select',
                        'empty' => 'Selecciona un horario'
                    ]) ?>
                </div>

                <div class="d-grid">
                    <?= $this->Form->button('Reservar', ['class' => 'btn btn-primary']) ?>
                </div>

                <?= $this->Form->end() ?>

            </div>
        </div>

    </div>
</div>
