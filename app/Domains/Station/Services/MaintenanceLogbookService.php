<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\MaintenanceLogbook\MaintenanceLogbook;

class MaintenanceLogbookService
{
    /**
     * Create new MaintenanceLogbook
     *
     * @param  array  $data
     * @param  Instrument  $instrument
     * @return MaintenanceLogbook
     */
    public function create(array $data, Instrument $instrument): MaintenanceLogbook
    {
        return MaintenanceLogbook::create([
            'instrument_id' => $instrument->id,
            'maintenance_date' => $data['maintenance_date'] ?? null,
            'maintenance_party' => $data['maintenance_party'] ?? null,
            'individual' => $data['individual'] ?? null,
            'description' => $data['description'] ?? null,
            'author' => $data['author'] ?? null,
            'documentation_url' => $data['documentation_url'] ?? null,
        ]);
    }

    /**
     * Sync MaintenanceLogbook with Instrument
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
            $newMaintenanceLogbook = $this->create($value, $instrument);
            $ids->push($newMaintenanceLogbook->id);
        });

        $withIds->each(function ($value) use ($instrument) {
            /** @var MaintenanceLogbook $maintenanceLogbook */
            $maintenanceLogbook = $instrument->maintenanceLogbooks()->where('id', $value['id'])->first() ?? MaintenanceLogbook::find($value['id']);
            $maintenanceLogbook->maintenance_date = $value['maintenance_date'] ?? $maintenanceLogbook->maintenance_date;
            $maintenanceLogbook->maintenance_party = $value['maintenance_party'] ?? $maintenanceLogbook->maintenance_party;
            $maintenanceLogbook->individual = $value['individual'] ?? $maintenanceLogbook->individual;
            $maintenanceLogbook->description = $value['description'] ?? $maintenanceLogbook->description;
            $maintenanceLogbook->author = $value['author'] ?? $maintenanceLogbook->author;
            $maintenanceLogbook->documentation_url = $value['documentation_url'] ?? $maintenanceLogbook->documentation_url;

            if ($maintenanceLogbook->isDirty()) {
                $maintenanceLogbook->save();
            }
        });
        $instrument->maintenanceLogbooks()->whereNotIn('id', $ids->toArray())->delete();
    }
}
