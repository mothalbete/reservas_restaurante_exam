<div class="row justify-content-center mt-5">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-body">

                <h3 class="text-center mb-4">Editar Reserva</h3>

                <?= $this->Form->create($reservation) ?>

                <div class="mb-3">
                    <?= $this->Form->control('date', [
                        'label' => 'Fecha',
                        'type' => 'date',
                        'class' => 'form-control'
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('table_id', [
                        'label' => 'Mesa',
                        'options' => $tables,
                        'class' => 'form-select'
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('time_slot_id', [
                        'label' => 'Horario',
                        'options' => $timeSlots,
                        'class' => 'form-select'
                    ]) ?>
                </div>

                <div class="d-grid">
                    <?= $this->Form->button('Guardar cambios', ['class' => 'btn btn-primary']) ?>
                </div>

                <?= $this->Form->end() ?>

            </div>
        </div>

    </div>
</div>
