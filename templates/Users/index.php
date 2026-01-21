<div class="row justify-content-center mt-5">
    <div class="col-md-10">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Listado de usuarios</h3>
            <?= $this->Html->link('Crear usuario', ['action' => 'add'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th><?= $this->Paginator->sort('id') ?></th>
                            <th><?= $this->Paginator->sort('name') ?></th>
                            <th><?= $this->Paginator->sort('email') ?></th>
                            <th><?= $this->Paginator->sort('created') ?></th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user->id ?></td>
                            <td><?= h($user->name) ?></td>
                            <td><?= h($user->email) ?></td>
                            <td><?= $user->created->format('d/m/Y H:i') ?></td>
                            <td class="text-end">
                                <?= $this->Html->link('Ver', ['action' => 'view', $user->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= $this->Html->link('Editar', ['action' => 'edit', $user->id], ['class' => 'btn btn-sm btn-warning']) ?>
                                <?= $this->Form->postLink(
                                    'Eliminar',
                                    ['action' => 'delete', $user->id],
                                    [
                                        'confirm' => '¿Seguro que quieres eliminar este usuario?',
                                        'class' => 'btn btn-sm btn-danger'
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="mt-3">
            <?= $this->Paginator->numbers() ?>
        </div>

    </div>
</div>
