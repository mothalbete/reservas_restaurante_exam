<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;

class AppController extends Controller
{
    /**
     * Initialization hook method.
     */
    public function initialize(): void
    {
        parent::initialize();

        // Flash messages
        $this->loadComponent('Flash');

        // Componente de autenticación (OBLIGATORIO)
        $this->loadComponent('Authentication.Authentication');
    }

    /**
     * beforeFilter
     * Define acciones públicas por defecto (ninguna)
     */
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        // Por defecto, ninguna acción es pública
        // Los controladores hijos pueden añadir excepciones
           $this->Authentication->addUnauthenticatedActions(['page', 'display']);
    }
}
