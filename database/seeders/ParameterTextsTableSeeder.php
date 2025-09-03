<?php

namespace Database\Seeders;

use App\Domains\Management\Models\ParameterText\ParameterText;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class ParameterTextsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding parameter_states tables');
        Model::unguard();

        $ParameterTextResults = collect(DataHelper::importCSV(storage_path('seeds/parameter_text.csv')));

        $ParameterTextResults->each(function ($items) {
            $is_calculated = $items['is_calculated'] === '1' ? true : false;
            $is_visible = $items['is_visible'] === '1' ? true : false;
            $is_basic = $items['is_basic'] === '1' ? true : false;
            $is_mandatory = $items['is_mandatory'] === '1' ? true : false;
            ParameterText::create([
                'code' => $items['code'],
                'classname' => $items['classname'],
                'column_name' => $items['column_name'],
                'name' => [
                    'en' => $items['parameter.en'],
                    'id' => $items['parameter.id'],
                ],
                'tooltip' => [
                    'en' => $items['tooltip.en'],
                    'id' => $items['tooltip.id'],
                ],
                'is_calculated' => $is_calculated,
                'is_mandatory' => $is_mandatory,
                'is_visible' => $is_visible,
                'is_basic' => $is_basic,
                'module' => $items['module'],
            ]);
        });
    }
}
