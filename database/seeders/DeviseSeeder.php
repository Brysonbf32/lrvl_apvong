<?php

namespace Database\Seeders;

use App\Domain\Core\Models\Devise;
use Illuminate\Database\Seeder;

class DeviseSeeder extends Seeder
{
    public function run(): void
    {
        Devise::insertOrIgnore([
            ['code' => 'USD', 'nom' => 'Dollar Américain', 'taux_change' => 1, 'date_maj' => now(), 'is_pivot' => true],
        ]);
    }
}
