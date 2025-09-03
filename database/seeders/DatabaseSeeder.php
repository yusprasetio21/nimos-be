<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        $this->call(InitialSeeder::class);
        $this->call(AddressSeeder::class);
        $this->call(OrganizationsTableSeeder::class);
        $this->call(UserTableSeeder::class);
        $this->call(UnitTypeSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(ObservedVariablesTableSeeder::class);
        $this->call(ObservingMethodsTableSeeder::class);
        $this->call(PlatformEventsTableSeeder::class);
        $this->call(ProgramTypesTableSeeder::class);
        $this->call(ParameterTextsTableSeeder::class);
        $this->call(NewsTableSeeder::class);

        // Fake Stations
        if (! app()->environment('production')) {
            $this->call(StationsTableSeeder::class);
        }
        Schema::enableForeignKeyConstraints();
    }
}
