<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\UnitType\Models\ObservingMethod\ObservingMethod;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObservingMethodsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding observing_methods tables');
        DB::statement('SET CONSTRAINTS ALL DEFERRED;');
        DB::statement('ALTER TABLE program_types DISABLE TRIGGER ALL;');

        $observingMethods = collect(DataHelper::importCSV(storage_path('seeds/observing_methods.csv')));
        $this->createObservingMethod($observingMethods);

        DB::statement('ALTER TABLE program_types ENABLE TRIGGER ALL;');
        DB::statement('SET CONSTRAINTS ALL IMMEDIATE;');
    }

    private function createObservingMethod($params, $parentId = null): void
    {
        foreach ($params as $param) {
            ObservingMethod::create([
                'id' => $param['id'],
                'text' => $param['text'] ?? null,
                'parent_id' => empty($param['parent_id']) ? null : $param['parent_id'],
                'path' => $param['path'] ?? null,
            ]);
        }
    }
}
