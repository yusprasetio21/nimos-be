<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Reference\Enums\OrganizationCategory;
use App\Domains\Reference\Models\Organization\Organization;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('ALTER TABLE organizations DISABLE TRIGGER ALL');

        $organizations = collect(DataHelper::importCSV(storage_path('seeds/list_data_user-20220928.csv')));
        $organizations->each(function ($organization) {
            $category = $this->getOrganizationCategory($organization['name_id']);
            $isOscar = $organization['name'] === 'Badan Meteorologi, Klimatologi dan Geofisika (BMKG)' ?? false;
            Organization::create([
                'long_name' => $organization['name'],
                'short_name' => $organization['short_name'],
                'country_id' => 100,
                'category' => $category,
                'is_active' => true,
                'is_oscar' => $isOscar,
                'created_by' => 2,
                'updated_by' => 2,
            ]);
        });
        $this->command->info('Base Organization[] for organizations table created!');

        DB::statement('ALTER TABLE organizations ENABLE TRIGGER ALL');
    }

    private function getOrganizationCategory(string $category): OrganizationCategory
    {
        switch ($category) {
            case 'Instansi pemerintah':
                return OrganizationCategory::GovernmentalInsitution;
            case 'BUMN':
                return OrganizationCategory::BUMN;
            case 'Swasta':
                return OrganizationCategory::PrivateOrganization;
            case 'Mahasiswa':
                return OrganizationCategory::Education;
            case 'NGO':
                return OrganizationCategory::NGO;
            default:
                return OrganizationCategory::Personal;
        }
    }
}
