<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Reference\Models\Phone\Phone;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = config('custom.seeder.roles');
        $organization = Organization::find(56);

        foreach ($roles as $role) {
            $email = Str::replace(' ', '.', Str::lower($role)).'@'.parse_url(config('app.url'), PHP_URL_HOST);
            $user = User::factory()->create([
                'email' => $role !== ('pic' | 'station') ? $email : Factory::create()->email(),
                'category' => 1,
                'parent_id' => $role === 'station' ? User::role('pic')->first()->id : null,
                'is_active' => true,
                'organization_id' => 56,
            ]);
            $user->phone()->save(new Phone([
                'number' => Factory::create('id_ID')->phoneNumber(),
            ]));
            // Check if Organization has Station[]
            if ($organization->has_station) {
                $organization->stationSupervisingOrganizations->load('station')->each(function ($pivot) use ($user) {
                    /** @var Station $station */
                    $station = $pivot->station;
                    $station->users()->sync([$user->id]);
                });
            }
            $this->command->info('Create User for: '.$role);

            $user->assignRole($role);
        }
    }
}
