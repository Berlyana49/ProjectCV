<?php

namespace Database\Seeders;

use App\Support\MasterPortfolioCatalog;
use Illuminate\Database\Seeder;

class PortofolioCategorySeeder extends Seeder
{
    /**
     * Seed all 17 Master Portfolio categories defined in the project brief.
     */
    public function run(): void
    {
        MasterPortfolioCatalog::ensureSeeded();
    }
}
