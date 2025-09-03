<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Management\Models\ParameterText\ParameterText;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationStatisticService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StationParameterController extends Controller
{
    public function __construct(
        private StationStatisticService $stationStatisticService
    ) {
    }

    public function __invoke(Station $station, Request $request): JsonResponse
    {
        /** @var array|null $queryFilter */
        $queryFilter = $request->query('filter');
        $filled = (gettype($queryFilter) === 'array' && array_key_exists('filled', $queryFilter)) ? $queryFilter['filled'] : null;

        if ($filled !== null) {
            return response()->json(
                $this->stationStatisticService
                    ->getAppendedFilled($station)
                    ->filter(fn ($q) => (bool) $q['filled'] === (bool) filter_var($filled, FILTER_VALIDATE_BOOLEAN))
                    ->values()
            );
        }

        $query = QueryBuilder::for(ParameterText::class)
            ->allowedFilters([
                'code',
                'name',
                AllowedFilter::exact('is_calculated'),
            ])
            ->get();

        return response()->json($query);
    }
}
