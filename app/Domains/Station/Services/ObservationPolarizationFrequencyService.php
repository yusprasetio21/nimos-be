<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency;

class ObservationPolarizationFrequencyService
{
    /**
     * Create new ObservationPolarizationFrequency
     *
     * @param  array  $data
     * @param  Instrument  $instrument
     * @return ObservationPolarizationFrequency
     */
    public function create(array $data, Instrument $instrument): ObservationPolarizationFrequency
    {
        return ObservationPolarizationFrequency::create([
            'instrument_id' => $instrument->id,
            'frequency_type_id' => $data['use_of_frequency'] ?? null,
            'frequency' => $data['frequency'] ?? null,
            'frequency_unit_id' => $data['frequency_unit_id'] ?? null,
            'bandwidth' => $data['bandwidth'] ?? null,
            'bandwidth_unit_id' => $data['bandwidth_unit_id'] ?? null,
            'transmission_mode_id' => $data['transmission_mode_id'] ?? null,
            'polarization_id' => $data['polarization_id'] ?? null,
        ]);
    }

    /**
     * Sync ObservationPolarizationFrequency with Instrument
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
            $newObservationPolarizationFrequency = $this->create($value, $instrument);
            $ids->push($newObservationPolarizationFrequency->id);
        });

        $withIds->each(function ($value) use ($instrument) {
            /** @var ObservationPolarizationFrequency $observationPolarizationFrequency */
            $observationPolarizationFrequency = $instrument->observationPolarizationFrequencies()->where('id', $value['id'])->first() ?? ObservationPolarizationFrequency::find($value['id']);
            $observationPolarizationFrequency->frequency_type_id = $value['use_of_frequency'] ?? $observationPolarizationFrequency->frequency_type_id;
            $observationPolarizationFrequency->frequency = $value['frequency'] ?? $observationPolarizationFrequency->frequency;
            $observationPolarizationFrequency->frequency_unit_id = $value['frequency_unit_id'] ?? $observationPolarizationFrequency->frequency_unit_id;
            $observationPolarizationFrequency->bandwidth = $value['bandwidth'] ?? $observationPolarizationFrequency->bandwidth;
            $observationPolarizationFrequency->bandwidth_unit_id = $value['bandwidth_unit_id'] ?? $observationPolarizationFrequency->bandwidth_unit_id;
            $observationPolarizationFrequency->transmission_mode_id = $value['transmission_mode_id'] ?? $observationPolarizationFrequency->transmission_mode_id;
            $observationPolarizationFrequency->polarization_id = $value['polarization_id'] ?? $observationPolarizationFrequency->polarization_id;

            if ($observationPolarizationFrequency->isDirty()) {
                $observationPolarizationFrequency->save();
            }
        });
        $instrument->observationPolarizationFrequencies()->whereNotIn('id', $ids->toArray())->delete();
    }
}
