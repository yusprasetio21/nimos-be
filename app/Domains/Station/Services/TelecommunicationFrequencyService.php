<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency;

class TelecommunicationFrequencyService
{
    /**
     * Create new TelecommunicationFrequency
     *
     * @param  array  $data
     * @param  Instrument  $instrument
     * @return TelecommunicationFrequency
     */
    public function create(array $data, Instrument $instrument): TelecommunicationFrequency
    {
        return TelecommunicationFrequency::create([
            'instrument_id' => $instrument->id,
            'frequency_type_id' => $data['use_of_frequency'] ?? null,
            'frequency' => $data['frequency'] ?? null,
            'frequency_unit_id' => $data['frequency_unit_id'] ?? null,
            'bandwidth' => $data['bandwidth'] ?? null,
            'bandwidth_unit_id' => $data['bandwidth_unit_id'] ?? null,
        ]);
    }

    /**
     * Sync TelecommunicationFrequency with Instrument
     *
     * @param  array  $data
     * @param  Instrument  $instrument
     * @return void
     */
    public function sync(array $data, Instrument $instrument): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($value) use ($instrument, $ids) {
            $newTelecommunicationFrequency = $this->create($value, $instrument);
            $ids->push($newTelecommunicationFrequency->id);
        });

        $withIds->each(function ($value) use ($instrument) {
            /** @var TelecommunicationFrequency $telecommunicationFrequency */
            $telecommunicationFrequency = $instrument->telecommunicationFrequencies()->where('id', $value['id'])->first() ?? TelecommunicationFrequency::find($value['id']);
            $telecommunicationFrequency->frequency_type_id = $value['use_of_frequency'] ?? $telecommunicationFrequency->frequency_type_id;
            $telecommunicationFrequency->frequency = $value['frequency'] ?? $telecommunicationFrequency->frequency;
            $telecommunicationFrequency->frequency_unit_id = $value['frequency_unit_id'] ?? $telecommunicationFrequency->frequency_unit_id;
            $telecommunicationFrequency->bandwidth = $value['bandwidth'] ?? $telecommunicationFrequency->bandwidth;
            $telecommunicationFrequency->bandwidth_unit_id = $value['bandwidth_unit_id'] ?? $telecommunicationFrequency->bandwidth_unit_id;

            if ($telecommunicationFrequency->isDirty()) {
                $telecommunicationFrequency->save();
            }
        });
        $instrument->telecommunicationFrequencies()->whereNotIn('id', $ids->toArray())->delete();
    }
}
