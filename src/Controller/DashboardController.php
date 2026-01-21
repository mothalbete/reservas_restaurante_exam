<?php
declare(strict_types=1);

namespace App\Controller;

class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Requiere usuario autenticado
        $this->Authentication->addUnauthenticatedActions([]);
    }

    public function index()
    {
        $identity = $this->request->getAttribute('identity');

        if (!$identity) {
            return $this->redirect('/users/login');
        }

        $this->set('user', $identity);
    }
}
