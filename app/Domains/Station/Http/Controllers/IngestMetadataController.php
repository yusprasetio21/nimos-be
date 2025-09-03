<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Location\Models\Timezone\Timezone;
use App\Domains\Location\Models\Village\Village;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Jobs\ProcessIngest;
use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\Station\Services\StationService;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Domains\UnitType\Models\Geometry\Geometry;
use App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Domains\UnitType\Models\ObservedVariable\ObservedVariable;
use App\Domains\UnitType\Models\ObservingMethod\ObservingMethod;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Domains\UnitType\Models\ProgramType\ProgramType;
use App\Domains\UnitType\Models\SourceOfObservation\SourceOfObservation;
use App\Domains\UnitType\Models\StationType\StationType;
use App\Domains\UnitType\Models\UsageType\UsageType;
use App\Http\Controllers\Controller;
use App\Support\Facades\DataHelper;
use Carbon\CarbonInterval;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use JsonException;

class IngestMetadataController extends Controller
{
    public function __construct(
        public StationService $stationService
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'document' => [
                'required',
                'mimetypes:text/csv,text/plain,application/csv,text/comma-separated-values,text/anytext,application/octet-stream,application/txt',
            ],
        ]);

        $validated = $validator->validated();

        /** @var Organization $organization */
        $organization = Organization::find(56); // BMKG
        $storedFile = $organization
            ->addMedia($validated['document'])
            ->sanitizingFileName(function ($fileName) {
                return strtolower(str_replace(['#', '/', '\\', ' '], '-', $fileName));
            })
            ->toMediaCollection('ingest_metadata');

        /** @var array $csvArray */
        $csvArray = DataHelper::importCSV(Storage::path("{$storedFile->id}/{$storedFile->file_name}"));

        $data = collect($csvArray)->map(function ($item) {
            $parsed = collect($item)->filter()->map(function ($item, $key) {
                // Alter values to Carbon format
                if (Str::contains($key, ['date_established', 'from', 'to'])) {
                    $strTime = strtotime($item);

                    throw_if($strTime === false, new JsonException(
                        (string) json_encode([
                            'errors' => [
                                [
                                    'key' => 'Invalid Type Error',
                                    'value' => "This {$item} attribute is invalid",
                                ],
                            ],
                        ])
                    ));
                    /** @var Carbon $date */
                    $date = Carbon::createFromTimestamp($strTime);

                    return $date->format('Y-m-d');
                }

                if (Str::contains($key, 'wigos_id')) {
                    $keys = collect([
                        'wigos_identifier',
                        'issuer_identifier',
                        'usage_type_id',
                        'sequence',
                    ]);
                    $values = explode('-', $item);
                    $data = $keys->combine($values)->all();

                    /** @var Wigos $wigos */
                    $wigos = Wigos::create($data);

                    return $wigos->id;
                }

                // Alter value of key 'station_type.name'
                if (Str::contains($key, 'station_type.name')) {
                    $stationType = StationType::where('name', 'ilike', "%{$item}%")->first();

                    return $stationType?->id;
                }

                // Alter value of key 'usage_type.name'
                if (Str::contains($key, 'usage_type.name')) {
                    $usageType = UsageType::where('name', 'ilike', "%{$item}%")->first();

                    return $usageType?->id;
                }

                // Alter value of key 'geopositioning_method.name'
                if (Str::contains($key, 'geopositioning_method.name')) {
                    $geopositioningMethod = GeopositioningMethod::where('name', 'ilike', "%{$item}%")->first();

                    return $geopositioningMethod?->id;
                }

                // Alter value of key 'timezone.gmt'
                if (Str::contains($key, 'timezone.gmt')) {
                    $integer = (int) filter_var($item, FILTER_SANITIZE_NUMBER_INT);

                    $timezone = Timezone::where('name', 'ilike', '%Indonesia%')->where('gmt', 'ilike', "%{$integer}%")->first();

                    return $timezone?->id;
                }

                // Alter value of key 'station_supervising_organizations.name'
                if (Str::contains($key, 'station_supervising_organizations.name')) {
                    $organization = Organization::where('long_name', 'ilike', "%{$item}%")->first();

                    return $organization?->id;
                }

                // Alter value of key 'province.name'
                if (Str::contains($key, 'province.name')) {
                    $model = Province::where('name', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'city.name'
                if (Str::contains($key, 'city.name')) {
                    $model = City::where('name', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'district.name'
                if (Str::contains($key, 'district.name')) {
                    $model = District::where('name', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'village.name'
                if (Str::contains($key, 'village.name')) {
                    $model = Village::where('name', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'observed_variable.path'
                if (Str::contains($key, 'observed_variable.path')) {
                    $afterLast = Str::afterLast($item, '\\');
                    $model = ObservedVariable::where('path', 'ilike', "%{$afterLast}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'geometry.notation'
                if (Str::contains($key, 'geometry.notation')) {
                    $model = Geometry::where('notation', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'program_type.text'
                if (Str::contains($key, 'program_type.text')) {
                    $model = ProgramType::where('text', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'declared_status.name'
                if (Str::contains($key, 'declared_status.name')) {
                    $model = DeclaredStatus::where('name', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'source_of_observation.notation'
                if (Str::contains($key, 'source_of_observation.notation')) {
                    $model = SourceOfObservation::where('notation', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'observing_method.path'
                if (Str::contains($key, 'observing_method.path')) {
                    $afterLast = Str::afterLast($item, '\\');
                    $model = ObservingMethod::where('path', 'ilike', "%{$afterLast}%")->first();

                    return $model?->id;
                }

                // Alter value of key 'operating_status.name'
                if (Str::contains($key, 'operating_status.name')) {
                    $model = OperatingStatus::where('value', 'ilike', "%{$item}%")->first();

                    return $model?->id;
                }

                // Alter value of key '.schedule.is_used_for_international_reporting'
                if (Str::contains($key, '.schedule.is_used_for_international_reporting')) {
                    return (bool) $item == 'Yes';
                }

                // Alter value of key '.schedule.reporting_interval'
                if (Str::contains($key, '.schedule.reporting_interval')) {
                    /** @phpstan-ignore-next-line */
                    $intervalUnits = IntervalUnit::all()->map(fn ($q) => trim("{$q->value} {$q->description}"))->all();
                    $integer = (int) filter_var($item, FILTER_SANITIZE_NUMBER_INT);
                    $getStr = Str::contains($item, ['(', ')']) ? Str::between($item, '(', ')') : trim(Str::after($item, (string) $integer));
                    $checkStr = trim(Str::after($item, (string) $integer));

                    throw_if(in_array($checkStr, $intervalUnits) === false, new JsonException(
                        (string) json_encode([
                            'errors' => [
                                [
                                    'key' => 'Invalid Type Error',
                                    'value' => "This {$checkStr} attribute is invalid",
                                ],
                            ],
                        ])
                    ));

                    $timeStr = "{$integer} {$getStr}";

                    $interval = CarbonInterval::fromString($timeStr);
                    /** @var Carbon $date */
                    $date = Carbon::make($interval->forHumans());

                    return $date->diffInRealMinutes(now());
                }

                // Alter value of key '.period_of_reporting.time'
                if (Str::contains($key, ['.period_of_reporting.time'])) {
                    $times = collect(explode('-', preg_replace('/\s+/', '', $item)))->map(fn ($item) => Str::substr($item, 0, 2))->all();

                    return collect(['from', 'to'])->combine($times)->all();
                }

                // Alter value of key '.period_of_reporting.day', 'period_of_reporting.month'
                if (Str::contains($key, ['period_of_reporting.day', 'period_of_reporting.month'])) {
                    return collect(['from', 'to'])->combine(explode('-', preg_replace('/\s+/', '', $item)))->all();
                }

                return $item;
            });

            $keys = $parsed->keys()->map(function ($item) {
                if (Str::contains($item, 'station_supervising_organizations.name')) {
                    return Str::replace('station_supervising_organizations.name', 'supervising_organizations.0.organization_id', $item);
                }

                if (Str::contains($item, 'station_supervising_organizations.from')) {
                    return Str::replace('station_supervising_organizations.from', 'supervising_organizations.0.from', $item);
                }

                if (Str::contains($item, ['.name', '.notation', '.path', '.text', '.gmt'])) {
                    return Str::replace(['.name', '.notation', '.path', '.text', '.gmt'], '_id', $item);
                }

                if (Str::contains($item, 'data_generations')) {
                    return Str::replace('data_generations', 'data_generation', $item);
                }

                return $item;
            });

            $values = $parsed->values();

            $processed = $keys->combine($values->all());

            return $processed->undot()->all();
        })->groupBy('identifier')->chunk(10)->toArray();

        $batch = Bus::batch([])->dispatch();

        foreach ($data as $chunks) {
            foreach ($chunks as $datum) {
                // $this->stationService->createNew($datum[0]);
                $batch->add(new ProcessIngest($datum[0]));
            }
        }

        return response()->json(
            $batch,
            // 'Ingest metadata uploaded successfully',
            Response::HTTP_OK
        );
    }
}
