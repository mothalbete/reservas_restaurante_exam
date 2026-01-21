<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

class AppView extends View
{
    public function initialize(): void
    {
        parent::initialize();

        // Helpers esenciales
        $this->loadHelper('Html');
        $this->loadHelper('Form');
        $this->loadHelper('Flash');
        $this->loadHelper('Paginator');

        // Helper de autenticación (ESTE ES EL IMPORTANTE)
        $this->loadHelper('Authentication.Identity');
    }
}
