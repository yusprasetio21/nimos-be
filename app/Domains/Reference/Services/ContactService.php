<?php

declare(strict_types=1);

namespace App\Domains\Reference\Services;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Contact\Contact;
use App\Domains\Station\Models\Station\Station;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;

class ContactService
{
    /**
     * Create User Contact
     *
     * @param  array  $data
     * @param  User  $user
     * @return User
     */
    public function create(array $data, User $user): User
    {
        $user->contact()->save(new Contact([
            'additional_information' => json_encode([
                'station_roles' => $data,
            ]),
        ]));

        return $user->load('contact');
    }

    /**
     * Update User Contact
     *
     * @param  string|null  $data
     * @param  User  $user
     * @return User
     */
    public function update(?string $data, User $user): User
    {
        /** @var Contact $contact */
        $contact = $user->contact;

        /** @var string $additionalInformation */
        $additionalInformation = $contact->additional_information;
        $contact->additional_information = [
            'station_roles' => $data ?? json_decode($additionalInformation)->station_roles,
        ];

        return $user->load('contact');
    }

    /**
     * Synce Station User Contact
     *
     * @param  array  $data
     * @param  Station  $station
     * @return void
     *
     * @throws ModelNotFoundException
     */
    public function sync(array $data, Station $station): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($value) use ($ids) {
            /** @var User $user */
            $user = User::find(strval($value['user_id']));

            abort_if($user == null, response()->json([
                'errors' => [
                    [
                        'key' => 'User not found',
                        'value' => "User with id {$value['user_id']} not found",
                    ],
                ],
            ], Response::HTTP_BAD_REQUEST));

            $contact = $this->create($value, $user);
            $ids->push($contact->id);
        });

        $withIds->each(function ($value) {
            /** @var User $user */
            $user = User::find($value['user_id']);

            abort_if($user == null, response()->json([
                'errors' => [
                    [
                        'key' => 'User not found',
                        'value' => "User with id {$value['user_id']} not found",
                    ],
                ],
            ], Response::HTTP_BAD_REQUEST));

            $this->update($value['station_roles'] ?? null, $user);
        });
        $station->users()->sync($ids->toArray());
    }
}
