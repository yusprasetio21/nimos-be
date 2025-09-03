<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\UnitType\Models\AffiliationStatus\AffiliationStatus;
use App\Domains\UnitType\Models\AltitudeDepth\AltitudeDepth;
use App\Domains\UnitType\Models\AngleOfView\AngleOfView;
use App\Domains\UnitType\Models\ApplicationArea\ApplicationArea;
use App\Domains\UnitType\Models\ClimateZone\ClimateZone;
use App\Domains\UnitType\Models\ControlLocation\ControlLocation;
use App\Domains\UnitType\Models\ControlStandard\ControlStandard;
use App\Domains\UnitType\Models\CountryType\CountryType;
use App\Domains\UnitType\Models\DataCentre\DataCentre;
use App\Domains\UnitType\Models\DataCommunicationMethod\DataCommunicationMethod;
use App\Domains\UnitType\Models\DataFormat\DataFormat;
use App\Domains\UnitType\Models\DataPolicy\DataPolicy;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Domains\UnitType\Models\DirectionOfView\DirectionOfView;
use App\Domains\UnitType\Models\Exposure\Exposure;
use App\Domains\UnitType\Models\FrequencyType\FrequencyType;
use App\Domains\UnitType\Models\FrequencyUnit\FrequencyUnit;
use App\Domains\UnitType\Models\Geometry\Geometry;
use App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod;
use App\Domains\UnitType\Models\InstrumentControlResult\InstrumentControlResult;
use App\Domains\UnitType\Models\InstrumentModel\InstrumentModel;
use App\Domains\UnitType\Models\InstrumentStatus\InstrumentStatus;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Domains\UnitType\Models\LevelOfData\LevelOfData;
use App\Domains\UnitType\Models\LocalTopography\LocalTopography;
use App\Domains\UnitType\Models\Manufacturer\Manufacturer;
use App\Domains\UnitType\Models\MeasurementUnit\MeasurementUnit;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Domains\UnitType\Models\Polarization\Polarization;
use App\Domains\UnitType\Models\QualityFlagSystem\QualityFlagSystem;
use App\Domains\UnitType\Models\ReferenceSurfaceType\ReferenceSurfaceType;
use App\Domains\UnitType\Models\ReferenceTime\ReferenceTime;
use App\Domains\UnitType\Models\RelativeElevation\RelativeElevation;
use App\Domains\UnitType\Models\Representativeness\Representativeness;
use App\Domains\UnitType\Models\SampleTreatment\SampleTreatment;
use App\Domains\UnitType\Models\SamplingProcedure\SamplingProcedure;
use App\Domains\UnitType\Models\SamplingStrategy\SamplingStrategy;
use App\Domains\UnitType\Models\SourceOfObservation\SourceOfObservation;
use App\Domains\UnitType\Models\StationLocalType\StationLocalType;
use App\Domains\UnitType\Models\StationType\StationType;
use App\Domains\UnitType\Models\SurfaceCoverClassification\SurfaceCoverClassification;
use App\Domains\UnitType\Models\SurfaceCoverType\SurfaceCoverType;
use App\Domains\UnitType\Models\SurfaceRoughnessType\SurfaceRoughnessType;
use App\Domains\UnitType\Models\TimestampMeaning\TimestampMeaning;
use App\Domains\UnitType\Models\TopographicContext\TopographicContext;
use App\Domains\UnitType\Models\TransmissionMode\TransmissionMode;
use App\Domains\UnitType\Models\UncertaintyEstimateProcedure\UncertaintyEstimateProcedure;
use App\Domains\UnitType\Models\UsageType\UsageType;
use App\Domains\UnitType\Models\WmoRegionType\WmoRegionType;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UnitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Seeding geopositioning_methods table');
        Model::unguard();

        $InstrumentControlResults = collect(DataHelper::importCSV(storage_path('seeds/activity_qa_types.csv')));
        $AffiliationStatuss = collect(DataHelper::importCSV(storage_path('seeds/aff_status_types.csv')));
        $AltitudeDepths = collect(DataHelper::importCSV(storage_path('seeds/altitude_types.csv')));
        $ClimateZones = collect(DataHelper::importCSV(storage_path('seeds/clim_zone_types.csv')));
        $CountryTypes = collect(DataHelper::importCSV(storage_path('seeds/country_types.csv')));
        $DataCentres = collect(DataHelper::importCSV(storage_path('seeds/data_centre_types.csv')));
        $DataCommunicationMethods = collect(DataHelper::importCSV(storage_path('seeds/data_comm_method_types.csv')));
        $DataFormats = collect(DataHelper::importCSV(storage_path('seeds/data_format_types.csv')));
        $DataPolicies = collect(DataHelper::importCSV(storage_path('seeds/data_policy_types.csv')));
        $QualityFlagSystems = collect(DataHelper::importCSV(storage_path('seeds/reference_time_source_types.csv')));
        $DeclaredStatuss = collect(DataHelper::importCSV(storage_path('seeds/decl_status_types.csv')));
        $Exposures = collect(DataHelper::importCSV(storage_path('seeds/exposure_of_instrument_types.csv')));
        $AngleOfViews = collect(DataHelper::importCSV(storage_path('seeds/focal_length_types.csv')));
        $FrequencyUnits = collect(DataHelper::importCSV(storage_path('seeds/freq_unit_types.csv')));
        $Geometrys = collect(DataHelper::importCSV(storage_path('seeds/geometry_types.csv')));
        $InstrumentStatuses = collect(DataHelper::importCSV(storage_path('seeds/instrument_status_types.csv')));
        $IntervalUnits = collect(DataHelper::importCSV(storage_path('seeds/interval_unit_types.csv')));
        $LevelOfData = collect(DataHelper::importCSV(storage_path('seeds/level_of_data_types.csv')));
        $LocalTopographys = collect(DataHelper::importCSV(storage_path('seeds/local_topo_types.csv')));
        $TimestampMeanings = collect(DataHelper::importCSV(storage_path('seeds/meaning_timestamp_in_report_types.csv')));
        $MeasurementUnits = collect(DataHelper::importCSV(storage_path('seeds/measurement_unit_types.csv')));
        $operatingStatuses = collect(DataHelper::importCSV(storage_path('seeds/operating_status_types.csv')));
        $DirectionOfViews = collect(DataHelper::importCSV(storage_path('seeds/photo_direction_types.csv')));
        $Polarizations = collect(DataHelper::importCSV(storage_path('seeds/polarization_types.csv')));
        $ControlLocations = collect(DataHelper::importCSV(storage_path('seeds/qa_location_types.csv')));
        $ControlStandards = collect(DataHelper::importCSV(storage_path('seeds/qa_standard_types.csv')));
        $ReferenceSurfaceTypes = collect(DataHelper::importCSV(storage_path('seeds/type_reference_surface_types.csv')));
        $ReferenceTimes = collect(DataHelper::importCSV(storage_path('seeds/reference_time_source_types.csv')));
        $RelativeElevations = collect(DataHelper::importCSV(storage_path('seeds/rel_elevation_types.csv')));
        $Representativenesses = collect(DataHelper::importCSV(storage_path('seeds/repr_of_obs_types.csv')));
        $samplingProcedures = collect(DataHelper::importCSV(storage_path('seeds/sampling_procedure_types.csv')));
        $SamplingStrategies = collect(DataHelper::importCSV(storage_path('seeds/sampling_strategy_types.csv')));
        $SampleTreatments = collect(DataHelper::importCSV(storage_path('seeds/sampling_treatments.csv')));
        $SourceOfObservations = collect(DataHelper::importCSV(storage_path('seeds/source_obs_types.csv')));
        $StationTypes = collect(DataHelper::importCSV(storage_path('seeds/station_type_detail_types.csv')));
        $SurfCoverClassTypes = collect(DataHelper::importCSV(storage_path('seeds/surf_cover_class_types.csv')));
        $SurfCoverTypes = collect(DataHelper::importCSV(storage_path('seeds/surf_cover_types.csv')));
        $SurfRoughnessTypes = collect(DataHelper::importCSV(storage_path('seeds/surf_roughness_types.csv')));
        $TopographicContexts = collect(DataHelper::importCSV(storage_path('seeds/topo_context_types.csv')));
        $TransmissionModes = collect(DataHelper::importCSV(storage_path('seeds/transmission_mode_types.csv')));
        $uncertaintyEstimateProcedures = collect(DataHelper::importCSV(storage_path('seeds/uncertainty_eval_procs.csv')));
        $FrequencyTypes = collect(DataHelper::importCSV(storage_path('seeds/use_of_freq_types.csv')));
        $WmoRegionTypes = collect(DataHelper::importCSV(storage_path('seeds/wmo_region_types.csv')));
        $applicationAreas = collect(DataHelper::importCSV(storage_path('seeds/application_areas.csv')));
        $geopositioningMethods = collect(DataHelper::importCSV(storage_path('seeds/geopositioning_methods.csv')));
        $manufacturers = collect(DataHelper::importCSV(storage_path('seeds/manufacturers.csv')));
        $instrumentModels = collect(DataHelper::importCSV(storage_path('seeds/models.csv')));
        $manufactureModels = collect(DataHelper::importCSV(storage_path('seeds/instruments.csv')));
        $surfaceCoverClassifications = collect(DataHelper::importCSV(storage_path('seeds/402.csv')));
        $surfaceCoverTypes = collect(DataHelper::importCSV(storage_path('seeds/401.csv')));
        $stationLocalTypes = collect([
            [
                'notation' => 'meteorology',
                'name' => [
                    'id' => 'Meteorologi',
                    'en' => 'Meteorology',
                ],
                'description' => '',
            ],
            [
                'notation' => 'climatology',
                'name' => [
                    'id' => 'Klimatologi',
                    'en' => 'Climatology',
                ],
                'description' => '',
            ],
            [
                'notation' => 'geophysic',
                'name' => [
                    'id' => 'Geofisika',
                    'en' => 'Geophysic',
                ],
                'description' => '',
            ],
        ]);
        $usageTypes = collect(DataHelper::importCSV(storage_path('seeds/usage_types_202211221825.csv')));

        $this->command->info('Seeding geopositioning_methods table'); //seeding info
        $geopositioningMethods->each(function ($geopositioningMethod) {
            $model = new GeopositioningMethod();
            $model->notation = $geopositioningMethod['notation'];
            $model->name = $geopositioningMethod['name'];
            $model
                ->setTranslation('description', 'id', $geopositioningMethod['description.id'])
                ->setTranslation('description', 'en', $geopositioningMethod['description.en'])
                ->save();
        });
        $this->command->info('geopositioning_methods table seeded!'); //seeding info Success

        $this->command->info('Seeding application_areas table'); //seeding info
        $applicationAreas->each(function ($applicationArea) {
            $model = new ApplicationArea();
            $model->notation = $applicationArea['notation'];
            $model
                ->setTranslation('name', 'id', $applicationArea['name.id'])
                ->setTranslation('name', 'en', $applicationArea['name.en'])
                ->save();
            $model
                ->setTranslation('description', 'id', $applicationArea['description.id'])
                ->setTranslation('description', 'en', $applicationArea['description.en'])
                ->save();
        });
        $this->command->info('application_areas table seeded!'); //seeding info Success

        $this->command->info('Seeding station_detail_method_types table'); //seeding info
        $StationTypes->each(function ($stationType) {
            StationType::create([
                'notation' => $stationType['notation'],
                'name' => [
                    'en' => $stationType['name.en'],
                    'id' => $stationType['name.id'],
                ],
                'description' => [
                    'en' => $stationType['description.en'],
                    'id' => $stationType['description.id'],
                ],
            ]);
        });
        $this->command->info('station_detail_method_types table seeded!'); //seeding info Success

        $this->command->info('Seeding wmo_region_types table'); //seeding info
        $WmoRegionTypes->each(function ($WmoRegionType) {
            WmoRegionType::create($WmoRegionType);
        });
        $this->command->info('wmo_region_types table seeded!'); //seeding info Success

        $this->command->info('Seeding geometry_types table'); //seeding info
        $Geometrys->each(function ($geometry) {
            Geometry::create([
                'notation' => $geometry['notation'],
                'name' => [
                    'en' => $geometry['name.en'],
                    'id' => $geometry['name.id'],
                ],
                'description' => [
                    'en' => $geometry['description.en'],
                    'id' => $geometry['description.id'],
                ],
            ]);
        });
        $this->command->info('geometry_types table seeded!'); //seeding info Success

        $this->command->info('Seeding source_of_observations table'); //seeding info
        $SourceOfObservations->each(function ($sourceOfObservation) {
            SourceOfObservation::create([
                'notation' => $sourceOfObservation['notation'],
                'name' => [
                    'en' => $sourceOfObservation['name.en'],
                    'id' => $sourceOfObservation['name.id'],
                ],
                'description' => [
                    'en' => $sourceOfObservation['description.en'],
                    'id' => $sourceOfObservation['description.id'],
                ],
            ]);
        });
        $this->command->info('source_of_observations table seeded!'); //seeding info Success

        $this->command->info('Seeding reference_surface_types table'); //seeding info
        $ReferenceSurfaceTypes->each(function ($referenceSurfaceType) {
            // ReferenceSurfaceTypes::create($ReferenceSurfaceType);
            ReferenceSurfaceType::create([
                'notation' => $referenceSurfaceType['notation'],
                'name' => [
                    'en' => $referenceSurfaceType['name.en'],
                    'id' => $referenceSurfaceType['name.id'],
                ],
                'description' => [
                    'en' => $referenceSurfaceType['description.en'],
                    'id' => $referenceSurfaceType['description.id'],
                ],
            ]);
        });
        $this->command->info('reference_surface_types table seeded!'); //seeding info Success

        $this->command->info('Seeding exposures table'); //seeding info
        $Exposures->each(function ($exposure) {
            // Exposure::create($Exposure);

            Exposure::create([
                'notation' => $exposure['notation'],
                'name' => [
                    'en' => $exposure['name.en'],
                    'id' => $exposure['name.id'],
                ],
                'description' => [
                    'en' => $exposure['description.en'],
                    'id' => $exposure['description.id'],
                ],
            ]);
        });
        $this->command->info('exposures table seeded!'); //seeding info Success

        $this->command->info('Seeding representativenesses table'); //seeding info
        $Representativenesses->each(function ($representativeness) {
            // Representativeness::create($Representativeness);
            Representativeness::create([
                'notation' => $representativeness['notation'],
                'name' => [
                    'en' => $representativeness['name.en'],
                    'id' => $representativeness['name.id'],
                ],
                'description' => [
                    'en' => $representativeness['description.en'],
                    'id' => $representativeness['description.id'],
                ],
            ]);
        });
        $this->command->info('representativenesses table seeded!'); //seeding info Success

        $this->command->info('Seeding data_communication_methods table'); //seeding info
        $DataCommunicationMethods->each(function ($dataCommunicationMethod) {
            // DataCommunicationMethod::create($DataCommunicationMethod);
            $model = new DataCommunicationMethod();
            $model->notation = $dataCommunicationMethod['notation'];
            $model->name = $dataCommunicationMethod['name'];
            $model
                ->setTranslation('description', 'id', $dataCommunicationMethod['description.id'])
                ->setTranslation('description', 'en', $dataCommunicationMethod['description.en'])
                ->save();
        });
        $this->command->info('data_communication_methods table seeded!'); //seeding info Success

        $this->command->info('Seeding instrument_statuses table'); //seeding info
        $InstrumentStatuses->each(function ($instrumentStatus) {
            // InstrumentStatus::create($InstrumentStatus);
            InstrumentStatus::create([
                'notation' => $instrumentStatus['notation'],
                'name' => [
                    'en' => $instrumentStatus['name.en'],
                    'id' => $instrumentStatus['name.id'],
                ],
                'description' => [
                    'en' => $instrumentStatus['description.en'],
                    'id' => $instrumentStatus['description.id'],
                ],
            ]);
        });
        $this->command->info('instrument_statuses table seeded!'); //seeding info Success

        $this->command->info('Seeding manufacturers table'); //seeding info
        $manufacturers->each(function ($manufacturer) {
            $model = new Manufacturer();
            $model->notation = Str::of($manufacturer['name'])->lower();
            $model->setTranslation('name', 'en', $manufacturer['name']);
            $model->save();
        });
        $this->command->info('manufacturers table seeded!'); //seeding info Success

        $this->command->info('Seeding instrument_models table'); //seeding info
        $instrumentModels->each(function ($instrumentModel) {
            $model = new InstrumentModel();
            $model->notation = Str::of($instrumentModel['name'])->lower();
            $model->setTranslation('name', 'en', $instrumentModel['name']);
            $model->save();
        });
        $this->command->info('instrument_models table seeded!'); //seeding info Success

        $this->command->info('Seeding manufacture_model table'); //seeding info
        $manufactureModels->each(function ($pivot) {
            DB::table('manufacture_model')->insert([
                'id' => $pivot['id'],
                'manufacturer_id' => $pivot['manufacturer_id'],
                'instrument_model_id' => $pivot['model_id'],
            ]);
        });
        $this->command->info('manufacture_model table seeded!'); //seeding info Success

        $this->command->info('Seeding uncertainty_estimate_procedures table'); //seeding info
        $uncertaintyEstimateProcedures->each(function ($uncertaintyEstimateProcedure) {
            // UncertaintyEstimateProcedure::create($UncertaintyEstimateProcedure);
            UncertaintyEstimateProcedure::create([
                'notation' => $uncertaintyEstimateProcedure['notation'],
                'name' => [
                    'en' => $uncertaintyEstimateProcedure['name.en'],
                    'id' => $uncertaintyEstimateProcedure['name.id'],
                ],
                'description' => [
                    'en' => $uncertaintyEstimateProcedure['description.en'],
                    'id' => $uncertaintyEstimateProcedure['description.id'],
                ],
            ]);
        });
        $this->command->info('uncertainty_estimate_procedures table seeded!'); //seeding info Success

        $this->command->info('Seeding use_of_freq_types table'); //seeding info
        $FrequencyTypes->each(function ($frequencyType) {
            // FrequencyType::create($FrequencyType);
            FrequencyType::create([
                'notation' => $frequencyType['notation'],
                'name' => [
                    'en' => $frequencyType['name.en'],
                    'id' => $frequencyType['name.id'],
                ],
                'description' => [
                    'en' => $frequencyType['description.en'],
                    'id' => $frequencyType['description.id'],
                ],
            ]);
        });
        $this->command->info('use_of_freq_types table seeded!'); //seeding info Success

        $this->command->info('Seeding transmission_modes table'); //seeding info
        $TransmissionModes->each(function ($transmissionMode) {
            // TransmissionMode::create($TransmissionMode);
            TransmissionMode::create([
                'notation' => $transmissionMode['notation'],
                'name' => [
                    'en' => $transmissionMode['name.en'],
                    'id' => $transmissionMode['name.id'],
                ],
                'description' => [
                    'en' => $transmissionMode['description.en'],
                    'id' => $transmissionMode['description.id'],
                ],
            ]);
        });
        $this->command->info('transmission_modes table seeded!'); //seeding info Success

        $this->command->info('Seeding polarizations table'); //seeding info
        $Polarizations->each(function ($polarization) {
            // Polarization::create($Polarization);
            $model = new Polarization();
            $model->notation = $polarization['notation'];
            $model->name = $polarization['name'];
            $model
                ->setTranslation('description', 'id', $polarization['description.id'])
                ->setTranslation('description', 'en', $polarization['description.en'])
                ->save();
        });
        $this->command->info('polarizations table seeded!'); //seeding info Success

        $this->command->info('Seeding sampling_strategies table'); //seeding info
        $SamplingStrategies->each(function ($samplingStrategy) {
            // SamplingStrategy::create($SamplingStrategy);
            SamplingStrategy::create([
                'notation' => $samplingStrategy['notation'],
                'name' => [
                    'en' => $samplingStrategy['name.en'],
                    'id' => $samplingStrategy['name.id'],
                ],
                'description' => [
                    'en' => $samplingStrategy['description.en'],
                    'id' => $samplingStrategy['description.id'],
                ],
            ]);
        });
        $this->command->info('sampling_strategies table seeded!'); //seeding info Success

        $this->command->info('Seeding sample_treatments table'); //seeding info
        $SampleTreatments->each(function ($sampleTreatment) {
            // SampleTreatment::create($SampleTreatment);
            SampleTreatment::create([
                'notation' => $sampleTreatment['notation'],
                'name' => [
                    'en' => $sampleTreatment['name.en'],
                    'id' => $sampleTreatment['name.id'],
                ],
                'description' => [
                    'en' => $sampleTreatment['description.en'],
                    'id' => $sampleTreatment['description.id'],
                ],
            ]);
        });
        $this->command->info('sample_treatments table seeded!'); //seeding info Success

        $this->command->info('Seeding measurement_units table'); //seeding info
        $MeasurementUnits->each(function ($measurementUnit) {
            // MeasurementUnit::create($MeasurementUnit);
            MeasurementUnit::create([
                'notation' => $measurementUnit['notation'],
                'name' => [
                    'en' => $measurementUnit['name.en'],
                    'id' => $measurementUnit['name.id'],
                ],
                'description' => [
                    'en' => $measurementUnit['description.en'],
                    'id' => $measurementUnit['description.id'],
                ],
            ]);
        });
        $this->command->info('measurement_units table seeded!'); //seeding info Success

        $this->command->info('Seeding data_policies table'); //seeding info
        $DataPolicies->each(function ($dataPolicy) {
            // DataPolicy::create($DataPolicy);
            DataPolicy::create([
                'notation' => $dataPolicy['notation'],
                'name' => [
                    'en' => $dataPolicy['name.en'],
                    'id' => $dataPolicy['name.id'],
                ],
                'description' => [
                    'en' => $dataPolicy['description.en'],
                    'id' => $dataPolicy['description.id'],
                ],
            ]);
        });
        $this->command->info('data_policies table seeded!'); //seeding info Success

        $this->command->info('Seeding level_of_data table'); //seeding info
        $LevelOfData->each(function ($levelOfData) {
            // LevelOfData::create($LevelOfData);
            LevelOfData::create([
                'notation' => $levelOfData['notation'],
                'name' => [
                    'en' => $levelOfData['name.en'],
                    'id' => $levelOfData['name.id'],
                ],
                'description' => [
                    'en' => $levelOfData['description.en'],
                    'id' => $levelOfData['description.id'],
                ],
            ]);
        });
        $this->command->info('level_of_data table seeded!'); //seeding info Success

        $this->command->info('Seeding data_formats table'); //seeding info
        $DataFormats->each(function ($dataFormat) {
            // DataFormat::create($DataFormat);
            $model = new DataFormat();
            $model->notation = $dataFormat['notation'];
            $model->name = $dataFormat['name'];
            $model
                ->setTranslation('description', 'id', $dataFormat['description.id'])
                ->setTranslation('description', 'en', $dataFormat['description.en'])
                ->save();
        });
        $this->command->info('data_formats table seeded!'); //seeding info Success

        $this->command->info('Seeding reference_times table'); //seeding info
        $ReferenceTimes->each(function ($referenceTime) {
            // ReferenceTime::create($ReferenceTime);
            ReferenceTime::create([
                'notation' => $referenceTime['notation'],
                'name' => [
                    'en' => $referenceTime['name.en'],
                    'id' => $referenceTime['name.id'],
                ],
                'description' => [
                    'en' => $referenceTime['description.en'],
                    'id' => $referenceTime['description.id'],
                ],
            ]);
        });
        $this->command->info('reference_times table seeded!'); //seeding info Success

        $this->command->info('Seeding quality_flag_systems table'); //seeding info
        $QualityFlagSystems->each(function ($qualityFlagSystem) {
            // QualityFlagSystem::create($QualityFlagSystem);
            QualityFlagSystem::create([
                'notation' => $qualityFlagSystem['notation'],
                'name' => [
                    'en' => $qualityFlagSystem['name.en'],
                    'id' => $qualityFlagSystem['name.id'],
                ],
                'description' => [
                    'en' => $qualityFlagSystem['description.en'],
                    'id' => $qualityFlagSystem['description.id'],
                ],
            ]);
        });
        $this->command->info('quality_flag_systems table seeded!'); //seeding info Success

        $this->command->info('Seeding timestamp_meanings table'); //seeding info
        $TimestampMeanings->each(function ($timestampMeaning) {
            // TimestampMeaning::create($TimestampMeaning);
            TimestampMeaning::create([
                'notation' => $timestampMeaning['notation'],
                'name' => [
                    'en' => $timestampMeaning['name.en'],
                    'id' => $timestampMeaning['name.id'],
                ],
                'description' => [
                    'en' => $timestampMeaning['description.en'],
                    'id' => $timestampMeaning['description.id'],
                ],
            ]);
        });
        $this->command->info('timestamp_meanings table seeded!'); //seeding info Success

        $this->command->info('Seeding declared_statuses table'); //seeding info
        $DeclaredStatuss->each(function ($declaredStatus) {
            // DeclaredStatus::create($DeclaredStatus);
            DeclaredStatus::create([
                'notation' => $declaredStatus['notation'],
                'name' => [
                    'en' => $declaredStatus['name.en'],
                    'id' => $declaredStatus['name.id'],
                ],
                'description' => [
                    'en' => $declaredStatus['description.en'],
                    'id' => $declaredStatus['description.id'],
                ],
            ]);
        });
        $this->command->info('declared_statuses table seeded!'); //seeding info Success

        $this->command->info('Seeding climate_zones table'); //seeding info
        $ClimateZones->each(function ($climateZone) {
            // ClimateZone::create($ClimateZone);
            $model = new ClimateZone();
            $model->notation = $climateZone['notation'];
            $model->name = $climateZone['name'];
            $model
                ->setTranslation('description', 'id', $climateZone['description.id'])
                ->setTranslation('description', 'en', $climateZone['description.en'])
                ->save();
        });
        $this->command->info('climate_zones table seeded!'); //seeding info Success

        $this->command->info('Seeding surf_cover_class_types table'); //seeding info
        $SurfCoverClassTypes->each(function ($surfCoverClassType) {
            // SurfaceCoverClassification::create($SurfCoverClassType);
            SurfaceCoverClassification::create([
                'notation' => $surfCoverClassType['notation'],
                'name' => [
                    'en' => $surfCoverClassType['name.en'],
                    'id' => $surfCoverClassType['name.id'],
                ],
                'description' => [
                    'en' => $surfCoverClassType['description.en'],
                    'id' => $surfCoverClassType['description.id'],
                ],
            ]);
        });
        $this->command->info('surf_cover_class_types table seeded!'); //seeding info Success

        $this->command->info('Seeding surf_cover_types table'); //seeding info
        $SurfCoverTypes->each(function ($surfCoverType) {
            // SurfaceCoverType::create($surfCoverType);
            SurfaceCoverType::create([
                'notation' => $surfCoverType['notation'],
                'name' => [
                    'en' => $surfCoverType['name.en'],
                    'id' => $surfCoverType['name.id'],
                ],
                'description' => [
                    'en' => $surfCoverType['description.en'],
                    'id' => $surfCoverType['description.id'],
                ],
            ]);
        });
        $this->command->info('surf_cover_types table seeded!'); //seeding info Success

        $this->command->info('Seeding surf_roughness_types table'); //seeding info
        $SurfRoughnessTypes->each(function ($surfRoughnessType) {
            // SurfaceRoughnessType::create($SurfRoughnessType);
            SurfaceRoughnessType::create([
                'notation' => $surfRoughnessType['notation'],
                'name' => [
                    'en' => $surfRoughnessType['name.en'],
                    'id' => $surfRoughnessType['name.id'],
                ],
                'description' => [
                    'en' => $surfRoughnessType['description.en'],
                    'id' => $surfRoughnessType['description.id'],
                ],
            ]);
        });
        $this->command->info('surf_roughness_types table seeded!'); //seeding info Success

        $this->command->info('Seeding local_topo_types table'); //seeding info
        $LocalTopographys->each(function ($localTopography) {
            // LocalTopography::create($LocalTopography);
            LocalTopography::create([
                'notation' => $localTopography['notation'],
                'name' => [
                    'en' => $localTopography['name.en'],
                    'id' => $localTopography['name.id'],
                ],
                'description' => [
                    'en' => $localTopography['description.en'],
                    'id' => $localTopography['description.id'],
                ],
            ]);
        });
        $this->command->info('local_topo_types table seeded!'); //seeding info Success

        $this->command->info('Seeding rel_elevation_types table'); //seeding info
        $RelativeElevations->each(function ($relativeElevation) {
            // RelativeElevation::create($RelativeElevation);
            RelativeElevation::create([
                'notation' => $relativeElevation['notation'],
                'name' => [
                    'en' => $relativeElevation['name.en'],
                    'id' => $relativeElevation['name.id'],
                ],
                'description' => [
                    'en' => $relativeElevation['description.en'],
                    'id' => $relativeElevation['description.id'],
                ],
            ]);
        });
        $this->command->info('rel_elevation_types table seeded!'); //seeding info Success

        $this->command->info('Seeding topo_context_types table'); //seeding info
        $TopographicContexts->each(function ($topographicContext) {
            // TopographicContext::create($TopographicContext);
            TopographicContext::create([
                'notation' => $topographicContext['notation'],
                'name' => [
                    'en' => $topographicContext['name.en'],
                    'id' => $topographicContext['name.id'],
                ],
                'description' => [
                    'en' => $topographicContext['description.en'],
                    'id' => $topographicContext['description.id'],
                ],
            ]);
        });
        $this->command->info('topo_context_types table seeded!'); //seeding info Success

        $this->command->info('Seeding altitude_types table'); //seeding info
        $AltitudeDepths->each(function ($altitudeDepth) {
            // AltitudeDepth::create($AltitudeDepth);
            AltitudeDepth::create([
                'notation' => $altitudeDepth['notation'],
                'name' => [
                    'en' => $altitudeDepth['name.en'],
                    'id' => $altitudeDepth['name.id'],
                ],
                'description' => [
                    'en' => $altitudeDepth['description.en'],
                    'id' => $altitudeDepth['description.id'],
                ],
            ]);
        });
        $this->command->info('altitude_types table seeded!'); //seeding info Success

        $this->command->info('Seeding photo_direction_types table'); //seeding info
        $DirectionOfViews->each(function ($directionOfView) {
            // DirectionOfView::create($DirectionOfView);
            $model = new DirectionOfView();
            $model->notation = $directionOfView['notation'];
            $model->name = $directionOfView['name'];
            $model
                ->setTranslation('description', 'id', $directionOfView['description.id'])
                ->setTranslation('description', 'en', $directionOfView['description.en'])
                ->save();
        });
        $this->command->info('photo_direction_types table seeded!'); //seeding info Success

        $this->command->info('Seeding control_locations table'); //seeding info
        $ControlLocations->each(function ($controlLocation) {
            // ControlLocation::create($ControlLocation);
            ControlLocation::create([
                'notation' => $controlLocation['notation'],
                'name' => [
                    'en' => $controlLocation['name.en'],
                    'id' => $controlLocation['name.id'],
                ],
                'description' => [
                    'en' => $controlLocation['description.en'],
                    'id' => $controlLocation['description.id'],
                ],
            ]);
        });
        $this->command->info('control_locations table seeded!'); //seeding info Success

        $this->command->info('Seeding control_standards table'); //seeding info
        $ControlStandards->each(function ($controlStandard) {
            // ControlStandard::create($ControlStandard);
            ControlStandard::create([
                'notation' => $controlStandard['notation'],
                'name' => [
                    'en' => $controlStandard['name.en'],
                    'id' => $controlStandard['name.id'],
                ],
                'description' => [
                    'en' => $controlStandard['description.en'],
                    'id' => $controlStandard['description.id'],
                ],
            ]);
        });
        $this->command->info('control_standards table seeded!'); //seeding info Success

        $this->command->info('Seeding instrument_control_results table'); //seeding info
        $InstrumentControlResults->each(function ($instrumentControlResult) {
            // InstrumentControlResult::create($InstrumentControlResult);
            InstrumentControlResult::create([
                'notation' => $instrumentControlResult['notation'],
                'name' => [
                    'en' => $instrumentControlResult['name.en'],
                    'id' => $instrumentControlResult['name.id'],
                ],
                'description' => [
                    'en' => $instrumentControlResult['description.en'],
                    'id' => $instrumentControlResult['description.id'],
                ],
            ]);
        });
        $this->command->info('instrument_control_results table seeded!'); //seeding info Success

        $this->command->info('Seeding freq_unit_types table'); //seeding info
        $FrequencyUnits->each(function ($FrequencyUnit) {
            FrequencyUnit::create($FrequencyUnit);
        });
        $this->command->info('freq_unit_types table seeded!'); //seeding info Success

        $this->command->info('Seeding focal_length_types table'); //seeding info
        $AngleOfViews->each(function ($AngleOfView) {
            AngleOfView::create($AngleOfView);
        });
        $this->command->info('focal_length_types table seeded!'); //seeding info Success

        $this->command->info('Seeding country_types table'); //seeding info
        $CountryTypes->each(function ($CountryType) {
            CountryType::create($CountryType);
        });
        $this->command->info('country_types table seeded!'); //seeding info Success

        $this->command->info('Seeding aff_status_types table'); //seeding info
        $AffiliationStatuss->each(function ($affiliationStatus) {
            // AffiliationStatus::create($AffiliationStatus);
            $model = new AffiliationStatus();
            $model
                ->setTranslation('value', 'id', $affiliationStatus['value.id'])
                ->setTranslation('value', 'en', $affiliationStatus['value.en'])
                ->save();
            $model->description = $affiliationStatus['description'];
        });
        $this->command->info('aff_status_types table seeded!'); //seeding info Success

        $this->command->info('Seeding operating_statuses table'); //seeding info
        $operatingStatuses->each(function ($OperatingStatus) {
            OperatingStatus::create($OperatingStatus);
        });
        $this->command->info('operating_statuses table seeded!'); //seeding info Success

        $this->command->info('Seeding data_centres table'); //seeding info
        $DataCentres->each(function ($DataCentre) {
            DataCentre::create($DataCentre);
        });
        $this->command->info('data_centres table seeded!'); //seeding info Success

        $this->command->info('Seeding interval_units table'); //seeding info
        $IntervalUnits->each(function ($intervalUnit) {
            // IntervalUnit::create($IntervalUnit);
            $model = new IntervalUnit();
            $model->value = $intervalUnit['value'];
            $model
                ->setTranslation('description', 'id', $intervalUnit['description.id'])
                ->setTranslation('description', 'en', $intervalUnit['description.en'])
                ->save();
        });
        $this->command->info('interval_units table seeded!'); //seeding info Success

        $this->command->info('Seeding sampling_procedures table'); //seeding info
        $samplingProcedures->each(function ($samplingProcedure) {
            SamplingProcedure::create($samplingProcedure);
        });
        $this->command->info('sampling_procedures table seeded!'); //seeding info Success

        $this->command->info('Seeding surface_cover_classifications table'); //seeding info
        $surfaceCoverClassifications->each(function ($surfaceCoverClassification) {
            // SurfaceCoverClassification::create($surfaceCoverClassification);
            SurfaceCoverClassification::create([
                'notation' => $surfaceCoverClassification['notation'],
                'name' => [
                    'en' => $surfaceCoverClassification['name.en'],
                    'id' => $surfaceCoverClassification['name.id'],
                ],
                'description' => [
                    'en' => $surfaceCoverClassification['description.en'],
                    'id' => $surfaceCoverClassification['description.id'],
                ],
            ]);
        });
        $this->command->info('surface_cover_classifications table seeded!'); //seeding info Success

        $this->command->info('Seeding surface_cover_types table'); //seeding info
        $surfaceCoverTypes->each(function ($surfaceCoverType) {
            // SurfaceCoverType::create($surfaceCoverType);
            SurfaceCoverType::create([
                'notation' => $surfaceCoverType['notation'],
                'name' => [
                    'en' => $surfaceCoverType['name.en'],
                    'id' => $surfaceCoverType['name.id'],
                ],
                'description' => [
                    'en' => $surfaceCoverType['description.en'],
                    'id' => $surfaceCoverType['description.id'],
                ],
                'type' => $surfaceCoverType['type'],
            ]);
        });
        $this->command->info('surface_cover_types table seeded!'); //seeding info Success

        $this->command->info('Seeding station_local_types table'); //seeding info
        $stationLocalTypes->each(function ($type) {
            $stationLocalType = new StationLocalType();
            $stationLocalType->notation = $type['notation'];
            $stationLocalType
                ->setTranslation('name', 'id', $type['name']['id'])
                ->setTranslation('name', 'en', $type['name']['en'])
                ->save();

            if ($type['description'] === '') {
                $stationLocalType->description = '';
            } else {
                $stationLocalType
                    ->setTranslation('description', 'id', $type['description']['id'])
                    ->setTranslation('description', 'en', $type['description']['en'])
                    ->save();
            }
        });
        $this->command->info('station_local_types table seeded!'); //seeding info Success

        $this->command->info('Seeding station_usages table'); //seeding info
        $usageTypes->each(function ($type) {
            UsageType::create([
                'name' => [
                    'en' => $type['name.en'],
                    'id' => $type['name.id'],
                ],
                'description' => [
                    'en' => $type['description.en'],
                    'id' => $type['description.id'],
                ],
                'code' => $type['code'],
            ]);
        });
        $this->command->info('station_usages table seeded!'); //seeding info Success
    }
}
