<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Auth\Models\Permission\Permission;
use App\Domains\Management\Models\Menu\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Menu');

        $menus = [

            [
                'label' => 'Dashboard',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/dashboard-adm',
                'parent_id' => null,
                'order' => 1,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_dashboard_adm%')->first()->id,
            ],
            [
                'label' => 'Dashboard',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/dashboard-pic',
                'parent_id' => null,
                'order' => 2,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_dashboard_pic%')->first()->id,
            ],
            [
                'label' => 'Dashboard',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/dashboard-user',
                'parent_id' => null,
                'order' => 3,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_dashboard_user%')->first()->id,
            ],

            [
                'label' => 'Metadata',
                'icon' => ['name' => 'general/gen019', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '',
                'parent_id' => null,
                'order' => 4,
                'is_active' => true,
                'type' => 'header',
                'permission_id' => Permission::where('name', 'like', '%view menu_metadata%')->first()->id,
            ],
            [
                'label' => 'Station Management',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/my-stations',
                'parent_id' => 4,
                'order' => 5,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_my_station%')->first()->id,
            ],
            [
                'label' => 'Station Characteristic',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/station-edits',
                'parent_id' => 4,
                'order' => 6,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_characteristic%')->first()->id,
            ],
            [
                'label' => 'Observation/Measurement',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/observation',
                'parent_id' => 4,
                'order' => 7,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_observation%')->first()->id,
            ],
            [
                'label' => 'Documents',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/documents',
                'parent_id' => 4,
                'order' => 8,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_document%')->first()->id,
            ],
            [
                'label' => 'Bibliographies',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/bibliographies',
                'parent_id' => 4,
                'order' => 9,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_bibliography%')->first()->id,
            ],
            [
                'label' => 'Contacts',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/contacts',
                'parent_id' => 4,
                'order' => 10,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_contact%')->first()->id,
            ],

            [
                'label' => 'Settings',
                'icon' => ['name' => 'general/gen019', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '',
                'parent_id' => null,
                'order' => 11,
                'is_active' => true,
                'type' => 'header',
                'permission_id' => Permission::where('name', 'like', '%view menu_setting%')->first()->id,
            ],
            [
                'label' => 'Portal Management',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/portals',
                'parent_id' => 11,
                'order' => 12,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_portal%')->first()->id,
            ],
            [
                'label' => 'User Management',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/user-adms',
                'parent_id' => 11,
                'order' => 13,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_user_adm%')->first()->id,
            ],
            [
                'label' => 'User Management',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/user-pics',
                'parent_id' => 11,
                'order' => 14,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_user_pic%')->first()->id,
            ],
            [
                'label' => 'Station Assignment',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/station-assign-adms',
                'parent_id' => 11,
                'order' => 15,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_assignment_adm%')->first()->id,
            ],
            [
                'label' => 'Station Assignment',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/station-assign-pics',
                'parent_id' => 11,
                'order' => 16,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_station_assignment_pic%')->first()->id,
            ],
            [
                'label' => 'WIGOS ID',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/wigos-ids',
                'parent_id' => 11,
                'order' => 17,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_wigos_id%')->first()->id,
            ],
            [
                'label' => 'Organization',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/organizations',
                'parent_id' => 11,
                'order' => 18,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_organization%')->first()->id,
            ],
            [
                'label' => 'Ingest Metadata',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/ingests',
                'parent_id' => 11,
                'order' => 19,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_ingest%')->first()->id,
            ],

            [
                'label' => 'Information',
                'icon' => ['name' => 'general/gen019', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '',
                'parent_id' => null,
                'order' => 20,
                'is_active' => true,
                'type' => 'header',
                'permission_id' => Permission::where('name', 'like', '%view menu_information%')->first()->id,
            ],
            [
                'label' => 'News',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/news',
                'parent_id' => 20,
                'order' => 21,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_news%')->first()->id,
            ],
            [
                'label' => 'Auditrail',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/auditrails',
                'parent_id' => 20,
                'order' => 22,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_auditrail%')->first()->id,
            ],

            [
                'label' => 'Other',
                'icon' => ['name' => 'general/gen019', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '',
                'parent_id' => null,
                'order' => 23,
                'is_active' => true,
                'type' => 'header',
                'permission_id' => Permission::where('name', 'like', '%view menu_other%')->first()->id,
            ],
            [
                'label' => 'Back To Home',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/index',
                'parent_id' => 23,
                'order' => 24,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_home%')->first()->id,
            ],

            /*
            [
                'label' => 'Permission',
                'icon' => ['name' => 'general/gen022', 'class' => '', 'style' => '', 'type' => 'duotune'],
                'url' => '/master/auth/permissions',
                'parent_id' => null,
                'order' => 999,
                'is_active' => true,
                'type' => 'menu-item',
                'permission_id' => Permission::where('name', 'like', '%view menu_permission%')->first()->id,
            ],
            */

        ];

        foreach ($menus as $menu) {
            $menu = new Menu($menu);
            $menu->save();
            $this->command->info('Creating Menu: '.$menu->label);
        }
    }
}
