<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\ProgramStatus\ProgramStatus;
use App\Domains\Station\Models\Station\Station;

class StationProgramService
{
    /**
     * Create new Program
     *
     * @param  array  $data
     * @return Program
     */
    public function create(array $data): Program
    {
        $program = Program::create([
            'program_type_id' => $data['program_type_id'] ?? null,
            'program_specific_identifier' => $data['program_specific_identifier'] ?? null,
        ]);

        if (array_key_exists('declared_statuses', $data)) {
            foreach ($data['declared_statuses'] as $status) {
                ProgramStatus::create([
                    'program_id' => $program->id,
                    'declared_status_id' => $status['declared_status_id'],
                    'from' => $status['from'] ?? null,
                    'to' => $status['to'] ?? null,
                ]);
            }
        }

        return $program;
    }

    /**
     * Sync Program with Station
     *
     * @param  array  $data
     * @param  Station  $station
     * @return void
     */
    public function sync(array $data, Station $station): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($item) use ($ids) {
            /** @var Program $program */
            $program = $this->create($item);
            $ids->push($program->id);
        });

        $withIds->each(function ($value) {
            /** @var Program $stationProgram */
            $stationProgram = Program::find($value['id']);

            $stationProgram->program_type_id = $value['program_type_id'] ?? $stationProgram->program_type_id;
            $stationProgram->program_specific_identifier = $value['program_specific_identifier'] ?? $stationProgram->program_specific_identifier;
            $stationProgram->save();

            if (array_key_exists('declared_statuses', $value)) {
                foreach ($value['declared_statuses'] as $status) {
                    /** @var ProgramStatus $programStatus */
                    $programStatus = ProgramStatus::find($status['id']);
                    $programStatus->declared_status_id = $status['declared_status_id'] ?? $programStatus->declared_status_id;
                    $programStatus->from = $status['from'] ?? $programStatus->from;
                    $programStatus->to = $status['to'] ?? $programStatus->to;
                    $programStatus->save();
                }
            }
        });

        $station->programs()->sync($ids->toArray());
    }
}
