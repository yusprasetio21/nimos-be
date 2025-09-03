<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Location\Services\CoordinateService;
use App\Domains\Station\Data\SpecificationData;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\UnitType\Models\UncertaintyEstimateProcedure\UncertaintyEstimateProcedure;

class InstrumentService
{
    public function __construct(
        public CoordinateService $coordinateService,
        public ObservationPolarizationFrequencyService $observationPolarizationFrequencyService,
        public TelecommunicationFrequencyService $telecommunicationFrequencyService,
        public MaintenanceLogbookService $maintenanceLogbookService,
        public QualityAssuranceLogbookService $qualityAssuranceLogbookService,
    ) {
    }

    /**
     * Create new Instrument
     *
     * @param  array  $data
     * @param  Deployment  $deployment
     * @return Instrument
     */
    public function create(array $data, Deployment $deployment): Instrument
    {
        /** @var Observation $observation */
        $observation = $deployment->observation;

        /** @var Instrument $instrument */
        $instrument = Instrument::create([
            'deployment_id' => $deployment->id,
            'manufacturer_id' => $data['manufacturer_id'] ?? null,
            'instrument_model_id' => $data['instrument_model_id'] ?? null,
            'serial_number' => $data['serial_number'] ?? null,
            'observing_method_id' => $observation->observing_method_id ?? $data['observing_method_id'],
            'method_details' => $data['method_details'] ?? null,
            'method_comments' => $data['method_comments'] ?? null,
            'firmware_version' => $data['firmware_version'] ?? null,
            'comments' => $data['comments'] ?? null,
        ]);

        if (
            array_key_exists('coordinates', $data) &&
            count($data['coordinates']) > 0
        ) {
            $this->coordinateService->sync($data['coordinates'], $instrument);
        }

        if (
            array_key_exists('operating_statuses', $data) &&
            count($data['operating_statuses']) > 0
        ) {
            $operatingStatuses = [];

            foreach ($data['operating_statuses'] as $operatingStatus) {
                $operatingStatuses[intval($operatingStatus['instrument_operating_status_id'])] = [
                    'from' => $operatingStatus['from'] ?? null,
                    'to' => $operatingStatus['to'] ?? null,
                ];
            }

            $instrument->operatingStatuses()->sync($operatingStatuses);
        }

        if (
            array_key_exists('instrument_specifications', $data) &&
            count($data['instrument_specifications']) > 0
        ) {
            $specification = collect($data['instrument_specifications'])->map(function ($item, $key) {
                if (is_null($item)) {
                    return $item;
                }

                if ($key === 'uncertainty_evaluation_procedure') {
                    /** @var UncertaintyEstimateProcedure $uncertaintyEstimateProcedure */
                    $uncertaintyEstimateProcedure = UncertaintyEstimateProcedure::find($item);

                    return $uncertaintyEstimateProcedure->getData()->toArray();
                }

                return $item;
            })->all();

            $instrument->specifications = SpecificationData::from($specification);
            $instrument->save();
        }

        if (
            array_key_exists('observation_frequency_and_polarization', $data) &&
            count($data['observation_frequency_and_polarization']) > 0
        ) {
            foreach ($data['observation_frequency_and_polarization'] as $datum) {
                $this->observationPolarizationFrequencyService->create($datum, $instrument);
            }
        }

        if (
            array_key_exists('telecommunication_frequencies', $data) &&
            count($data['telecommunication_frequencies']) > 0
        ) {
            foreach ($data['telecommunication_frequencies'] as $datum) {
                $this->telecommunicationFrequencyService->create($datum, $instrument);
            }
        }

        if (
            array_key_exists('maintenance_logbooks', $data) &&
            count($data['maintenance_logbooks']) > 0
        ) {
            foreach ($data['maintenance_logbooks'] as $datum) {
                $this->maintenanceLogbookService->create($datum, $instrument);
            }
        }

        if (
            array_key_exists('quality_assurance_logbooks', $data) &&
            count($data['quality_assurance_logbooks']) > 0
        ) {
            foreach ($data['quality_assurance_logbooks'] as $datum) {
                $this->qualityAssuranceLogbookService->create($datum, $instrument);
            }
        }

        return $instrument->loadMissing(
            'coordinates',
            'operatingStatuses',
            'observationPolarizationFrequencies',
            'telecommunicationFrequencies',
            'maintenanceLogbooks',
            'qualityAssuranceLogbooks',
        );
    }

    public function update(array $data, Deployment $deployment): Instrument
    {
        /** @var Observation $observation */
        $observation = $deployment->observation;

        /** @var Instrument $instrument */
        $instrument = $deployment->instrument()->where('id', $data['id'])->first() ?? Instrument::find($data['id']);
        $instrument->manufacturer_id = $data['manufacturer_id'] ?? $instrument->manufacturer_id;
        $instrument->instrument_model_id = $data['instrument_model_id'] ?? $instrument->instrument_model_id;
        $instrument->serial_number = $data['serial_number'] ?? $instrument->serial_number;
        $instrument->observing_method_id = $observation->observing_method_id ?? $data['observing_method_id'];
        $instrument->method_details = $data['method_details'] ?? $instrument->method_details;
        $instrument->method_comments = $data['method_comments'] ?? $instrument->method_comments;
        $instrument->firmware_version = $data['firmware_version'] ?? $instrument->firmware_version;
        $instrument->comments = $data['comments'] ?? $instrument->comments;

        if ($instrument->isDirty()) {
            $instrument->save();
        }

        if (
            array_key_exists('coordinates', $data) &&
            count($data['coordinates']) > 0
        ) {
            $this->coordinateService->sync($data['coordinates'], $instrument);
        }

        if (array_key_exists('operating_statuses', $data)) {
            $operatingStatuses = [];

            foreach ($data['operating_statuses'] as $operatingStatus) {
                $operatingStatuses[intval($operatingStatus['instrument_operating_status_id'])] = [
                    'from' => $operatingStatus['from'] ?? null,
                    'to' => $operatingStatus['to'] ?? null,
                ];
            }

            $instrument->operatingStatuses()->sync($operatingStatuses);
        }

        if (
            array_key_exists('instrument_specifications', $data) &&
            count($data['instrument_specifications']) > 0
        ) {
            $specification = collect($data['instrument_specifications'])->map(function ($item, $key) {
                if (is_null($item)) {
                    return $item;
                }

                if ($key === 'uncertainty_evaluation_procedure') {
                    /** @var UncertaintyEstimateProcedure $uncertaintyEstimateProcedure */
                    $uncertaintyEstimateProcedure = UncertaintyEstimateProcedure::find($item);

                    return $uncertaintyEstimateProcedure->getData()->toArray();
                }

                return $item;
            })->all();

            $instrument->specifications = SpecificationData::from($specification);

            if ($instrument->isDirty('instrument_specifications')) {
                $instrument->save();
            }
        }

        if (array_key_exists('observation_frequency_and_polarization', $data)) {
            $this->observationPolarizationFrequencyService->sync($data['observation_frequency_and_polarization'], $instrument);
        }

        if (array_key_exists('telecommunication_frequencies', $data)) {
            $this->telecommunicationFrequencyService->sync($data['telecommunication_frequencies'], $instrument);
        }

        if (array_key_exists('maintenance_logbooks', $data)) {
            $this->maintenanceLogbookService->sync($data['maintenance_logbooks'], $instrument);
        }

        if (array_key_exists('quality_assurance_logbooks', $data)) {
            $this->qualityAssuranceLogbookService->sync($data['quality_assurance_logbooks'], $instrument);
        }

        return $instrument->loadMissing(
            'coordinates',
            'operatingStatuses',
            'observationPolarizationFrequencies',
            'telecommunicationFrequencies',
            'maintenanceLogbooks',
            'qualityAssuranceLogbooks',
        );
    }

    /**
     * Sync Instrument with Deployment
     *
     * @param  array  $data
     * @param  Deployment  $deployment
     * @return void
     */
    public function sync(array $data, Deployment $deployment): void
    {
        $collection = collect($data);
        $deployment->loadMissing('instrument');

        if ($collection->has('id')) {
            $deployment->instrument()->save($this->update($data, $deployment));
        } else {
            $deployment->instrument()->save($this->create($data, $deployment));
        }
    }
}
