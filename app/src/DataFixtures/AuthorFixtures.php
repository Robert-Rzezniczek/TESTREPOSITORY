<?php

/**
 * Author Fixtures.
 */

namespace App\DataFixtures;

use App\Entity\Author;

/**
 * Class AuthorFixtures.
 */
class AuthorFixtures extends AbstractBaseFixtures
{
    /**
     * Loads the data.
     *
     * @return void void
     */
    protected function loadData(): void
    {
        $this->createMany(100, 'authors', function ($i) {
            $author = new Author();
            $author->setFirstName($this->faker->firstName);
            $author->setLastName($this->faker->lastName);

            return $author;
        });
    }
}
