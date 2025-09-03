<?php

namespace App\Domains\Station\Jobs;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationService;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ProcessIngest implements ShouldQueue, ShouldBeUnique
{
    use Batchable,
        Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public array $data
    ) {
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(StationService $stationService)
    {
        if (Station::where('identifier', $this->data['identifier'])->count() > 0) {
            /** @var Station $station */
            $station = Station::where('identifier', $this->data['identifier'])->first();

            $stationService->update($station, $this->data);
        } else {
            $stationService->createNew($this->data);
        }
    }

    /**
     * Throw exception on failure
     *
     * @param  Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        throw $exception;
    }
}
