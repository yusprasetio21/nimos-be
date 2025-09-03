<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers\Statistic;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationStatisticService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StationStatisticController extends Controller
{
    public function __construct(
        private StationStatisticService $stationStatisticService
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $usageTypeId = (gettype($queryFilter) === 'array' && array_key_exists('usageType.id', $queryFilter)) ? $queryFilter['usageType.id'] : false;
        $organizations = (gettype($queryFilter) === 'array' && array_key_exists('organizations', $queryFilter)) ? $queryFilter['organizations'] : false;
        $stations = (gettype($queryFilter) === 'array' && array_key_exists('stations.id', $queryFilter)) ? $queryFilter['stations.id'] : false;
        $status = (gettype($queryFilter) === 'array' && array_key_exists('status', $queryFilter)) ? $queryFilter['status'] === 'operational' : false;
        $filled = (gettype($queryFilter) === 'array' && array_key_exists('filled', $queryFilter)) ? $queryFilter['filled'] : false;

        /** @var User|null $user */
        $authenticatedUser = $request->user();
        $isNotAdmin = ! empty($request->user()) && ($authenticatedUser instanceof User ? ! $authenticatedUser->hasRole('admin') : false);

        $stations = Station::with(['coordinates', 'usageType', 'organizations', 'observations'])
            ->when($stations, fn ($query) => $query->where('stations.id', $stations))
            ->when($status, fn ($query) => $query->operational())
            ->when($usageTypeId, fn ($query, $usageTypeId) => $query->where('usage_type_id', $usageTypeId))
            ->when($organizations, function ($query, $organizations) {
                $query->whereHas('organizations', function ($query) use ($organizations) {
                    $query->whereIn('organizations.id', explode(',', $organizations));
                });
            })
            ->when($isNotAdmin, fn ($query) => $query->whereHas('users', function ($q) use ($request) {
                /** @var User $user */
                $user = $request->user();
                $q->where('station_user.user_id', $user->id);
            }))
            ->select([
                'id',
                'name',
                'identifier',
                'wigos_id',
                'usage_type_id',
                'date_closed',
                'progress',
                'max_level_of_exposure',
                'total_instrument',
                'province_id',
            ])
            ->get();

        return response()->json(
            $stations->map(function (Station $station) use ($filled) {
                /** @var Organization|null $organization */
                $organization = $station->organizations->first();

                $response = [
                    'id' => $station->id,
                    'name' => $station->name,
                    'identifier' => $station->identifier,
                    'wigos_id' => $station->wigos_id,
                    'usage_type_id' => $station->usage_type_id,
                    'date_closed' => is_null($station->date_closed) ? null : Carbon::parse($station->date_closed)->format('Y-m-d'),
                    'long' => $station->coordinates->first()?->geo_location?->getLng(),
                    'lat' => $station->coordinates->first()?->geo_location?->getLat(),
                    'progress' => $station->progress,
                    'max_level_of_exposure' => $station->max_level_of_exposure,
                    'total_instrument' => $station->total_instrument,
                    'supervising_organization_id' => $organization?->id,
                    'province_id' => $station->province_id,
                ];

                if ($filled) {
                    // @phpstan-ignore-next-line
                    $value = $this->stationStatisticService->getAppendedFilled(
                        $station->load(
                            'stationCountries',
                            'stationTimezones',
                            'stationSupervisingOrganizations',
                            'stationSiteDescriptions',
                            'stationSurfaceRoughnessTypes',
                            'programs',
                            'wmoRegionType',
                        )
                    )->mapToGroups(function ($item) {
                        return [
                            json_encode($item['filled']) => $item['name']['en'],
                        ];
                    })->get($filled)->all();

                    $response['progress_details'] = $value;
                }

                return $response;
            })->all()
        );
    }
}
