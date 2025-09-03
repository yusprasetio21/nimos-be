<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\QualityAssuranceLogbook\QualityAssuranceLogbook;

class QualityAssuranceLogbookService
{
    /**
     * Create new QualityAssuranceLogbook
     *
     * @param  array  $data
     * @param  Instrument  $instrument
     * @return QualityAssuranceLogbook
     */
    public function create(array $data, Instrument $instrument): QualityAssuranceLogbook
    {
        return QualityAssuranceLogbook::create([
            'instrument_id' => $instrument->id,
            'control_location_id' => $data['location_id'] ?? null,
            'activity_date' => $data['activity_date'] ?? null,
            'control_standard_id' => $data['standard_type_id'] ?? null,
            'standard_name' => $data['standard_name'] ?? null,
            'standard_serial_number' => $data['standard_serial_number'] ?? null,
            'instrument_control_result_id' => $data['activity_result_id'] ?? null,
            'documentation_url' => $data['documentation_url'] ?? null,
            'author' => $data['author'] ?? null,
        ]);
    }

    /**
     * Sync QualityAssuranceLogbook with Instrument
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
            $newQualityAssuranceLogbook = $this->create($value, $instrument);
            $ids->push($newQualityAssuranceLogbook->id);
        });

        $withIds->each(function ($value) use ($instrument) {
            /** @var QualityAssuranceLogbook $qualityAssuranceLogbook */
            $qualityAssuranceLogbook = $instrument->qualityAssuranceLogbooks()->where('id', $value['id'])->first() ?? QualityAssuranceLogbook::find($value['id']);
            $qualityAssuranceLogbook->control_location_id = $value['location_id'] ?? $qualityAssuranceLogbook->control_location_id;
            $qualityAssuranceLogbook->activity_date = $value['activity_date'] ?? $qualityAssuranceLogbook->activity_date;
            $qualityAssuranceLogbook->control_standard_id = $value['standard_type_id'] ?? $qualityAssuranceLogbook->control_standard_id;
            $qualityAssuranceLogbook->standard_name = $value['standard_name'] ?? $qualityAssuranceLogbook->standard_name;
            $qualityAssuranceLogbook->standard_serial_number = $value['standard_serial_number'] ?? $qualityAssuranceLogbook->standard_serial_number;
            $qualityAssuranceLogbook->instrument_control_result_id = $value['activity_result_id'] ?? $qualityAssuranceLogbook->instrument_control_result_id;
            $qualityAssuranceLogbook->documentation_url = $value['documentation_url'] ?? $qualityAssuranceLogbook->documentation_url;
            $qualityAssuranceLogbook->author = $value['author'] ?? $qualityAssuranceLogbook->author;

            if ($qualityAssuranceLogbook->isDirty()) {
                $qualityAssuranceLogbook->save();
            }
        });
        $instrument->qualityAssuranceLogbooks()->whereNotIn('id', $ids->toArray())->delete();
    }
}
