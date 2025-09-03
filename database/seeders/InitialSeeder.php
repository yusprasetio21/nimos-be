<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Auth\Models\Role\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        $this->command->info('truncating users, roles and permissions tables');
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $models = config('custom.seeder.models');
        $roles = config('custom.seeder.roles');
        $permissions = new Collection(config('custom.seeder.permissions'));
        $roleHasPermissions = config('custom.seeder.role_has_permissions');

        //Create all the permissions with a common naming convention
        foreach ($models as $model) {
            foreach ($permissions as $permission) {
                $name = $permission.' '.$model;
                Permission::create(['name' => $name]);
                $this->command->info('Creating Permission: '.$name);
            }
        }

        //Create each role
        foreach ($roles as $role) {
            $this->command->info('Creating Role: '.$role);
            $new_role = Role::create(['name' => $role]);

            //givePermission to each role as prescribed in the config
            foreach ($roleHasPermissions[$role] as $object => $perms) {
                $perms_ary = explode(',', $perms);
                foreach ($perms_ary as $perm) {
                    $name = $permissions[$perm].' '.$object;
                    $new_role->givePermissionTo($name);
                    $this->command->info('Granting Role: '.$role.' permission: '.$name);
                }
            }
        }

        Permission::doesntHave('roles')->delete();
    }
}
