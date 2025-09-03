<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\UnitType\Models\ObservedVariable\ObservedVariable;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObservedVariablesTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding observed_variables tables');
        DB::statement('SET CONSTRAINTS ALL DEFERRED;');
        DB::statement('ALTER TABLE program_types DISABLE TRIGGER ALL;');

        $observedVariables = collect(DataHelper::importCSV(storage_path('seeds/observed_variables.csv')));
        $this->createObservedVariable($observedVariables);

        DB::statement('ALTER TABLE program_types ENABLE TRIGGER ALL;');
        DB::statement('SET CONSTRAINTS ALL IMMEDIATE;');
    }

    private function createObservedVariable($params): void
    {
        foreach ($params as $param) {
            ObservedVariable::create([
                'id' => $param['id'],
                'text' => $param['text'] ?? null,
                'parent_id' => empty($param['parent_id']) ? null : $param['parent_id'],
                'path' => $param['path'] ?? null,
            ]);
        }
    }
}
