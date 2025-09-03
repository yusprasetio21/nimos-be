<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationCountry;
use App\Domains\Station\Models\Station\StationSupervisingOrganization;
use App\Domains\Station\Models\Station\StationTimezone;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Seeder;
use MStaack\LaravelPostgis\Geometries\Point;

class StationsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding stations table');
        $stations = collect(DataHelper::importCSV(storage_path('seeds/dummy-stations.csv')));

        Station::truncate();
        $stations->each(function ($station) {
            /** @var Province $currentProvince */
            $currentProvince = City::find($station['city_id'])->province;

            /** @var Station $newStation */
            $newStation = Station::factory()->create([
                'name' => $station['name'],
                'identifier' => $station['wmo_id'],
                'province_id' => $currentProvince->id,
                'station_local_type_id' => $station['station_local_type_id'] !== '' ? intval($station['station_local_type_id']) : null,
                'usage_type_id' => $station['usage_type_id'] !== '' ? intval($station['usage_type_id']) : null,
            ]);

            /** @var Point @point */
            $point = new Point(
                floatval($station['lat']) ?? floatval(0),
                floatval($station['lon']) ?? floatval(0)
            );

            $newStation->coordinate()->save(new Coordinate([
                'geo_location' => $point,
                'elevation' => floatval($station['elevation']),
            ]));

            $newStation->stationCountries()->save(new StationCountry([
                'country_id' => 100,
            ]));
            $newStation->stationTimezones()->save(new StationTimezone([
                'timezone_id' => 196,
            ]));

            StationSupervisingOrganization::create([
                'supervising_organization_id' => intval($station['supervising_organization_id']),
                'station_id' => $newStation->id,
            ]);
        });

        // Station::factory()->count(10)->create();
        // /** @var Station $station */
        // $dummyStation = Station::find(1);
        // /** @var Organization $organization */
        // StationSupervisingOrganization::create([
        //     'station_id' => $dummyStation->id,
        //     'supervising_organization_id' => 56,
        // ]);
        // $dummyStation->users()->sync([3]);

        $this->command->info('stations table seeded!');
    }
}
