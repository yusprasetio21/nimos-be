<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\Country\Country;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\PostalCode\PostalCode;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Location\Models\Timezone\Timezone;
use App\Domains\Location\Models\Village\Village;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding postal_codes, villages, districts, cities, provinces, countries tables');
        Model::unguard();

        $countries = storage_path('seeds/countries.sql');
        $provinces = collect(DataHelper::importCSV(storage_path('seeds/provinces.csv')));
        $cities = storage_path('seeds/cities_202210281324.sql');
        // $cities = collect(DataHelper::importCSV(storage_path('seeds/cities.csv')));
        $districts = storage_path('seeds/districts_202210281325.sql');
        // $districts = collect(DataHelper::importCSV(storage_path('seeds/districts.csv')));
        $villages = storage_path('seeds/villages_202210281325.sql');
        // $villages = collect(DataHelper::importCSV(storage_path('seeds/villages.csv')));
        $postalCodes = storage_path('seeds/postal_codes_202210281325.sql');
        // $postalCodes = collect(DataHelper::importCSV(storage_path('seeds/postal_codes.csv')));
        $timezones = collect(DataHelper::importCSV(storage_path('seeds/timezones.csv')));

        Country::truncate();
        DB::unprepared(file_get_contents($countries));
        $this->command->info('countries table seeded!');

        Province::truncate();
        $provinces->each(function ($province) {
            Province::create([
                'id' => $province['id'],
                'name' => $province['name'],
            ]);
        });
        $this->command->info('provinces table seeded!');

        City::truncate();
        DB::unprepared(file_get_contents($cities));
        // $cities->each(function ($city) {
        //     City::create([
        //         'id' => $city['id'],
        //         'name' => $city['name'],
        //         'province_id' => $city['province_id'],
        //         'is_regency' => $city['is_regency'],
        //         'is_administrative' => $city['is_administrative'],
        //     ]);
        // });
        $this->command->info('cities table seeded!');

        District::truncate();
        DB::unprepared(file_get_contents($districts));
        // $districts->each(function ($district) {
        //     District::create([
        //         'id' => $district['id'],
        //         'name' => $district['name'],
        //         'city_id' => $district['city_id'],
        //     ]);
        // });
        $this->command->info('districts table seeded!');

        PostalCode::truncate();
        DB::unprepared(file_get_contents($postalCodes));
        // $postalCodes->each(function ($postalCode) {
        //     PostalCode::create([
        //         'id' => $postalCode['id'],
        //         'postal_code' => $postalCode['postal_code'],
        //     ]);
        // });
        $this->command->info('postal_codes table seeded!');

        Village::truncate();
        DB::unprepared(file_get_contents($villages));
        // $villages->each(function ($village) {
        //     Village::create([
        //         'id' => $village['id'],
        //         'name' => $village['name'],
        //         'postal_code_id' => $village['postal_code_id'],
        //         'district_id' => $village['district_id'],
        //     ]);
        // });
        $this->command->info('villages table seeded!');

        Timezone::truncate();
        $timezones->each(function ($timezone) {
            Timezone::create($timezone);
        });
        $this->command->info('timezones table seeded!');
    }
}
