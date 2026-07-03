<?php

namespace Tests\Concerns;

use Database\Seeders\DatabaseSeeder;

trait SeedsApplication
{
    protected function seedApplication(): void
    {
        $this->seed(DatabaseSeeder::class);
    }
}
