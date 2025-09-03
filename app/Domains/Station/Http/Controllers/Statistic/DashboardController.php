<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers\Statistic;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSupervisingOrganization;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        public Request $request,
        public ?User $user
    ) {
        /** @var ?User $currentUser */
        $currentUser = is_null($request->user()) ? null : $request->user();
        $this->user = $currentUser;
    }

    public function totalSupervisingOrganizations(): JsonResponse
    {
        return response()->json(StationSupervisingOrganization::all()->unique('supervising_organization_id')->count());
    }

    public function totalStationUsers(): JsonResponse
    {
        if (! is_null($this->user) && $this->user->hasRole('pic')) {
            /** @var Organization $organization */
            $organization = $this->user->organization;

            return response()->json($organization->users->count());
        }

        return response()->json(User::count());
    }

    public function totalInstruments(): JsonResponse
    {
        if (! is_null($this->user) && $this->user->hasRole('pic')) {
            return response()->json(
                $this->user
                    ->stations
                    ->reduce(fn ($carry, $item) => (int) $carry + (int) $item->load('instruments')->instruments->count())
            );
        }

        return response()->json(Instrument::count());
    }

    public function totalActiveInstruments(): JsonResponse
    {
        return response()->json(
            Station::with('activeInstruments')->get()->unique('activeInstruments.instrument_model_id')->count()
        );
    }

    public function totalStation(): JsonResponse
    {
        if (! is_null($this->user) && $this->user->hasRole('pic')) {
            return response()->json(
                $this->user
                    ->stations
                    ->count()
            );
        }

        return response()->json(Station::count());
    }

    public function totalLocationByOrganizations(): JsonResponse
    {
        return response()->json(
            Organization::has('stations.coordinates')
                ->with('users', 'stationSupervisingOrganizations')
                ->withCount('stationCoordinates')
                ->pluck('station_coordinates_count')
                ->sum()
        );
    }

    public function totalLocationByStations(): JsonResponse
    {
        return response()->json(Station::with('coordinate')->get()->unique('coordinate.geo_location')->count());
    }

    public function totalLocationByInstruments(): JsonResponse
    {
        return response()->json(Station::with('instruments.coordinate')->get()->unique('instruments.coordinate.geo_location')->count());
    }

    public function totalLocationByActiveInstruments(): JsonResponse
    {
        return response()->json(
            Station::with('activeInstruments.coordinate')->get()->unique('activeInstruments.coordinate.geo_location')->count()
        );
    }

    public function topTenOrganizationsLocation(): JsonResponse
    {
        return response()->json(
            // Langsung Station group by Organizations
            collect(
                Organization::has('stations.coordinates')
                    ->withCount('stationCoordinates')
                    ->with('users', 'stationSupervisingOrganizations')
                    ->get()
                    ->toArray()
            )
            ->sortByDesc('station_coordinates_count')
            ->take(10)
            ->values()
            ->map(function ($q) {
                return [
                    'id' => $q['id'],
                    'long_name' => $q['long_name'],
                    'short_name' => $q['short_name'],
                    'location_count' => $q['station_coordinates_count'],
                ];
            })
            ->all()
        );
    }

    public function topTenOrganizationsInstrument(): JsonResponse
    {
        return response()->json(
            Organization::has('stations.instruments')
                ->withCount('stationInstruments')
                ->get()
                ->sortByDesc('station_instruments_count')
                ->take(10)
                ->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'long_name' => $q->long_name,
                        'short_name' => $q->short_name,
                        'instrument_count' => $q->station_instruments_count,
                    ];
                })
                ->toArray()
        );
    }
}
