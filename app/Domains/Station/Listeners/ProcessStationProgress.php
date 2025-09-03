<?php

namespace App\Domains\Station\Listeners;

use App\Domains\Station\Events\StationSaved;
use App\Domains\Station\Events\StationUpdated;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationStatisticService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProcessStationProgress implements ShouldQueue, ShouldBeUnique
{
    use InteractsWithQueue;

    public bool $afterCommit = true;

    /**
     * The number of times the queued listener may be attempted.
     *
     * @var int
     */
    public $tries = 5;

    /**
     * Create the event listener.
     *
     * @param  StationStatisticService  $stationStatisticService
     * @return void
     */
    public function __construct(
        public StationStatisticService $stationStatisticService
    ) {
    }

    /**
     * Handle the event.
     *
     * @param  StationSaved|StationUpdated  $event
     * @return void
     */
    public function handle(StationSaved|StationUpdated $event)
    {
        /** @var Station $station */
        $station = $event->station;
        $station->loadMissing('observations', 'deployments');
        $station->progress = $this->stationStatisticService->calculateProgress($station);
        $station->max_level_of_exposure = $this->stationStatisticService->calculateExposure($station);
        $station->total_instrument = $this->stationStatisticService->calculateInstrument($station);

        if ($station->isDirty()) {
            $station->save();
        }
    }
}
