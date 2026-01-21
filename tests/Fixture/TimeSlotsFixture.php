<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TimeSlotsFixture
 */
class TimeSlotsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'label' => 'Lorem ipsum dolor sit amet',
                'start_time' => '15:18:52',
                'end_time' => '15:18:52',
                'created' => '2026-01-21 15:18:52',
                'modified' => '2026-01-21 15:18:52',
            ],
        ];
        parent::init();
    }
}
