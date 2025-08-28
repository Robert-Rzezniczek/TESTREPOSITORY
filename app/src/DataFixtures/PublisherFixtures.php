<?php

/**
 * Publisher Fixtures.
 */

namespace App\DataFixtures;

use App\Entity\Publisher;

/**
 * Class PublisherFixtures.
 */
class PublisherFixtures extends AbstractBaseFixtures
{
    /**
     * Loads the data.
     *
     * @return void void
     */
    protected function loadData(): void
    {
        $this->createMany(20, 'publishers', function ($i) {
            $publisher = new Publisher();
            $publisher->setName($this->faker->company());

            return $publisher;
        });
    }
}
