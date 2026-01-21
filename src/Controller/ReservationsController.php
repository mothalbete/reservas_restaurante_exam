<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class ReservationsController extends AppController
{
    /**
     * beforeFilter
     * Protege todas las acciones excepto las permitidas
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        // Todas las acciones requieren login
        $this->Authentication->addUnauthenticatedActions([]);
    }

    /**
     * Listado de reservas del usuario logueado con filtros
     */
    public function index()
    {
        $userId = $this->request->getAttribute('identity')->getIdentifier();
        $filters = $this->request->getQueryParams();

        $query = $this->Reservations
            ->find()
            ->where(['Reservations.user_id' => $userId])
            ->contain(['Tables', 'TimeSlots'])
            ->order(['date' => 'ASC']);

        // FILTRO: Fecha exacta
        if (!empty($filters['date'])) {
            $query->where(['Reservations.date' => $filters['date']]);
        }

        // FILTRO: Rango de fechas
        if (!empty($filters['from'])) {
            $query->where(['Reservations.date >=' => $filters['from']]);
        }
        if (!empty($filters['to'])) {
            $query->where(['Reservations.date <=' => $filters['to']]);
        }

        // FILTRO: Mesa
        if (!empty($filters['table_id'])) {
            $query->where(['Reservations.table_id' => $filters['table_id']]);
        }

        // FILTRO: Tramo horario
        if (!empty($filters['time_slot_id'])) {
            $query->where(['Reservations.time_slot_id' => $filters['time_slot_id']]);
        }

        // FILTRO: Número mínimo de plazas
        if (!empty($filters['seats'])) {
            $query->matching('Tables', function ($q) use ($filters) {
                return $q->where(['Tables.seats >=' => $filters['seats']]);
            });
        }

        $reservations = $this->paginate($query);

        // Datos para los filtros
        $tables = $this->Reservations->Tables->find('list')->toArray();
        $timeSlots = $this->Reservations->TimeSlots->find('list')->toArray();

        $this->set(compact('reservations', 'filters', 'tables', 'timeSlots'));
    }

    /**
     * Ver una reserva
     */
    public function view($id = null)
    {
        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $reservation = $this->Reservations->find()
            ->where(['Reservations.id' => $id, 'Reservations.user_id' => $userId])
            ->contain(['Tables', 'TimeSlots'])
            ->firstOrFail();

        $this->set(compact('reservation'));
    }

    /**
     * Crear una nueva reserva (con mesas y horarios disponibles)
     */
    public function add()
    {
        $reservation = $this->Reservations->newEmptyEntity();
        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $data = $this->request->getData();
        $selectedDate = $data['date'] ?? null;
        $selectedTable = $data['table_id'] ?? null;

        // 1. Mesas disponibles según fecha
        if ($selectedDate) {
            $reservedTables = $this->Reservations->find()
                ->select('table_id')
                ->where(['date' => $selectedDate])
                ->all()
                ->extract('table_id')
                ->toList();

            $tables = $this->Reservations->Tables->find('list')
                ->where(['id NOT IN' => $reservedTables ?: [0]])
                ->toArray();
        } else {
            $tables = [];
        }

        // 2. Horarios disponibles según fecha y mesa
        if ($selectedDate && $selectedTable) {
            $reservedSlots = $this->Reservations->find()
                ->select('time_slot_id')
                ->where([
                    'date' => $selectedDate,
                    'table_id' => $selectedTable
                ])
                ->all()
                ->extract('time_slot_id')
                ->toList();

            $timeSlots = $this->Reservations->TimeSlots->find('list')
                ->where(['id NOT IN' => $reservedSlots ?: [0]])
                ->toArray();
        } else {
            $timeSlots = [];
        }

        // Guardar reserva
        if ($this->request->is('post') && isset($data['time_slot_id'])) {
            $reservation = $this->Reservations->patchEntity($reservation, $data);
            $reservation->user_id = $userId;

            if ($this->Reservations->save($reservation)) {
                $this->Flash->success('Reserva creada correctamente.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo crear la reserva.');
        }

        $this->set(compact('reservation', 'tables', 'timeSlots', 'selectedDate', 'selectedTable'));
    }

    /**
     * Editar una reserva
     */
    public function edit($id = null)
    {
        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $reservation = $this->Reservations->find()
            ->where(['Reservations.id' => $id, 'Reservations.user_id' => $userId])
            ->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $reservation = $this->Reservations->patchEntity($reservation, $this->request->getData());

            // Validación de disponibilidad
            $exists = $this->Reservations->exists([
                'table_id' => $reservation->table_id,
                'date' => $reservation->date,
                'time_slot_id' => $reservation->time_slot_id,
                'id !=' => $reservation->id
            ]);

            if ($exists) {
                $this->Flash->error('La mesa ya está reservada en ese horario.');
            } else {
                if ($this->Reservations->save($reservation)) {
                    $this->Flash->success('Reserva actualizada correctamente.');
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error('No se pudo actualizar la reserva.');
            }
        }

        $tables = $this->Reservations->Tables->find('list')->toArray();
        $timeSlots = $this->Reservations->TimeSlots->find('list')->toArray();

        $this->set(compact('reservation', 'tables', 'timeSlots'));
    }

    /**
     * Eliminar una reserva
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $userId = $this->request->getAttribute('identity')->getIdentifier();

        $reservation = $this->Reservations->find()
            ->where(['Reservations.id' => $id, 'Reservations.user_id' => $userId])
            ->firstOrFail();

        if ($this->Reservations->delete($reservation)) {
            $this->Flash->success('Reserva eliminada correctamente.');
        } else {
            $this->Flash->error('No se pudo eliminar la reserva.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
